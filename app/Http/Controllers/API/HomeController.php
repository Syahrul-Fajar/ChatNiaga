<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Mail\SendMail;
use App\Models\Attribute;
use App\Models\Category;
use App\Models\Deposit;
use App\Models\Gateway;
use App\Models\Kyc;
use App\Models\Language;
use App\Models\Order;
use App\Models\Page;
use App\Models\Payout;
use App\Models\Product;
use App\Models\ProductPurchaseDetails;
use App\Models\ReviewRating;
use App\Models\Subcategory;
use App\Models\Subscriber;
use App\Models\User;
use App\Models\WishList;
use App\Traits\ApiResponse;
use App\Traits\Upload;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class HomeController extends Controller
{
    use ApiResponse;
    use Upload;


    public function dashboard()
    {
        $user = Auth::user();
        $data['available_balance'] = currencyPosition($user->balance);

        //for seller
        if ($user->customer_type == 1){
            $productPurchaseDetails = ProductPurchaseDetails::with('productPurchaseInfo')
                ->where('vendor_id', Auth::id())
                ->get();
            $payout = Payout::where('user_id', Auth::id());
            $currentMonth = Carbon::now()->month;

            $data['last_payout'] = currencyPosition($payout->latest()->first()->amount_in_base_currency) ?? 0;
            $data['this_month_order'] = $productPurchaseDetails->filter(function ($query) use ($currentMonth) {
                return $query->created_at->month == $currentMonth;
            })->pluck('product_purchase_infos_id')->unique()->count();

            $data['this_month_earning'] = currencyPosition($productPurchaseDetails->filter(function ($query) use ($currentMonth) {
                return $query->created_at->month == $currentMonth;
            })->map(function ($qq) {
                return $qq->price * $qq->quantity;
            })->sum());

            $data['total_orders'] = $productPurchaseDetails->pluck('product_purchase_infos_id')->unique()->count();

            $today = Carbon::today();
            $data['today_orders'] = $productPurchaseDetails->filter(function ($order) use ($today) {
                return $order->created_at->toDateString() === $today->toDateString();
            })->count();

            $data['total_earned'] = currencyPosition($productPurchaseDetails->map(function ($query) {
                return $query->price * $query->quantity;
            })->sum());

            return response()->json($this->withSuccess($data));
        }else{
            $orders = Order::where('user_id', Auth::id())
                ->get();

            $currentMonth = Carbon::now()->month;
            $data['this_month_order'] = $orders->filter(function ($query) use ($currentMonth) {
                return $query->created_at->month == $currentMonth;
            })->pluck('user_id')->unique()->count();

            $data['total_orders'] = $orders->count();
            $data['firebaseNotify'] = config('firebase');
            return response()->json($this->withSuccess($data));
        }
    }


    public function gateways()
    {
        $gateways = Gateway::get()->map(function ($item) {
            $item->image = getFile($item->driver, $item->image);
            return $item;
        });
        if (!$gateways){
            return response()->json($this->withError('Gateway data not found'));
        }
        return response()->json($this->withSuccess($gateways));
    }


    public function categories()
    {
        try {
            $categories = Category::all();
            if (!$categories){
                return response()->json($this->withError('Category data not found'));
            }
            $formatedCategories = $categories->map(function ($item){
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'category_image' => getFile($item->category_image_driver, $item->category_image),
                ];
            });
            return response()->json($this->withSuccess($formatedCategories));
        }catch (\Exception $exception){
            return response()->json($this->withError($exception->getMessage()));
        }
    }

    public function categoriesWithActiveSubcategories()
    {
        $categoriesWithActiveSubcategories = Category::with(['activeSubcategories', 'activeSubcategories.details'])
            ->withCount(['activeSubcategories'])
            ->where('status', 1)
            ->get();
        if (!$categoriesWithActiveSubcategories){
            return response()->json($this->withError('Category data not found'));
        }

        $formatedCategoriesWithActiveSubcategories = $categoriesWithActiveSubcategories->map(function ($item){
            return [
              'id' => $item->id,
              'name' => $item->name,
              'category_image' => getFile($item->category_image_driver, $item->category_image),
              'active_subcategories_count' => $item->active_subcategories_count,
              'active_subcategories' => collect($item->activeSubcategories)->map(function ($subItem){
                  return [
                      'id' => $subItem->id,
                      'name' => $subItem->details->name,
                      'slug' => $subItem->details->slug,
                      'image' => getFile($subItem->details->subcategory_image_driver, $subItem->details->subcategory_image),
                  ];
              }),
            ];
        });
        return response()->json($this->withSuccess($formatedCategoriesWithActiveSubcategories));
    }

    public function subcategories()
    {
        try {
            $subcategories = Subcategory::with('details')->get();
            if (!$subcategories){
                return response()->json($this->withError('Subcategory data not found'));
            }
            $formatedSubcategories = $subcategories->map(function ($item){
                return [
                    'id' => $item->id,
                    'name' => $item->details->name,
                    'slug' => $item->details->slug,
                    'category_id' => $item->category_id,
                    'category_name' => $item->category->name,
                ];
            });
            return response()->json($this->withSuccess($formatedSubcategories));
        }catch (\Exception $exception){
            return response()->json($this->withError($exception->getMessage()));
        }
    }

    public function getSubcategory(Request $request)
    {
        try {
            $subcategories = Subcategory::with(['details'])->where('category_id', $request->category_id)->get();
            if (!$subcategories){
                return response()->json($this->withError('Subcategory data not found'));
            }
            $formatedSubcategories = $subcategories->map(function ($item){
                return [
                    'id' => $item->id,
                    'category_id' => $item->category_id,
                    'name' => $item->details->name,
                    'slug' => $item->details->slug,
                ];
            });
            return response()->json($this->withSuccess($formatedSubcategories));
        }catch (\Exception $exception){
            return response()->json($this->withError($exception->getMessage()));
        }
    }

    public function attributes()
    {
        try {
            $attributes = Attribute::all();
            if (!$attributes){
                return response()->json($this->withError('Attributes not found'));
            }
            $formatedAttributes = $attributes->map(function ($item){
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                ];
            });
            return response()->json($this->withSuccess($formatedAttributes));
        }catch (\Exception $exception){
            return response()->json($this->withError($exception->getMessage()));
        }
    }

    public function subscribe(Request $request)
    {
        try {
            $rules = [
                'email' => 'required|email|max:255|unique:subscribers'
            ];
            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return response()->json($this->withError(collect($validator->errors())->collapse()));
            }
            $data = new Subscriber();
            $data->email = $request->email;
            $data->save();
            return response()->json($this->withSuccess('Subscribed Successfully'));
        } catch (\Exception $e) {
            return response()->json($this->withError(collect($e->getMessage())));
        }
    }

    public function featureProducts()
    {
        try {
            $priceRange = Product::selectRaw('MAX(price) as max_price, MIN(price) as min_price')->first();
            if(!$priceRange){
                return response()->json($this->withError('Product data not found'));
            }
            $productMaxPrice = (int) $priceRange->max_price;
            $productMinPrice = (int) $priceRange->min_price;
            $wishlistProductIds = WishList::where('user_id', auth()->id())->pluck('product_id')->toArray();


            $featureProducts = Product::with(['media', 'variants_price'])->where('feature_product', 1)->get();
            if (!$featureProducts){
                return response()->json($this->withError('Feature products not found'));
            }

            $formatedFeatureProducts = $featureProducts->map(function ($product) use ($wishlistProductIds){
                $reviewRating = ReviewRating::where('product_id', $product->id);
                $reviewRatingTotal = $reviewRating->pluck('rating')->sum();
                $numberOfReviews = $reviewRating->count();
                $isInWishlist = in_array($product->id, $wishlistProductIds);
                return [
                    'id' => $product->id,
                    'category_id' => $product->category_id,
                    'subcategory_id' => $product->subcategory_id,
                    'vendor_id' => $product->vendor_id,
                    'status' => $product->status,
                    'is_wishlist' => $isInWishlist ? 1 : 0,
                    'title' => $product->title,
                    'slug' => $product->slug,
                    'description' => $product->description,
                    'meta_description' => $product->meta_description,
                    'currency' => basicControl()->currency_symbol,
                    'price' => (int) $product->price,
                    'cost_per_item' => (int) $product->cost_per_item,
                    'shipping_charge' => (int) $product->shipping_charge,
                    'tax' => (int) $product->tax,
                    'vat' => (int) $product->vat,
                    'feature_product' => $product->feature_product,
                    'total_rating' => $numberOfReviews,
                    'average_rating' => $numberOfReviews > 0 ? round($reviewRatingTotal / $numberOfReviews) : 0,
                    'is_cart' => 0,
                    'created_at' => dateTime($product->created_at),
                    'media' => [
                        'id' => $product->media->id,
                        'images' => collect($product->media->image)->map(function ($img) use ($product) {
                            return getFile($product->media->image_driver, $img);
                        }),
                    ],
                    'variants_price' => collect($product->variants_price)->map(function ($variant) use ($product) {
                        return [
                            'id' => $variant->id,
                            'variants_name' => $variant->variants_name,
                            'variants' => $variant->variants,
                            'qty' => $variant->qty,
                            'price' => (int) $variant->price,
                            'compare_price' => (int) $variant->compare_price,
                            'cost_per_item' => (int) $variant->cost_per_item,
                            'profit' => (int) $variant->profit,
                            'margin' => $variant->margin.'%',
                        ];
                    }),
                ];
            });

            $featureProducts = $formatedFeatureProducts;
            $data = compact( 'productMaxPrice', 'productMinPrice', 'featureProducts');
            return response()->json($this->withSuccess($data));
        }catch (\Exception $exception){
            return response()->json($this->withError($exception->getMessage()));
        }
    }

    public function bestSellingProducts()
    {
        try {
            $productCounts = ProductPurchaseDetails::pluck('product_id')->countBy()->toArray();
            arsort($productCounts);
            $maxCounts = array_slice($productCounts, 0, 4, true);
            $maxCountKeys = array_keys($maxCounts);
            $bestSellingProducts = Product::with(['media', 'variants_price'])->whereIn('id', $maxCountKeys)->get();
            if (!$bestSellingProducts){
                return response()->json($this->withError('Best selling products not found'));
            }

            $priceRange = Product::selectRaw('MAX(price) as max_price, MIN(price) as min_price')->first();
            if(!$priceRange){
                return response()->json($this->withError('Product data not found'));
            }
            $productMaxPrice = (int) $priceRange->max_price;
            $productMinPrice = (int) $priceRange->min_price;
            $wishlistProductIds = WishList::where('user_id', auth()->id())->pluck('product_id')->toArray();

            $formatedBestSellingProducts = $bestSellingProducts->map(function ($product) use ($wishlistProductIds){
                $reviewRating = ReviewRating::where('product_id', $product->id);
                $reviewRatingTotal = $reviewRating->pluck('rating')->sum();
                $numberOfReviews = $reviewRating->count();
                $isInWishlist = in_array($product->id, $wishlistProductIds);
                return [
                    'id' => $product->id,
                    'category_id' => $product->category_id,
                    'subcategory_id' => $product->subcategory_id,
                    'vendor_id' => $product->vendor_id,
                    'status' => $product->status,
                    'is_wishlist' => $isInWishlist ? 1 : 0,
                    'title' => $product->title,
                    'slug' => $product->slug,
                    'description' => $product->description,
                    'meta_description' => $product->meta_description,
                    'currency' => basicControl()->currency_symbol,
                    'price' => (int) $product->price,
                    'cost_per_item' => (int) $product->cost_per_item,
                    'shipping_charge' => (int) $product->shipping_charge,
                    'tax' => (int) $product->tax,
                    'vat' => (int) $product->vat,
                    'feature_product' => $product->feature_product,
                    'total_rating' => $numberOfReviews,
                    'average_rating' => $numberOfReviews > 0 ? round($reviewRatingTotal / $numberOfReviews) : 0,
                    'is_cart' => 0,
                    'created_at' => dateTime($product->created_at),
                    'media' => [
                        'id' => $product->media->id,
                        'images' => collect($product->media->image)->map(function ($img) use ($product) {
                            return getFile($product->media->image_driver, $img);
                        }),
                    ],
                    'variants_price' => collect($product->variants_price)->map(function ($variant) use ($product) {
                        return [
                            'id' => $variant->id,
                            'variants_name' => $variant->variants_name,
                            'variants' => $variant->variants,
                            'qty' => $variant->qty,
                            'price' => (int) $variant->price,
                            'compare_price' => (int) $variant->compare_price,
                            'cost_per_item' => (int) $variant->cost_per_item,
                            'profit' => (int) $variant->profit,
                            'margin' => $variant->margin.'%',
                        ];
                    }),
                ];
            });
            $bestSellingProducts = $formatedBestSellingProducts;
            $data = compact( 'productMaxPrice', 'productMinPrice', 'bestSellingProducts');
            return response()->json($this->withSuccess($data));
        }catch (\Exception $exception){
            return response()->json($this->withError($exception->getMessage()));
        }
    }

    public function latestCollectionProducts()
    {
        try {
            $latestCollectionProducts = Product::with(['media', 'variants_price'])->latest()->take(5)->get();
            if (!$latestCollectionProducts){
                return response()->json($this->withError('Latest collection products not found'));
            }

            $priceRange = Product::selectRaw('MAX(price) as max_price, MIN(price) as min_price')->first();
            if(!$priceRange){
                return response()->json($this->withError('Product data not found'));
            }
            $productMaxPrice = (int) $priceRange->max_price;
            $productMinPrice = (int) $priceRange->min_price;
            $wishlistProductIds = WishList::where('user_id', auth()->id())->pluck('product_id')->toArray();

            $formatedLatestCollectionProducts = $latestCollectionProducts->map(function ($product) use ($wishlistProductIds){
                $reviewRating = ReviewRating::where('product_id', $product->id);
                $reviewRatingTotal = $reviewRating->pluck('rating')->sum();
                $numberOfReviews = $reviewRating->count();
                $isInWishlist = in_array($product->id, $wishlistProductIds);

                return [
                    'id' => $product->id,
                    'category_id' => $product->category_id,
                    'subcategory_id' => $product->subcategory_id,
                    'vendor_id' => $product->vendor_id,
                    'status' => $product->status,
                    'is_wishlist' => $isInWishlist ? 1 : 0,
                    'title' => $product->title,
                    'slug' => $product->slug,
                    'description' => $product->description,
                    'meta_description' => $product->meta_description,
                    'currency' => basicControl()->currency_symbol,
                    'price' => (int) $product->price,
                    'cost_per_item' => (int) $product->cost_per_item,
                    'shipping_charge' => (int) $product->shipping_charge,
                    'tax' => (int) $product->tax,
                    'vat' => (int) $product->vat,
                    'feature_product' => $product->feature_product,
                    'total_rating' => $numberOfReviews,
                    'average_rating' => $numberOfReviews > 0 ? round($reviewRatingTotal / $numberOfReviews) : 0,
                    'is_cart' => 0,
                    'created_at' => dateTime($product->created_at),
                    'media' => [
                        'id' => $product->media->id,
                        'images' => collect($product->media->image)->map(function ($img) use ($product) {
                            return getFile($product->media->image_driver, $img);
                        }),
                    ],
                    'variants_price' => collect($product->variants_price)->map(function ($variant) use ($product) {
                        return [
                            'id' => $variant->id,
                            'variants_name' => $variant->variants_name,
                            'variants' => $variant->variants,
                            'qty' => $variant->qty,
                            'price' => (int) $variant->price,
                            'compare_price' => (int) $variant->compare_price,
                            'cost_per_item' => (int) $variant->cost_per_item,
                            'profit' => (int) $variant->profit,
                            'margin' => $variant->margin.'%',
                        ];
                    }),
                ];
            });
            $latestCollectionProducts = $formatedLatestCollectionProducts;
            $data = compact( 'productMaxPrice', 'productMinPrice', 'latestCollectionProducts');
            return response()->json($this->withSuccess($data));
        }catch (\Exception $exception){
            return response()->json($this->withError($exception->getMessage()));
        }
    }

    public function contactSendMessage(Request $request)
    {
        try {
            $rules = [
                'name' => 'required|max:50',
                'email' => 'required|email|max:91',
                'subject' => 'required|max:100',
                'message' => 'required|max:1000',
            ];
            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return response()->json($this->withError(collect($validator->errors())->collapse()));
            }

            $name = $request->name;
            $email_from = $request->email;
            $subject = $request->subject;
            $message = $request->message . "<br> Regards <br>" . $name;
            $from = $email_from;
            Mail::to(basicControl()->sender_email)->send(new SendMail($from, $subject, $message));
            return response()->json($this->withSuccess('Message Sent Successfully'));
        }catch (\Exception $e){
            return response()->json($this->withError($e->getMessage()));
        }
    }


    public function deleteAccount($id)
    {
        $userData = User::find($id);
        $userData->delete();
        return response()->json($this->withSuccess('User has been Deleted Successfully'));
    }


}
