<?php

namespace App\Providers;

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Category;
use App\Models\Content;
use App\Models\Coupon;
use App\Models\Language;
use App\Models\Page;
use App\Models\Product;
use App\Models\ProductPurchaseDetails;
use App\Models\WishList;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Bridge\Mailchimp\Transport\MandrillTransportFactory;
use Symfony\Component\Mailer\Bridge\Sendgrid\Transport\SendgridTransportFactory;
use Symfony\Component\Mailer\Bridge\Sendinblue\Transport\SendinblueTransportFactory;
use Symfony\Component\Mailer\Transport\Dsn;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        try {
            DB::connection()->getPdo();
            $isDemo = config('demo.IS_CONTENT_FIXED');
            $userId = Cache::get('auth_user_id');

            $wishlistQuery = WishList::where('user_id',$userId);
            $wishlistCount = $wishlistQuery->count();
            $wishlistProductIds = $wishlistQuery->pluck('product_id')->toArray();
            $productQuery = Product::query()
                ->with([
                    'category:id,name',
                    'media:id,product_id,image,image_driver',
                    'vendor'
                ]);

            $data['basicControl'] = basicControl();
            $data['theme'] = template();
            $data['themeTrue'] = template(true);
            View::share($data);

            view()->composer([
                $data['theme'] . 'partials.header',
                $data['theme'] . 'partials.header3',
            ], function ($view) {
                $view->with('productCategories', Category::withCount(['product'])
                    ->where('status', 1)
                    ->get());
            });

            view()->composer([
                $data['theme'] . 'partials.header',
                $data['theme'] . 'partials.header3',
            ], function ($view) use ($wishlistCount) {
                $view->with('wishlistCount', $wishlistCount);
            });

            view()->composer([
                $data['theme'] . 'partials.discount-wheel',
            ], function ($view) {
                $discount_wheel_single = Content::with('contentDetails')->where('name', 'discount_wheel')->where('type','single')->first();
                $coupons = Coupon::where('end_date', '>=', Carbon::now())->select('id','discount','discount_type')->latest()->take(10)->get();
                $discount_set_one = [];
                $discount_set_two = [];
                $count = 0;
                foreach ($coupons as $item) {
                    if ($count < 5) {
                        $discount_set_one[] = $item;
                    } elseif ($count >= 5 && $count < 10) {
                        $discount_set_two[] = $item;
                    }
                    $count++;
                }
                $data = [
                    'single' => $discount_wheel_single->contentDetails[0]->description,
                    'discount_set_one' => $discount_set_one,
                    'discount_set_two' => $discount_set_two,
                ];

                $view->with('discount_wheel', $data);
            });

            view()->composer([
                $data['theme'] . 'sections.trending_categories_one',
            ], function ($view) {
                $view->with('homeStyleWiseCategories', Category::where('home_style_one', 1)
                    ->where('status', 1)
                    ->get());
            });

            view()->composer([
                $data['theme'] . 'sections.trending_categories_three',
            ], function ($view) {
                $view->with('homeStyleWiseCategories', Category::where('home_style_three', 1)
                    ->where('status', 1)
                    ->get());
            });



            view()->composer([
                $data['theme'] . 'sections.trending_products_one',
            ], function ($view) use($isDemo,$productQuery,$wishlistProductIds) {

                $view->with('feature_products', $productQuery
                    ->when($isDemo == true, function ($query){
                        $query->where('home_style_one', 1);
                    })
                    ->where('in_featured', 1)
                    ->where('status', 1)
                    ->inRandomOrder()->take(8)->get());

                $view->with('latest_collections', $productQuery
                    ->when($isDemo == true, function ($query){
                        $query->where('home_style_one', 1);
                    })
                    ->where('in_new_arrival', 1)
                    ->where('status', 1)
                    ->inRandomOrder()->take(8)->get());

                if($isDemo == true){
                    $view->with('best_sellings', $productQuery
                        ->when($isDemo == true, function ($query){
                            $query->where('home_style_one', 1);
                        })
                        ->where('in_best_selling', 1)
                        ->where('status', 1)
                        ->inRandomOrder()->take(8)->get());
                }else{
                    $productCounts = ProductPurchaseDetails::pluck('product_id')->countBy()->toArray();
                    arsort($productCounts);
                    $maxCounts = array_slice($productCounts, 0, 8, true);
                    $maxCountKeys = array_keys($maxCounts);
                    $view->with('best_sellings', $productQuery->whereIn('id', $maxCountKeys)->get());
                }
                $view->with('wishlistProductIds', $wishlistProductIds);
            });

            view()->composer([
                $data['theme'] . 'sections.trending_products_three',
            ], function ($view) use ($isDemo,$productQuery,$wishlistProductIds) {
                $view->with('feature_products', $productQuery
                    ->when($isDemo == true, function ($query){
                        $query->where('home_style_three', 1);
                    })
                    ->where('in_featured', 1)
                    ->where('status', 1)
                    ->inRandomOrder()->take(8)->get());

                $view->with('latest_collections', $productQuery
                    ->when($isDemo == true, function ($query){
                        $query->where('home_style_three', 1);
                    })
                    ->where('in_new_arrival', 1)
                    ->where('status', 1)
                    ->inRandomOrder()->take(8)->get());

                if ($isDemo == true){
                    $view->with('best_sellings', $productQuery
                        ->when($isDemo == true, function ($query){
                            $query->where('home_style_three', 1);
                        })
                        ->where('in_best_selling', 1)
                        ->where('status', 1)
                        ->inRandomOrder()->take(8)->get());
                }else{
                    $productCounts = ProductPurchaseDetails::pluck('product_id')->countBy()->toArray();
                    arsort($productCounts);
                    $maxCounts = array_slice($productCounts, 0, 8, true);
                    $maxCountKeys = array_keys($maxCounts);
                    $view->with('best_sellings', $productQuery->whereIn('id', $maxCountKeys)->get());
                }
                $view->with('wishlistProductIds', $wishlistProductIds);
            });



            view()->composer([
                $data['theme'] . 'sections.latest_collection_two',
            ], function ($view) use($isDemo,$productQuery,$wishlistProductIds) {
                $view->with('latest_collections', $productQuery
                    ->when($isDemo == true, function ($query){
                        $query->where('home_style_two', 1);
                    })
                    ->where('in_new_arrival', 1)
                    ->where('status', 1)
                    ->inRandomOrder()->take(4)->get());
                $view->with('wishlistProductIds', $wishlistProductIds);
            });

            view()->composer([
                $data['theme'] . 'sections.week_deal_three',
            ], function ($view) use($isDemo,$productQuery,$wishlistProductIds) {
                $view->with('week_deals', $productQuery
                    ->when($isDemo == true, function ($query){
                        $query->where('home_style_three', 1);
                    })
                    ->where('in_week_deal', 1)
                    ->where('status', 1)
                    ->inRandomOrder()->take(4)->get());
                $view->with('wishlistProductIds', $wishlistProductIds);
            });

            $footerContent = Cache::remember('footer_content', now()->addMinutes(30), function () {
                return Content::with('contentDetails')->where('name', 'footer')->where('type', 'single')->first();
            });
            $languages = Cache::remember('active_languages', now()->addMinutes(30), function () {
                return Language::orderBy('name')->where('status', 1)->get();
            });
            $offerAlertContent = Cache::remember('offer_alert_content', now()->addMinutes(30), function () {
                return Content::with('contentDetails')->where('name', 'offer_alert')->where('type', 'single')->first();
            });


            view()->composer([
                $data['theme'] . 'partials.offer_alert',
            ], function ($view) use($footerContent,$offerAlertContent,$languages) {
                $view->with('footerContent', $footerContent);
                $view->with('content', $offerAlertContent);
                $view->with('languages', $languages);
            });


            view()->composer([
                $data['theme'] . 'sections.trending_product_two',
            ], function ($view) use ($isDemo,$productQuery,$wishlistProductIds) {
                $view->with('trending_products', $productQuery
                    ->when($isDemo == true, function ($query){
                        $query->where('home_style_two', 1);
                    })
                    ->where('in_trending', 1)
                    ->where('status', 1)
                    ->inRandomOrder()->take(4)->get());
                $view->with('wishlistProductIds', $wishlistProductIds);
            });

            view()->composer([
                $data['theme'] . 'sections.special_products_one',
            ], function ($view) use($productQuery,$wishlistProductIds) {
                $view->with('special_products', $productQuery
                    ->where('home_style_one', 1)
                    ->where('in_special', 1)
                    ->where('status', 1)
                    ->inRandomOrder()->take(4)->get());
                $view->with('wishlistProductIds', $wishlistProductIds);
            });

            view()->composer([
                $data['theme'] . 'partials.footer',
            ], function ($view) use($footerContent) {
                $view->with('content', $footerContent);
            });


            view()->composer([
                $data['theme'] . 'sections.blog_list_view',
            ], function ($view) {
                $pageSeo = Page::where('slug', 'blog-list-view')->first();
                $pageSeo['breadcrumb_image'] = $pageSeo->breadcrumb_status == 1 ?  getFile($pageSeo->breadcrumb_image_driver, $pageSeo->breadcrumb_image) : null;

                $view->with('pageSeo', $pageSeo);
                $view->with('blogs', Blog::with('category', 'details')->where('status', 1)->latest()->paginate(4));
                $view->with('recents', Blog::with('category', 'details')->where('status', 1)->latest()->take(3)->get());
                $view->with('categories', BlogCategory::withCount('blog')->get());
            });

            view()->composer([
                $data['theme'] . 'sections.blog_grid_view',
            ], function ($view) {
                $pageSeo = Page::where('slug', 'blog-grid-view')->first();
                $pageSeo['breadcrumb_image'] = $pageSeo->breadcrumb_status == 1 ?  getFile($pageSeo->breadcrumb_image_driver, $pageSeo->breadcrumb_image) : null;

                $view->with('pageSeo', $pageSeo);
                $view->with('blogs', Blog::with('category', 'details')->where('status', 1)->latest()->take(8)->get());
                $view->with('categories', BlogCategory::withCount('blog')->get());
            });


            view()->composer([
                $data['theme'] . 'partials.header',
                $data['theme'] . 'partials.header3',
                $data['theme'] . 'sections.footer',
                $data['theme'] . 'page',
            ], function ($view) use($languages) {
                $view->with('languages', $languages);
            });



            if (basicControl()->force_ssl == 1) {
                if ($this->app->environment('production') || $this->app->environment('local')) {
                    \URL::forceScheme('https');
                }
            }
            Mail::extend('sendinblue', function () {
                return (new SendinblueTransportFactory)->create(
                    new Dsn(
                        'sendinblue+api',
                        'default',
                        config('services.sendinblue.key')
                    )
                );
            });
            Mail::extend('sendgrid', function () {
                return (new SendgridTransportFactory)->create(
                    new Dsn(
                        'sendgrid+api',
                        'default',
                        config('services.sendgrid.key')
                    )
                );
            });
            Mail::extend('mandrill', function () {
                return (new MandrillTransportFactory)->create(
                    new Dsn(
                        'mandrill+api',
                        'default',
                        config('services.mandrill.key')
                    )
                );
            });
        } catch (\Exception $e) {
            //die("Could not connect to the database.  Please check your configuration." );
        }
    }
}
