<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\SendMail;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Page;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\ProductPurchaseDetails;
use App\Models\ProductPurchaseInfo;
use App\Models\ReviewRating;
use App\Models\SubcategoryDetail;
use App\Models\WishList;
use App\Services\FacebookPixelService;
use FacebookAds\Object\ServerSide\Content;
use FacebookAds\Object\ServerSide\CustomData;
use FacebookAds\Object\ServerSide\UserData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use function Aws\map;

class FrontendProductController extends Controller
{

    public function __construct()
    {
        try {
            $connection = DB::connection()->getPdo();
            $this->theme = template();
        } catch (\Exception $exception) {
            \Cache::forget('ConfigureSetting');

            die("Unable to establish a connection to the database. Please check your connection settings and try again later");
        }
    }

    public function productList()
    {
        try {

            DB::enableQueryLog();
            $pageSeo = Page::where('slug', 'products')->first();


            $pageSeo['breadcrumb_image'] = $pageSeo->breadcrumb_status == 1 ? getFile($pageSeo->breadcrumb_image_driver, $pageSeo->breadcrumb_image) : null;

            $query = Product::query()
                ->with(['media', 'category', 'vendor', 'variants_price'])
                ->where('status', 1)
                ->whereHas('variants_price', function ($q) {
                    $q->where('variants', '!=', null);
                });

            if ($search = request()->input('search')) {
                $search = str_replace('-', ' ', $search);
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', '%' . $search . '%');
                });
            }

            $data = [];
            if ($requestVendorName = request()->seller) {
                $query->whereHas('vendor', function ($q) use ($requestVendorName) {
                    $q->where('username', $requestVendorName);
                });
                $data['sellerProductCount'] = $query->count();
                $data['sellerName'] = $requestVendorName;
            }

            $requestCategories = request()->input('category') ?? request()->input('categories');
            if ($requestCategories) {
                $categoriesArray = explode(',', $requestCategories);
                $query->whereHas('category', function ($q) use ($categoriesArray) {
                    $q->whereIn('slug', $categoriesArray);
                });
            }

            if ($priceRange = request()->input('price_range')) {
                [$minPrice, $maxPrice] = explode('-', $priceRange);
                $query->whereBetween('price', [(float)$minPrice, (float)$maxPrice]);
            }

            $sortBy = request()->input('sortBy');
            if ($sortBy == 'latest') {
                $query->latest();
            } elseif ($sortBy == 'low_to_high') {
                $query->orderBy('price', 'ASC');
            } elseif ($sortBy == 'high_to_low') {
                $query->orderBy('price', 'DESC');
            }

            $query->when(config('demo.IS_CONTENT_FIXED') == true, function ($query)  {
                if(basicControl()->product_list_page_style == 'style_3'){
                    $categoriesId = config('category_demo.gadget');
                }
                elseif(basicControl()->product_list_page_style == 'style_2'){
                    $categoriesId = config('category_demo.jewelry');
                }
                if(basicControl()->product_list_page_style == 'style_1'){
                    $categoriesId = config('category_demo.fashion');
                }
                $query->whereIn('category_id',$categoriesId);
            });


            $products = $query->paginate(basicControl()->paginate);
            $wishlistProductIds = WishList::where('user_id', auth()->id())->pluck('product_id')->toArray();
            $categories = Category::with('subcategories', 'subcategories.details')->where('status', 1)->withCount('product')->get();


            if (basicControl()->product_list_page_style == 'style_3') {
                return view($this->theme . 'frontend.products.list.style_3', $data, compact('products', 'wishlistProductIds', 'categories', 'pageSeo'));
            } elseif (basicControl()->product_list_page_style == 'style_2'){

                return view($this->theme . 'frontend.products.list.style_2', $data, compact('products', 'wishlistProductIds', 'categories', 'pageSeo'));
            }
            else {
                 return view($this->theme . 'frontend.products.list.style_1', $data, compact('products', 'wishlistProductIds', 'categories', 'pageSeo'));
            }
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    public function loadProductList(Request $request)
    {
        $query = Product::with(['media', 'variants_price', 'category', 'vendor'])->where('status', 1)
            ->when(config('demo.IS_CONTENT_FIXED') == true, function ($query)  {
                $categoryOrders = config('category_demo');
                $orderByRaw = collect($categoryOrders)
                    ->map(function ($ids) {
                        return "FIELD(category_id, " . implode(',', $ids) . ")";
                    })
                    ->implode(', ');
                $orderIds = array_merge(...array_values($categoryOrders));
                $query->whereIn('category_id',$orderIds)
                    ->orderByRaw($orderByRaw);
            });

        if ($search = $request->search) {
            $search = str_replace('-', ' ', $search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%');
            });
        }

        if ($requestVendorName = $request->seller) {
            $query->whereHas('vendor', function ($q) use ($requestVendorName) {
                $q->where('username', $requestVendorName);
            });
        }

        if ($categories = $request->category) {
            $categoriesArray = explode(',', $categories);
            $query->whereHas('category', function ($q) use ($categoriesArray) {
                $q->whereIn('slug', $categoriesArray);
            });
        }

        if ($priceRange = $request->price_range) {
            [$minPrice, $maxPrice] = explode('-', $priceRange);
            $query->whereBetween('price', [(float)$minPrice, (float)$maxPrice]);
        }

        $sortBy = $request->sortBy;
        if ($sortBy == 'latest') {
            $query->latest();
        } elseif ($sortBy == 'low_to_high') {
            $query->orderBy('price', 'ASC');
        } elseif ($sortBy == 'high_to_low') {
            $query->orderBy('price', 'DESC');
        }

        if ($displayedProductIds = $request->displayedProductIds) {
            $query->whereNotIn('id', $displayedProductIds);
        }

        $productListPageStyle = preg_match("/product-list-style-one/i", url()->previous()) == 1 ? 6
            : (preg_match("/product-list-style-two/i", url()->previous()) == 1 ? 8
            : (preg_match("/product-list-style-three/i", url()->previous()) == 1 ? 4
            : (basicControl()->product_list_page_style == 'style_1' ? 6
            : (basicControl()->product_list_page_style == 'style_2' ? 8 : 4))));
        $offset = $request->offset;
        $products = $query->skip($offset)->take($productListPageStyle)->get();
        return response()->json($products);
    }


    public function productDetailsView($vendor, $slug, Request $request)
    {
        try {
            $product = Product::with(['media', 'variants_price', 'category'])->where('slug', $slug)->firstOrFail();
            $allVariants = $this->productVariants($product->variants_price);
            $relatedProducts = Product::with(['media', 'category'])
                ->where([
                    ['category_id', '=', $product->category_id],
                    ['subcategory_id', '=', $product->subcategory_id],
                    ['status', '=', 1],
                ])
                ->where('id', '!=', $product->id)
                ->latest()
                ->get()
                ->take(4);
            $wishlistProductIds = WishList::where('user_id', auth()->id())->pluck('product_id')->toArray();

            $productImage = null;
            $productImageDriver = optional($product->media)->image_driver ?? null;
            foreach ($product->media->image as $image) {
                $productImage = $image;
                break;
            }

            $existsPurchased = ProductPurchaseInfo::where('user_id', Auth::id())
                ->whereHas('productPurchaseDetails', function ($query) use ($product) {
                    $query->where('product_id', $product->id);
                })->exists();
            $isPurchased = $existsPurchased ? 1 : 0;
            $existsReview = ReviewRating::where('user_id', Auth::id())->where('product_id', $product->id)->exists();
            $isReview = $existsReview ? 1 : 0;

            $fbc = $_COOKIE["_fbc"] ?? null;
            $fbp = $_COOKIE["_fbp"] ?? null;
            $email = auth()->user()->email ?? "";
            $phone = auth()->user()->phone ?? "";
            $eventId = substr($fbc, -8);

            if (isset($fbc) && isset($fbp)) {
                $userData = (new UserData())
                    ->setClientIpAddress($_SERVER['REMOTE_ADDR'])
                    ->setClientUserAgent($_SERVER['HTTP_USER_AGENT'])
                    ->setFbc($fbc)
                    ->setFbp($fbp);

                if ($request['search'] == 'true') {
                    $userData->setEmails([$email])->setPhones([$phone]);
                    $contents = [];
                    $price = $product->price;
                    $quantity = 0;
                    $query = $request['query'];

                    foreach ($product->variants_price as $item2) {
                        $quantity += $item2->qty;
                    }
                    $contents[] = (new Content())
                        ->setProductId($product->id)
                        ->setQuantity($quantity)
                        ->setItemPrice($price);
                    $content_category = optional($product->category)->name ?? 'Any Category';
                    $customDataForSearch = (new CustomData())
                        ->setContents($contents)
                        ->setContentCategory($content_category)
                        ->setSearchString($query)
                        ->setValue($price)
                        ->setContentIds([1])
                        ->setCurrency(basicControl()->base_currency);
                    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
                    $current_url = $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
                    FacebookPixelService::eventTrigger($userData, $customDataForSearch, $eventId, 'Search', $current_url);
                }

                $customData = (new CustomData())
                    ->setContentIds([$product->id])
                    ->setContentName($product->title)
                    ->setContentCategory(optional($product->category)->name)
                    ->setContentType('product')
                    ->setValue($product->price)
                    ->setCurrency(basicControl()->base_currency);
                FacebookPixelService::eventTrigger($userData, $customData, $eventId, 'ViewContent', null);
            }

            $pageSeo = Page::where('slug', 'product-details')->first();
            $pageSeo = [
                'id' => $pageSeo->id,
                'slug' => $pageSeo->slug,
                'name' => $pageSeo->name,
                'type' => $pageSeo->type,
                'custom_link' => $pageSeo->custom_link,
                'template_name' => $pageSeo->template_name,
                'page_title' => $pageSeo->page_title ?? '',
                'meta_title' => $product->title ?? '',
                'meta_keywords' => $pageSeo->meta_keywords ?? '',
                'meta_description' => strip_tags($product->description) ?? '',
                'meta_image' => $productImage,
                'meta_image_driver' => $productImageDriver,
                'breadcrumb_status' => $pageSeo->breadcrumb_status,
                'status' => $pageSeo->status,
                'sub_title' => 'Products',
                'sub_title_url' => route('products'),
                'breadcrumb_image' => $pageSeo->breadcrumb_status == 1 ? getFile($pageSeo->breadcrumb_image_driver, $pageSeo->breadcrumb_image) : null,
            ];

            if (basicControl()->product_details_page_style == 'style_2') {
                return view($this->theme . 'frontend.products.details.style_2', compact('product', 'allVariants', 'relatedProducts', 'wishlistProductIds', 'isPurchased', 'isReview', 'pageSeo'));
            } else {
                return view($this->theme . 'frontend.products.details.style_1', compact('product', 'allVariants', 'relatedProducts', 'wishlistProductIds', 'isPurchased', 'isReview', 'pageSeo'));
            }
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    public function productQuickCartView(Request $request)
    {
        $id = $request->product_id;
        $product = Product::with(['media', 'variants_price'])->findOrFail($id);
        $allVariants = $this->productVariants($product->variants_price);
        return view($this->theme . 'frontend.products.quickProductCartView', compact('product', 'allVariants'));
    }


    protected function productVariants($variants)
    {
        $allVariants = collect([]);
        foreach ($variants as $item) {
            $allVariants->push($item->variants);
        }
        $result = [];

        foreach ($allVariants as $item) {
            foreach ($item as $key => $value) {
                if (!isset($result[$key])) {
                    $result[$key] = [];
                }
                if (!in_array($value, $result[$key])) {
                    $result[$key][] = $value;
                }
            }
        }
        return $result;
    }

    public function findProductDataWithVariants(Request $request)
    {
        $id = $request->id;
        $variants = $request->variants;
        $record = ProductPrice::where('product_id', $id)
            ->whereJsonContains('variants', $variants)
            ->first();

        if ($record) {
            return response()->json($record);
        } else {
            return response()->json(['message' => 'Record not found']);
        }

    }

    public function getProductsWithSubcategory($categoryName, $categoryId, $subcategoryName = null, $subcategoryId = null)
    {
        $pageSeo = Page::where('slug', 'product-with-category-subcategory')->first();
        $pageSeo['categoryName'] = kebab2Title($categoryName) ?? 'unknown';
        if ($subcategoryName != null) {
            $pageSeo['subcategoryName'] = kebab2Title($subcategoryName) ?? 'unknown';
        }
        $pageSeo['breadcrumb_image'] = $pageSeo->breadcrumb_status == 1 ? getFile($pageSeo->breadcrumb_image_driver, $pageSeo->breadcrumb_image) : null;

        $priceRange = Product::selectRaw('MAX(price) as max_price, MIN(price) as min_price')->first();
        $data['max'] = $priceRange->max_price;
        $data['min'] = $priceRange->min_price;

        $products = Product::with(['media', 'variants_price'])
            ->where('category_id', $categoryId)
            ->when($subcategoryId != null, function ($query) use ($subcategoryId) {
                return $query->where('subcategory_id', $subcategoryId);
            })
            ->where('status', 1)
            ->paginate(basicControl()->paginate);
        $categories = Category::with('subcategories', 'subcategories.details')->withCount('product')->get();
        $wishlistProductIds = WishList::where('user_id', auth()->id())->pluck('product_id')->toArray();
        if (basicControl()->product_list_page_style == 'style_2') {
            return view($this->theme . 'frontend.products.listWithCategorySubcategory.style_2', $data, compact('products', 'categories', 'categoryId', 'categoryName', 'subcategoryName', 'wishlistProductIds', 'pageSeo'));
        } else {
            return view($this->theme . 'frontend.products.listWithCategorySubcategory.style_1', $data, compact('products', 'categories', 'categoryId', 'categoryName', 'subcategoryName', 'wishlistProductIds', 'pageSeo'));
        }
    }


    public function productSearch(Request $request)
    {
        $search = $request->input('query');
        $products = Product::with(['media' => function ($query) {
            return $query->select('id', 'product_id', 'image', 'image_driver');
        }, 'category', 'variants_price', 'vendor'])->where('status', 1)
            ->select('id', 'title', 'slug', 'vendor_id')
            ->when(isset($search), function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'LIKE', '%' . $search . '%')
                        ->orWhereHas('category', function ($categoryQuery) use ($search) {
                            $categoryQuery->where('name', 'LIKE', '%' . $search . '%');
                        })
                        ->orWhereHas('category.subcategories.details', function ($detailQuery) use ($search) {
                            $detailQuery->where('name', 'LIKE', '%' . $search . '%');
                        });
                });
            })
            ->with('category.subcategories.details')
            ->get();

        $products->each(function ($product) {
            if ($product->media) {
                foreach ($product->media->image as $img) {
                    $productImg = getFile($product->media->image_driver, $img);
                    break;
                }
                $product->media->image = $productImg;

            }
        });
        return response()->json($products);
    }


    public function contactSendMessage(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|max:50',
            'email' => 'required|email|max:91',
            'subject' => 'required|max:100',
            'message' => 'required|max:1000',
        ]);
        $requestData = $request->except('_token', '_method');
        $name = $requestData['name'];
        $email_from = $requestData['email'];
        $subject = $requestData['subject'];
        $message = $requestData['message'] . "<br> Regards <br>" . $name;
        $from = $email_from;

        Mail::to(basicControl()->sender_email)->send(new SendMail($from, $subject, $message));
        return back()->with('success', 'Your message has been sent');
    }

    public function getSpinCouponData(Request $request)
    {
        $coupon = Coupon::findOrFail($request->coupon_id);
        return response()->json($coupon->coupon_code);
    }


    public function latestArrivalsProducts($categoryName, $categoryId)
    {
        $pageSeo = Page::where('slug', 'product-with-category-subcategory')->first();
        $pageSeo['categoryName'] = kebab2Title($categoryName) ?? 'unknown';
        $pageSeo['breadcrumb_image'] = $pageSeo->breadcrumb_status == 1 ? getFile($pageSeo->breadcrumb_image_driver, $pageSeo->breadcrumb_image) : null;

        $priceRange = Product::selectRaw('MAX(price) as max_price, MIN(price) as min_price')->first();
        $data['max'] = $priceRange->max_price;
        $data['min'] = $priceRange->min_price;

        $products = Product::with(['media', 'variants_price'])
            ->where('category_id', $categoryId)
            ->where('status', 1)
            ->latest()
            ->paginate(basicControl()->paginate);
        $categories = Category::with('subcategories', 'subcategories.details')->get();
        $wishlistProductIds = WishList::where('user_id', auth()->id())->pluck('product_id')->toArray();
        return view($this->theme . 'frontend.products.listWithCategorySubcategory', $data, compact('products', 'categories', 'categoryName', 'wishlistProductIds', 'pageSeo'));
    }

    public function bestSellersProducts($categoryName, $categoryId)
    {
        $pageSeo = Page::where('slug', 'product-with-category-subcategory')->first();
        $pageSeo['categoryName'] = kebab2Title($categoryName) ?? 'unknown';
        $pageSeo['breadcrumb_image'] = $pageSeo->breadcrumb_status == 1 ? getFile($pageSeo->breadcrumb_image_driver, $pageSeo->breadcrumb_image) : null;

        $productCounts = ProductPurchaseDetails::pluck('product_id')->countBy()->toArray();
        arsort($productCounts);
        $maxCounts = array_slice($productCounts, 0, 10, true);
        $maxCountKeys = array_keys($maxCounts);

        $products = Product::with(['media', 'variants_price'])
            ->whereIn('id', $maxCountKeys)
            ->where('category_id', $categoryId)
            ->where('status', 1)
            ->latest()
            ->paginate(basicControl()->paginate);
        $priceRange = Product::selectRaw('MAX(price) as max_price, MIN(price) as min_price')->first();
        $data['max'] = $priceRange->max_price;
        $data['min'] = $priceRange->min_price;
        $categories = Category::with('subcategories', 'subcategories.details')->get();
        $wishlistProductIds = WishList::where('user_id', auth()->id())->pluck('product_id')->toArray();
        return view($this->theme . 'frontend.products.listWithCategorySubcategory', $data, compact('products', 'categories', 'categoryName', 'wishlistProductIds', 'pageSeo'));
    }

    public function notExpensiveProducts($categoryName, $categoryId)
    {
        $pageSeo = Page::where('slug', 'product-with-category-subcategory')->first();
        $pageSeo['categoryName'] = kebab2Title($categoryName) ?? 'unknown';
        $pageSeo['breadcrumb_image'] = $pageSeo->breadcrumb_status == 1 ? getFile($pageSeo->breadcrumb_image_driver, $pageSeo->breadcrumb_image) : null;

        $productPrice = Product::pluck('price')->unique()->toArray();
        arsort($productPrice);
        $itemsToFetch = ceil(count($productPrice) / 2);
        $last50Percent = array_slice($productPrice, -$itemsToFetch, $itemsToFetch, true);

        $products = Product::with(['media', 'variants_price'])
            ->whereIn('price', $last50Percent)
            ->where('category_id', $categoryId)
            ->where('status', 1)
            ->latest()
            ->paginate(basicControl()->paginate);
        $priceRange = Product::selectRaw('MAX(price) as max_price, MIN(price) as min_price')->first();
        $data['max'] = $priceRange->max_price;
        $data['min'] = $priceRange->min_price;
        $categories = Category::with('subcategories', 'subcategories.details')->get();
        $wishlistProductIds = WishList::where('user_id', auth()->id())->pluck('product_id')->toArray();

        return view($this->theme . 'frontend.products.listWithCategorySubcategory', $data, compact('products', 'categories', 'categoryName', 'wishlistProductIds', 'pageSeo'));
    }

    public function ExpensiveProducts($categoryName, $categoryId)
    {
        $pageSeo = Page::where('slug', 'product-with-category-subcategory')->first();
        $pageSeo['categoryName'] = kebab2Title($categoryName) ?? 'unknown';
        $pageSeo['breadcrumb_image'] = $pageSeo->breadcrumb_status == 1 ? getFile($pageSeo->breadcrumb_image_driver, $pageSeo->breadcrumb_image) : null;

        $productPrice = Product::pluck('price')->unique()->toArray();
        arsort($productPrice);
        $itemsToFetch = ceil(count($productPrice) / 2);
        $firat50Percent = array_slice($productPrice, 0, $itemsToFetch, true);

        $products = Product::with(['media', 'variants_price'])
            ->whereIn('price', $firat50Percent)
            ->where('category_id', $categoryId)
            ->where('status', 1)
            ->latest()
            ->paginate(basicControl()->paginate);
        $priceRange = Product::selectRaw('MAX(price) as max_price, MIN(price) as min_price')->first();
        $data['max'] = $priceRange->max_price;
        $data['min'] = $priceRange->min_price;
        $categories = Category::with('subcategories', 'subcategories.details')->get();
        $wishlistProductIds = WishList::where('user_id', auth()->id())->pluck('product_id')->toArray();

        return view($this->theme . 'frontend.products.listWithCategorySubcategory', $data, compact('products', 'categories', 'categoryName', 'wishlistProductIds', 'pageSeo'));
    }

}
