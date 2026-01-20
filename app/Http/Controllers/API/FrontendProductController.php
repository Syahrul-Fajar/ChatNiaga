<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Page;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\ProductPurchaseDetails;
use App\Models\ProductPurchaseInfo;
use App\Models\ReviewRating;
use App\Models\SubcategoryDetail;
use App\Models\WishList;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FrontendProductController extends Controller
{
    use ApiResponse;

    public function productList()
    {
        try {
            $priceRange = Product::selectRaw('MAX(price) as max_price, MIN(price) as min_price')->first();
            if (!$priceRange) {
                return response()->json($this->withError('Product data not found'));
            }
            $productMaxPrice = (int)$priceRange->max_price;
            $productMinPrice = (int)$priceRange->min_price;
            $wishlistProductIds = WishList::where('user_id', auth()->id())->pluck('product_id')->toArray();

            $products = Product::with(['media', 'variants_price'])->where('status', 1)->latest()->paginate(basicControl()->paginate);

            if ($products->isEmpty()) {
                return response()->json($this->withError('Product data not found'));
            }
            $formatedProducts = $products->map(function ($product) use ($wishlistProductIds) {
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
                    'price' => (int)$product->price,
                    'cost_per_item' => (int)$product->cost_per_item,
                    'shipping_charge' => (int)$product->shipping_charge,
                    'tax' => (int)$product->tax,
                    'vat' => (int)$product->vat,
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
                            'price' => (int)$variant->price,
                            'compare_price' => (int)$variant->compare_price,
                            'cost_per_item' => (int)$variant->cost_per_item,
                            'profit' => (int)$variant->profit,
                            'margin' => $variant->margin . '%',
                        ];
                    }),
                ];
            });
            $products = $formatedProducts;
//            $categories = Category::where('status', 1)->get()->map(function ($category) {
//                return [
//                    'id' => $category->id,
//                    'name' => $category->name,
//                    'category_image' => getFile($category->category_image_driver, $category->category_image),
//                ];
//            });
//            if ($categories->isEmpty()) {
//                return response()->json($this->withError('Categories not found'));
//            }


            $data = compact('productMaxPrice', 'productMinPrice', 'products');
            return response()->json($this->withSuccess($data));
        } catch (\Exception $e) {
            return response()->json($this->withError($e->getMessage()));
        }
    }

    public function productDetailsView(Request $request, $slug = 'item-name', $id)
    {
        try {
            $product = Product::with(['media', 'variants_price'])->find($id);
            if (!$product) {
                return response()->json($this->withError('Product data not found'));
            }
            $allVariants = $this->productVariants($product->variants_price);
            $relatedProducts = Product::with(['media', 'variants_price'])
                ->where('category_id', $product->category_id)
                ->where('subcategory_id', $product->subcategory_id)
                ->where('status', 1)
                ->latest()
                ->get();
            if (!$relatedProducts) {
                return response()->json($this->withError('Related product data not found'));
            }

            $reviewRating = ReviewRating::where('product_id', $product->id);
            $reviewRatingTotal = $reviewRating->pluck('rating')->sum();
            $numberOfReviews = $reviewRating->count();
            $wishlistProductIds = WishList::where('user_id', auth()->id())->pluck('product_id')->toArray();
            $isInWishlist = in_array($id, $wishlistProductIds);

            $existsPurchased = ProductPurchaseInfo::where('user_id', Auth::id())
                ->whereHas('productPurchaseDetails', function ($query) use($product){
                    $query->where('product_id', $product->id);
                })->exists();

            $existsReview = ReviewRating::where('user_id', Auth::id())->where('product_id', $product->id)->exists();

            $formatedProduct = [
                'id' => $product->id,
                'category_id' => $product->category_id,
                'subcategory_id' => $product->subcategory_id,
                'vendor_id' => $product->vendor_id,
                'status' => $product->status,
                'is_wishlist' => $isInWishlist ? 1 : 0,
                'is_purchase' => $existsPurchased ? 1 : 0,
                'is_review' => $existsReview ? 1 : 0,
                'title' => $product->title,
                'slug' => $product->slug,
                'description' => $product->description,
                'meta_description' => $product->meta_description,
                'currency' => basicControl()->currency_symbol,
                'price' => (int)$product->price,
                'cost_per_item' => (int)$product->cost_per_item,
                'shipping_charge' => (int)$product->shipping_charge,
                'tax' => (int)$product->tax,
                'vat' => (int)$product->vat,
                'feature_product' => $product->feature_product,
                'total_rating' => $numberOfReviews,
                'average_rating' => $numberOfReviews > 0 ? round($reviewRatingTotal / $numberOfReviews) : 0,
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
                        'price' => (int)$variant->price,
                        'compare_price' => (int)$variant->compare_price,
                        'cost_per_item' => (int)$variant->cost_per_item,
                        'profit' => (int)$variant->profit,
                        'margin' => $variant->margin . '%',
                    ];
                }),
            ];

            $formatedRelatedProducts = $relatedProducts->map(function ($relatedProduct) use ($wishlistProductIds) {
                $reviewRating = ReviewRating::where('product_id', $relatedProduct->id);
                $reviewRatingTotal = $reviewRating->pluck('rating')->sum();
                $numberOfReviews = $reviewRating->count();
                $isInWishlist = in_array($relatedProduct->id, $wishlistProductIds);
                return [
                    'id' => $relatedProduct->id,
                    'category_id' => $relatedProduct->category_id,
                    'subcategory_id' => $relatedProduct->subcategory_id,
                    'vendor_id' => $relatedProduct->vendor_id,
                    'status' => $relatedProduct->status,
                    'is_wishlist' => $isInWishlist ? 1 : 0,
                    'title' => $relatedProduct->title,
                    'slug' => $relatedProduct->slug,
                    'description' => $relatedProduct->description,
                    'meta_description' => $relatedProduct->meta_description,
                    'currency' => basicControl()->currency_symbol,
                    'price' => (int)$relatedProduct->price,
                    'cost_per_item' => (int)$relatedProduct->cost_per_item,
                    'shipping_charge' => (int)$relatedProduct->shipping_charge,
                    'tax' => (int)$relatedProduct->tax,
                    'vat' => (int)$relatedProduct->vat,
                    'feature_product' => $relatedProduct->feature_product,
                    'total_rating' => $numberOfReviews,
                    'average_rating' => $numberOfReviews > 0 ? round($reviewRatingTotal / $numberOfReviews) : 0,
                    'created_at' => dateTime($relatedProduct->created_at),
                    'media' => [
                        'id' => $relatedProduct->media->id,
                        'images' => collect($relatedProduct->media->image)->map(function ($img) use ($relatedProduct) {
                            return getFile($relatedProduct->media->image_driver, $img);
                        }),
                    ],
                    'variants_price' => collect($relatedProduct->variants_price)->map(function ($variant) use ($relatedProduct) {
                        return [
                            'id' => $variant->id,
                            'variants_name' => $variant->variants_name,
                            'variants' => $variant->variants,
                            'qty' => (int)$variant->qty,
                            'price' => (int)$variant->price,
                            'compare_price' => (int)$variant->compare_price,
                            'cost_per_item' => (int)$variant->cost_per_item,
                            'profit' => (int)$variant->profit,
                            'margin' => $variant->margin . '%',
                        ];
                    }),
                ];
            });

            $product = $formatedProduct;
            $relatedProducts = $formatedRelatedProducts;
            $data = compact('product', 'allVariants', 'relatedProducts');
            return response()->json($this->withSuccess($data));
        } catch (\Exception $e) {
            return response()->json($this->withError($e->getMessage()));
        }
    }

    public function productFilter(Request $request)
    {
        try {
            $priceRange = Product::selectRaw('MAX(price) as max_price, MIN(price) as min_price')->first();
            if (!$priceRange) {
                return response()->json($this->withError('Product data not found.'));
            }
            $productMaxPrice = $priceRange->max_price;
            $productMinPrice = $priceRange->min_price;
            $rangeValues = $request->get('range_value');
            if (is_array($rangeValues) && count($rangeValues) >= 2) {
                $min = $rangeValues[0];
                $max = $rangeValues[1];
            } else {
                $priceRange = Product::selectRaw('MAX(price) as max_price, MIN(price) as min_price')->first();
                $min = $priceRange->min_price;
                $max = $priceRange->max_price;
            }

            $wishlistProductIds = WishList::where('user_id', auth()->id())->pluck('product_id')->toArray();

            $search = $request->search;
            $products = Product::with(['media', 'variants_price'])
                ->where('status', 1)
                ->when(isset($request->search), function ($query) use ($search) {
                    $query->where('slug', 'Like', '%' . $search . '%')
                        ->orWhere('title', 'Like', '%' . $search . '%');
                })
                ->when(isset($request->category), function ($query) use ($request) {
                    $query->whereIn('category_id', $request->category);
                })
                ->whereBetween('price', [$min, $max])
                ->latest()->paginate(basicControl()->paginate);

            if (!$products) {
                return response()->json($this->withError('Product data not found.'));
            }

            $formatedProducts = $products->map(function ($product) use ($wishlistProductIds) {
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
                    'price' => (int)$product->price,
                    'cost_per_item' => (int)$product->cost_per_item,
                    'shipping_charge' => (int)$product->shipping_charge,
                    'tax' => (int)$product->tax,
                    'vat' => (int)$product->vat,
                    'feature_product' => $product->feature_product,
                    'total_rating' => $numberOfReviews,
                    'average_rating' => $numberOfReviews > 0 ? round($reviewRatingTotal / $numberOfReviews) : 0,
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
                            'qty' => (int)$variant->qty,
                            'price' => (int)$variant->price,
                            'compare_price' => (int)$variant->compare_price,
                            'cost_per_item' => (int)$variant->cost_per_item,
                            'profit' => (int)$variant->profit,
                            'margin' => $variant->margin . '%',
                        ];
                    }),
                ];
            });
            $products = $formatedProducts;

//            $categories = Category::where('status', 1)->get()->map(function ($category) {
//                return [
//                    'id' => $category->id,
//                    'name' => $category->name,
//                    'category_image' => getFile($category->category_image_driver, $category->category_image),
//                ];
//            });
            $data = compact('min', 'max', 'productMinPrice', 'productMaxPrice', 'products');
            return response()->json($this->withSuccess($data));
        } catch (\Exception $e) {
            return response()->json($this->withError($e->getMessage()));
        }
    }

    public function productSorting($value = null)
    {
        try {
            $query = Product::with(['media', 'variants_price'])
                ->where('status', 1);
            if ($value == 'latest') {
                $query->latest();
            } elseif ($value == 'low_to_high') {
                $query->orderBy('price', 'ASC');
            } elseif ($value == 'high_to_low') {
                $query->orderBy('price', 'DESC');
            }
            $wishlistProductIds = WishList::where('user_id', auth()->id())->pluck('product_id')->toArray();

            $products = $query->paginate(basicControl()->paginate);
            $formatedProducts = $products->map(function ($product) use ($wishlistProductIds) {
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
                    'price' => (int)$product->price,
                    'cost_per_item' => (int)$product->cost_per_item,
                    'shipping_charge' => (int)$product->shipping_charge,
                    'tax' => (int)$product->tax,
                    'vat' => (int)$product->vat,
                    'feature_product' => $product->feature_product,
                    'total_rating' => $numberOfReviews,
                    'average_rating' => $numberOfReviews > 0 ? round($reviewRatingTotal / $numberOfReviews) : 0,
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
                            'price' => (int)$variant->price,
                            'compare_price' => (int)$variant->compare_price,
                            'cost_per_item' => (int)$variant->cost_per_item,
                            'profit' => (int)$variant->profit,
                            'margin' => $variant->margin . '%',
                        ];
                    }),
                ];
            });
            $sortingValue = $value;
            $products = $formatedProducts;
            $data = compact('sortingValue', 'products');
            return response()->json($this->withSuccess($data));
        } catch (\Exception $e) {
            return response()->json($this->withError($e->getMessage()));
        }
    }

    public function productQuickCartView(Request $request)
    {
        try {
            $id = $request->product_id;
            $product = Product::with(['media', 'variants_price'])->find($id);
            if (!$product) {
                return response()->json($this->withError('Product data not found'));
            }
            $allVariants = $this->productVariants($product->variants_price);

            $formatedProduct = [
                'id' => $product->id,
                'category_id' => $product->category_id,
                'subcategory_id' => $product->subcategory_id,
                'vendor_id' => $product->vendor_id,
                'status' => $product->status,
                'title' => $product->title,
                'slug' => $product->slug,
                'description' => $product->description,
                'meta_description' => $product->meta_description,
                'price' => $product->price,
                'cost_per_item' => $product->cost_per_item,
                'shipping_charge' => $product->shipping_charge,
                'tax' => $product->tax,
                'vat' => $product->vat,
                'feature_product' => $product->feature_product,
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
                        'price' => $variant->price,
                        'compare_price' => $variant->compare_price,
                        'cost_per_item' => $variant->cost_per_item,
                        'profit' => $variant->profit,
                        'margin' => $variant->margin . '%',
                    ];
                }),
            ];
            $product = $formatedProduct;
            $data = compact('allVariants', 'product');
            return response()->json($this->withSuccess($data));
        } catch (\Exception $e) {
            return response()->json($this->withError($e->getMessage()));
        }
    }

    public function findProductDataWithVariants(Request $request)
    {
        $id = $request->id;
        $variants = json_decode($request->variants);
        $record = ProductPrice::where('product_id', $id)
            ->whereJsonContains('variants', $variants)
            ->get();

        $formatedRecord = $record->map(function ($record) {
            return [
                'id' => $record->id,
                'product_id' => $record->product_id,
                'variants_name' => $record->variants_name,
                'variants' => $record->variants,
                'qty' => $record->qty,
                'price' => $record->price,
                'compare_price' => $record->compare_price,
                'cost_per_item' => $record->cost_per_item,
                'profit' => $record->profit,
                'margin' => $record->margin . '%',
            ];
        });
        if ($record->isNotEmpty()) {
            return response()->json($this->withSuccess($formatedRecord));
        } else {
            return response()->json($this->withError('Record not found'));
        }
    }

    public function getProductsWithSubcategory($categoryName, $categoryId, $subcategoryName = null, $subcategoryId = null)
    {
        try {
            $products = Product::with(['media', 'variants_price'])
                ->where('category_id', $categoryId)
                ->when($subcategoryId != null, function ($query) use ($subcategoryId) {
                    return $query->where('subcategory_id', $subcategoryId);
                })
                ->where('status', 1)
                ->paginate(basicControl()->paginate);

            if (!$products) {
                return response()->json($this->withError('Product data not found'));
            }
            $wishlistProductIds = WishList::where('user_id', auth()->id())->pluck('product_id')->toArray();
            $formatedProducts = $products->map(function ($product) use ($wishlistProductIds) {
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
                    'price' => (int)$product->price,
                    'cost_per_item' => (int)$product->cost_per_item,
                    'shipping_charge' => (int)$product->shipping_charge,
                    'tax' => $product->tax,
                    'vat' => $product->vat,
                    'feature_product' => $product->feature_product,
                    'total_rating' => $numberOfReviews,
                    'average_rating' => $numberOfReviews > 0 ? round($reviewRatingTotal / $numberOfReviews) : 0,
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
                            'price' => (int)$variant->price,
                            'compare_price' => (int)$variant->compare_price,
                            'cost_per_item' => (int)$variant->cost_per_item,
                            'profit' => (int)$variant->profit,
                            'margin' => $variant->margin . '%',
                        ];
                    }),
                ];
            });
            $products = $formatedProducts;

            $data = compact('products');
            return response()->json($this->withSuccess($data));
        } catch (\Exception $e) {
            return response()->json($this->withError($e->getMessage()));
        }
    }

    public function productSearch(Request $request)
    {
        $priceRange = Product::selectRaw('MAX(price) as max_price, MIN(price) as min_price')->first();
        if (!$priceRange) {
            return response()->json($this->withError('Product data not found'));
        }
        $productMaxPrice = (int)$priceRange->max_price;
        $productMinPrice = (int)$priceRange->min_price;
        $wishlistProductIds = WishList::where('user_id', auth()->id())->pluck('product_id')->toArray();

        $search = $request->search_input;
        $products = Product::where('status', 1)
            ->with('category.subcategories.details', 'media', 'variants_price')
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
            ->get();
        if (!$products) {
            return response()->json($this->withError('Product data not found'));
        }

        $formatedProducts = $products->map(function ($product) use ($wishlistProductIds) {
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
                'price' => (int)$product->price,
                'cost_per_item' => (int)$product->cost_per_item,
                'shipping_charge' => (int)$product->shipping_charge,
                'tax' => (int)$product->tax,
                'vat' => (int)$product->vat,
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
                        'price' => (int)$variant->price,
                        'compare_price' => (int)$variant->compare_price,
                        'cost_per_item' => (int)$variant->cost_per_item,
                        'profit' => (int)$variant->profit,
                        'margin' => $variant->margin . '%',
                    ];
                }),
            ];
        });
        $products = $formatedProducts;
        $data = compact('productMaxPrice', 'productMinPrice', 'products');
        return response()->json($this->withSuccess($data));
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


}
