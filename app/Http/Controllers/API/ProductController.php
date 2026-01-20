<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductMedia;
use App\Models\ProductPrice;
use App\Models\ProductPurchaseDetails;
use App\Models\ProductPurchaseInfo;
use App\Models\ReviewRating;
use App\Models\Subcategory;
use App\Models\SubcategoryDetail;
use App\Models\WishList;
use App\Traits\ApiResponse;
use App\Traits\Upload;
use Google\Service\Walletobjects\PurchaseDetails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    use ApiResponse, Upload;

    public function index()
    {
        try {
            $user = Auth::user();
            $products = Product::with(['media', 'variants_price'])
                ->where('vendor_id', $user->id)
                ->orderBy('id', 'DESC')
                ->paginate(basicControl()->paginate);
            if (!$products){
                return response()->json($this->withError('Products not found.'));
            }

            $wishlistProductIds = WishList::where('user_id', auth()->id())->pluck('product_id')->toArray();

            $formatedProducts = $products->getCollection()->map(function ($item) use ($wishlistProductIds) {
                $reviewRating = ReviewRating::where('product_id', $item->id);
                $reviewRatingTotal = $reviewRating->pluck('rating')->sum();
                $numberOfReviews = $reviewRating->count();
                $isInWishlist = in_array($item->id, $wishlistProductIds);

                $categoryName = Category::where('id', $item->category_id)->value('name');
                $subcategoryName = SubcategoryDetail::where('subcategory_id', $item->subcategory_id)->value('name');
                $status = [
                    0 => 'Unpublished',
                    1 => 'Published',
                ][$item->status];

                $formatedMedia =  [
                    'id' => $item->media->id,
                    'image' => array_map(function ($img) use ($item){
                        return getFile($item->media->image_driver, $img);
                    }, $item->media->image),
                ];
                $formatedVariantPrice = $item->variants_price->map(function ($variant){
                    return [
                        'id' => $variant->id,
                        'variants_name' => $variant->variants_name,
                        'variants' => $variant->variants,
                        'qty' => $variant->qty,
                        'price' => currencyPosition($variant->price),
                        'compare_price' => currencyPosition($variant->compare_price),
                        'cost_per_item' => currencyPosition($variant->cost_per_item),
                        'profit' => currencyPosition($variant->profit),
                        'margin' => $variant->margin.'%',
                    ];
                });

                return [
                    'id' => $item->id,
                    'category_name' => $categoryName,
                    'subcategory_name' => $subcategoryName,
                    'vendor_id' => $item->vendor_id,
                    'status' => $status,
                    'is_wishlist' => $isInWishlist ? 1 : 0,
                    'title' => $item->title,
                    'slug' => $item->slug,
                    'description' => $item->description,
                    'meta_description' => $item->meta_description,
                    'currency' => basicControl()->currency_symbol,
                    'price' => (int) $item->price,
                    'cost_per_item' => (int) $item->cost_per_item,
                    'shipping_charge' => (int) $item->shipping_charge,
                    'tax' => (int) $item->tax,
                    'vat' => (int) $item->vat,
                    'total_rating' => $numberOfReviews,
                    'average_rating' => $numberOfReviews > 0 ? round($reviewRatingTotal / $numberOfReviews) : 0,
                    'media' => $formatedMedia,
                    'variants_price' => $formatedVariantPrice,
                ];
            });
            $products->setCollection($formatedProducts);

            return $products;
        }catch (\Exception $exception){
            return response()->json($this->withError($exception->getMessage()));
        }
    }


    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $rules = ([
                'title' => 'required',
                'description' => 'required|max:2000',
                'images' => 'required',
                'price' => 'required',
                'category_id' => 'required',
            ]);

            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return response()->json($this->withError(collect($validator->errors())->collapse()));
            }

            $product = Product::create([
                'title' => $request->title,
                'slug' => Str::slug($request->title),
                'description' => $request->description,
                'price' => $request->price,
                'compare_price' => $request->compare_price,
                'cost_per_item' => $request->cost_per_item,
                'shipping_charge' => $request->shipping_charge ?? 0,
                'tax' => $request->tax ?? 0,
                'vat' => $request->vat ?? 0,
                'status' => $request->status,
                'feature_product' => $request->feature_product ?? 0,
                'vendor_id' => Auth::id(),
                'category_id' => $request->category_id,
                'subcategory_id' => $request->subcategory_id,
            ]);

            if (json_decode($request->variantsComObj) !== null){
                foreach (json_decode($request->variantsComObj) as  $item) {
                    ProductPrice::create([
                        'product_id' => $product->id,
                        'variants' => $item->variants,
                        'variants_name' => $item->variant_name,
                        'price' => $item->price ?? 0,
                        'compare_price' => $item->compare_price ?? 0,
                        'cost_per_item' => $item->cost_per_item ?? 0,
                        'profit' => $item->profit ?? 0,
                        'margin' => $item->margin ?? 0,
                        'qty' => $item->qty ?? 0,
                    ]);
                }
            }else{
                ProductPrice::create([
                    'product_id' => $product->id,
                    'variants' => null,
                    'variants_name' => null,
                    'price' => $request->price ?? 0,
                    'compare_price' => $request->compare_price ?? 0,
                    'cost_per_item' => $request->cost_per_item ?? 0,
                    'profit' => $request->profit ?? 0,
                    'margin' => $request->margin ?? 0,
                ]);
            }

            $path = array();
            if ($request->hasFile('images')) {
                foreach ($request->images as $img){
                    $images = $this->fileUpload($img, config('filelocation.product.path'), null, null, 'webp', 99);
                    $path[] = $images['path'];
                }
            }
            ProductMedia::create([
                'product_id' => $product->id,
                'image' => $path ?? null,
                'image_driver' => $images['driver'] ?? null,
            ]);
            DB::commit();
            return response()->json($this->withSuccess('Product saved successfully.'));
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($this->withError($e->getMessage()));
        }
    }

    public function edit($slug = 'item-name', $id)
    {
        try {
            $product = Product::with(['media', 'variants_price'])->find($id);
            if (!$product){
                return response()->json($this->withError('Product not found.'));
            }
            $images = [];
            $newImage = [];
            foreach ($product->media->image as $item){
                $newImage[] = $item;
                $images[] = getFile($product->media->image_driver, $item);
            }

            $categoryName = Category::where('id', $product->category_id)->value('name');
            $subcategoryName = SubcategoryDetail::where('subcategory_id', $product->subcategory_id)->value('name');
            $status = [
                0 => 'Unpublished',
                1 => 'Published',
            ][$product->status];

            $formatedMedia =  [
                'id' => $product->media->id,
                'image' => array_map(function ($img) use ($product){
                    return getFile($product->media->image_driver, $img);
                }, $product->media->image),
            ];

            $formatedVariantPrice = $product->variants_price->map(function ($variant){
                return [
                    'id' => $variant->id,
                    'variants_name' => $variant->variants_name,
                    'variants' => $variant->variants,
                    'qty' => $variant->qty,
                    'price' => currencyPosition($variant->price),
                    'compare_price' => currencyPosition($variant->compare_price),
                    'cost_per_item' => currencyPosition($variant->cost_per_item),
                    'profit' => currencyPosition($variant->profit),
                    'margin' => $variant->margin.'%',
                ];
            });

            $formatedProduct = [
                'id' => $product->id,
                'category_name' => $categoryName,
                'subcategory_name' => $subcategoryName,
                'status' => $status,
                'title' => $product->title,
                'slug' => $product->slug,
                'vendor_id' => $product->vendor_id,
                'description' => $product->description,
                'meta_description' => $product->meta_description,
                'price' => currencyPosition($product->price),
                'compare_price' => currencyPosition($product->compare_price),
                'cost_per_item' => currencyPosition($product->cost_per_item),
                'media' => $formatedMedia,
                'variants_price' => $formatedVariantPrice,
            ];

            $data['product'] = $formatedProduct;
            $data['images'] = $images;
            $data['newImage'] = $newImage;
            return response()->json($this->withSuccess($data));
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $rules = ([
                'title' => 'required',
                'description' => 'required|max:2000',
                'images' => 'required',
                'price' => 'required',
                'category_id' => 'required',
            ]);
            $validator = Validator::make($request->all(), $rules);

            if($validator->fails()){
                return response()->json($this->withError(collect($validator->errors())->collapse()));
            }

            $product = Product::with(['media', 'price'])->find($id);
            if (!$product){
                return response()->json($this->withError('Product not found.'));
            }

            $product->update([
                'title' => $request->title,
                'slug' => Str::slug($request->title),
                'description' => $request->description,
                'price' => $request->price,
                'compare_price' => $request->compare_price,
                'cost_per_item' => $request->cost_per_item,
                'shipping_charge' => $request->shipping_charge,
                'tax' => $request->tax,
                'vat' => $request->vat,
                'status' => $request->status,
                'feature_product' => $request->feature_product,
                'category_id' => $request->category_id,
                'subcategory_id' => $request->subcategory_id,
            ]);

            ProductPrice::where('product_id', $product->id)->delete();
            if (json_decode($request->variantsComObj) !== null) {
                foreach (json_decode($request->variantsComObj) as $item) {
                    ProductPrice::create([
                        'product_id' => $product->id,
                        'variants_name' => $item->variant_name,
                        'variants' => $item->variants,
                        'qty' => $item->qty ?? 0,
                        'price' => $item->price ?? 0,
                        'compare_price' => $item->compare_price ?? 0,
                        'cost_per_item' => $item->cost_per_item ?? 0,
                        'profit' => $item->profit ?? 0,
                        'margin' => $item->margin ?? 0,
                    ]);
                }
            } else {
                ProductPrice::create([
                    'product_id' => $product->id,
                    'variants' => null,
                    'variants_name' => null,
                    'qty' => 0,
                    'price' => $request->price ?? 0,
                    'compare_price' => $request->compare_price ?? 0,
                    'cost_per_item' => $request->cost_per_item ?? 0,
                    'profit' => $request->profit ?? 0,
                    'margin' => $request->margin ?? 0,
                ]);
            }

            $path = array();
            if ($request->images){
                foreach($product->media->image as $item){
                    if(in_array($item, $request->images)){
                        $path[] = $item;
                    }else{
                        $this->fileDelete($product->media->image_driver, $item);
                    }
                }
            }else{
                foreach($product->media->image as $item){
                    $this->fileDelete($product->media->image_driver, $item);
                }
            }

            if ($request->hasFile('images')) {
                foreach ($request->images as $img){
                    $images = $this->fileUpload($img, config('filelocation.product.path'), null, null, 'webp', 99);
                    $path[] = $images['path'];
                    $driver = $images['driver'];
                }
            }
            $product->media->image = $path;
            $product->media->image_driver =  $driver ?? $product->media->image_driver;

            $product->media()->update([
                'image' => $path ?? $product->media->image,
                'image_driver' => $driver ?? $product->media->image_driver,
            ]);
            DB::commit();
            return response()->json($this->withSuccess('Product updated successfully.'));

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json($this->withError($e->getMessage()));
        }
    }



    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $product = Product::with(['media', 'price'])->where('id', $id)->find($id);
            if (!$product){
                return response()->json($this->withError('Product not found.'));
            }

            foreach ($product->media->image as $item){
                $this->fileDelete($product->media->image_driver, $item);
            }
            $product->media()->delete();
            ProductPrice::where('product_id', $product->id)->delete();
            $product->delete();
            DB::commit();
            return response()->json($this->withSuccess('Product deleted successfully.'));
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json($this->withError($e->getMessage()));
        }
    }



}
