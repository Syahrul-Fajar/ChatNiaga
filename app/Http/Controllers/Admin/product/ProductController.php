<?php

namespace App\Http\Controllers\Admin\product;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\BasicControl;
use App\Models\Category;
use App\Models\HomeStyleWiseProduct;
use App\Models\Product;
use App\Models\ProductMedia;
use App\Models\ProductPrice;
use App\Models\ProductPurchaseInfo;
use App\Models\Subcategory;
use App\Models\User;
use App\Rules\AlphaDashWithoutSlashes;
use App\Traits\Upload;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{
    use Upload;

    public function index()
    {
        $totalProducts = Product::where('status', 1)->count();
        return view('admin.products.index', compact('totalProducts'));
    }

    public function productSearch(Request $request)
    {
        $search = @$request->search['value'];
        $filterProductName = $request->filterProductName;
        $filterStatus = $request->filterStatus;
        $filterDate = explode('-', $request->filterDate);
        $startDate = $filterDate[0];
        $endDate = isset($filterDate[1]) ? trim($filterDate[1]) : null;

        $products = Product::query()->with(['category','subcategory.details', 'media', 'variants_price'])
            ->orderBy('id', 'DESC')
            ->when(!empty($search), function ($query) use ($search) {
                return $query->where('title', 'LIKE', "%{$search}%");
            })
            ->when(!empty($filterProductName), function ($query) use ($filterProductName) {
                return $query->where('title', 'LIKE', "%{$filterProductName}%");
            })
            ->when($filterStatus !== null && $filterStatus !== "all", function ($query) use ($filterStatus) {
                return $query->where('status', $filterStatus);
            })
            ->when($startDate && !$endDate, function ($query) use ($startDate) {
                $startDate = \Carbon\Carbon::createFromFormat('d/m/Y', $startDate);
                return $query->whereDate('created_at', $startDate);
            })
            ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                $startDate = \Carbon\Carbon::createFromFormat('d/m/Y', $startDate);
                $endDate = \Carbon\Carbon::createFromFormat('d/m/Y', $endDate);
                return $query->whereBetween('created_at', [$startDate, $endDate]);
            });

        return DataTables::of($products)
            ->addColumn('checkbox', function ($item) {
                return ' <input type="checkbox" id="chk-' . $item->id . '"
                                       class="form-check-input row-tic tic-check" name="check" value="' . $item->id . '"
                                       data-id="' . $item->id . '">';
            })
            ->addColumn('product', function ($item) {
                $img = optional($item->media)->image ? getFile($item->media->image_driver, $item->media->image[0]) : asset('default-image-path');
                return '<a class="d-flex align-items-center" href="javascript:void(0)">
                        <div class="flex-shrink-0">
                          <img class="avatar avatar-lg" src="'.$img.'" alt="Image">
                        </div>
                        <div class="flex-grow-1 ms-3">
                          <h5 class="text-inherit mb-0">'.Str::words($item->title, 6).'</h5>
                        </div>
                  </a>';
            })
            ->addColumn('category', function ($item) {
                return $item->category->name ?? 'no-category';
            })
            ->addColumn('subcategory', function ($item) {
                return $item->subcategory->details->name ?? 'no-subcategory';
            })
            ->addColumn('price', function ($item) {
                return currencyPosition($item->price);
            })
            ->addColumn('variants', function ($item) {
                return count($item->variants_price);
            })
            ->addColumn('status', function ($item) {
                if ($item->status == 0) {
                    return '<span class="badge bg-soft-warning text-warning"><span class="legend-indicator bg-warning"></span> ' . 'Unpublished' . '</span>';
                } else {
                    return '<span class="badge bg-soft-success text-success"><span class="legend-indicator bg-success"></span> ' . 'Published' . '</span>';
                }
            })
            ->addColumn('action', function ($item) {
                $editUrl = route('admin.product.edit', $item->id);
                $variants_prices = htmlspecialchars(json_encode($item->variants_price), ENT_QUOTES, 'UTF-8');
                $seoUrl = route('admin.product.seo', $item->id);
                $deleteUrl = route('admin.product.destroy', $item->id);
                return '<div class="btn-group" role="group">
                        <a class="btn btn-white btn-sm" id="updatedVariantsComObjValues" href="'.$editUrl.'" data-product-variants-price="'.$variants_prices.'"
                                       data-product-id="'.$item->id.'">
                            <i class="bi-pencil-fill me-1"></i>' . trans("Edit") . '
                        </a>
                        <div class="btn-group">
                            <button type="button" class="btn btn-white btn-icon btn-sm dropdown-toggle dropdown-toggle-empty" id="productsEditDropdown1" data-bs-toggle="dropdown" aria-expanded="false"></button>

                            <div class="dropdown-menu dropdown-menu-end mt-1" aria-labelledby="productsEditDropdown1">
                                <a class="dropdown-item"
                                   href="'.$seoUrl.'">
                                    <i class="fa-light fa-magnifying-glass dropdown-item-icon"></i>' . trans("SEO") . '
                                </a>
                                <a class="dropdown-item deleteBtn text-danger"
                                   href="javascript:void(0)"
                                   data-route="' . $deleteUrl . '"
                                   data-item-name="' . $item->title . '"
                                   data-bs-toggle="modal" data-bs-target="#deleteModal">
                                    <i class="bi-trash dropdown-item-icon text-danger"></i> ' . trans("Delete") . '
                                </a>
                            </div>
                        </div>
                    </div>';
            })
            ->rawColumns(['checkbox', 'product', 'category', 'subcategory', 'price', 'variants', 'status', 'action'])
            ->make(true);
    }


    public function productCreate()
    {
        $data['categories'] = Category::select('id', 'name','status')->get();
        $data['attributes'] = Attribute::all();
        $data['vendors'] = User::where('customer_type' , 1)->get();
        return view('admin.products.create', $data);
    }

    public function productStore(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'title' => 'required',
                'description' => 'required|max:3000',
                'images' => 'required',
                'price' => 'required',
                'category_id' => 'required',
                'vendor_id' => 'required',
            ]);

            $slug = $this->generateUniqueSlug($request->title);

            $product = Product::create([
                'title' => $request->title,
                'slug' => $slug,
                'description' => $request->description,
                'price' => $request->price,
                'compare_price' => $request->compare_price,
                'cost_per_item' => $request->cost_per_item,
                'shipping_charge' => $request->shipping_charge ?? 0,
                'tax' => $request->tax ?? 0,
                'vat' => $request->vat ?? 0,
                'status' => $request->status,
                'vendor_id' => $request->vendor_id,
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
            throw_if(!$product, 'Something went wrong while storing Product data. Please try again later.');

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
            return redirect()->route('admin.product.edit', $product->id)->with('success', 'Product saved successfully.');
        }catch (\Exception $e){
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function productEdit($id)
    {
        try {
            $data['categories'] = Category::all();
            $data['attributes'] = Attribute::all();
            $product = Product::with(['media', 'variants_price'])->findOrFail($id);

            $images = [];
            $newImage = [];
            foreach ($product->media->image as $item){
                $newImage[] = $item;
                $images[] = getFile($product->media->image_driver, $item);
            }
            return view('admin.products.edit', $data, compact('images','newImage', 'product'));
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function getSubcategory(Request $request)
    {
        $subcategories = Subcategory::with(['details'])->where('category_id', $request->category_id)->get();
        return response()->json([
            'status' => true,
            'data' => $subcategories
        ]);
    }

    public function productUpdate(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'title' => 'required',
                'description' => 'required|max:2000',
                'price' => 'required',
                'category_id' => 'required',
            ]);

            $product = Product::with(['media', 'variants_price'])->where('id', $id)->firstOr(function () {
                throw new \Exception('No Product data found.');
            });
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
                'vendor_id' => $request->vendor_id,
                'status' => $request->status,
                'category_id' => $request->category_id,
                'subcategory_id' => $request->subcategory_id,
            ]);

            ProductPrice::where('product_id', $product->id)->delete();
            if (json_decode($request->updatedVariantsComObj) !== null) {
                foreach (json_decode($request->updatedVariantsComObj) as $item) {
                    ProductPrice::create([
                        'product_id' => $product->id,
                        'variants_name' => $item->variants_name,
                        'variants' => $item->variants,
                        'price' => $item->price ?? 0,
                        'compare_price' => $item->compare_price ?? 0,
                        'cost_per_item' => $item->cost_per_item ?? 0,
                        'profit' => $item->profit ?? 0,
                        'margin' => $item->margin ?? 0,
                        'qty' => $item->qty ?? 0,
                    ]);
                }
            } else {
                ProductPrice::create([
                    'product_id' => $product->id,
                    'variants' => null,
                    'variants_name' => null,
                    'price' => $request->price ?? 0,
                    'compare_price' => $request->compare_price ?? 0,
                    'cost_per_item' => $request->cost_per_item ?? 0,
                    'profit' => $request->profit ?? 0,
                    'margin' => $request->margin ?? 0,
                    'qty' => 0,
                ]);
            }

            $path = array();
            if ($request->image){
                foreach($product->media->image as $item){
                    if(in_array($item, $request->image)){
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

            throw_if(!$product, 'Something went wrong while updating Product data. Please try again later.');
            DB::commit();
            return back()->with('success', 'Product updated successfully.');
        }catch (\Exception $e){
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function productSeo($id)
    {
        try {
            $product = Product::where('id', $id)->firstOr(function () {
                throw new \Exception('No Product data found.');
            });
            return view('admin.products.seo', compact('product'));
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function productSeoUpdate(Request $request, $id)
    {
        $request->validate([
            'page_title' => 'required|string|min:3|max:100',
            'meta_title' => 'required|string|min:3|max:100',
            'meta_keywords' => 'required|array',
            'meta_keywords.*' => 'required|string|min:1|max:300',
            'meta_description' => 'required|string|min:1|max:300',
            'meta_image' => 'sometimes|required|mimes:jpeg,png,jpeg|max:2048'
        ]);

        try {
            $product = Product::where('id', $id)->firstOr(function () {
                throw new \Exception('No Product data found.');
            });
            if ($request->hasFile('meta_image')) {
                try {
                    $image = $this->fileUpload($request->meta_image, config('filelocation.pageSeo.path'), null, null, 'webp', 99, $product->meta_image_Driver, $product->meta_image);
                    if ($image) {
                        $pageSEOImage = $image['path'];
                        $pageSEODriver = $image['driver'] ?? 'local';
                    }
                } catch (\Exception $exp) {
                    return back()->with('error', 'Meta image could not be uploaded.');
                }
            }

            $product->page_title = $request->page_title;
            $product->meta_title = $request->meta_title;
            $product->meta_keywords = $request->meta_keywords;
            $product->meta_description = $request->meta_description;
            $product->meta_image = $pageSEOImage ?? $product->meta_image;
            $product->meta_image_Driver = $pageSEODriver ?? $product->meta_image_driver;
            $product->save();
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Seo has been updated.');
    }

    public function productDestroy($id)
    {
        DB::beginTransaction();
        try {
            $product = Product::with(['media', 'variants_price'])->where('id', $id)->firstOr(function () {
                throw new \Exception('No Product data found.');
            });

            foreach ($product->media->image as $item){
                $this->fileDelete($product->media->image_driver, $item);
            }
            $product->media()->delete();
            ProductPrice::where('product_id', $product->id)->delete();
            $product->delete();

            DB::commit();
            return redirect()->back()->with('success', 'Product deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function productDestroyMultiple(Request $request)
    {
        if ($request->strIds == null) {
            session()->flash('error', 'You do not select any Product.');
            return response()->json(['error' => 1]);
        } else {
            DB::transaction(function () use ($request) {
                Product::with(['media', 'variants_price'])->whereIn('id', $request->strIds)->get()->map(function ($product){
                    foreach ($product->media->image as $item){
                        $this->fileDelete($product->media->image_driver, $item);
                    }
                    $product->media()->delete();
                    ProductPrice::where('product_id', $product->id)->delete();
                    $product->delete();
                });
            });
            session()->flash('success', 'Product has been deleted successfully');
            return response()->json(['success' => 1]);
        }
    }

    public function productPublishMultiple(Request $request)
    {
        if ($request->strIds == null) {
            session()->flash('error', 'You do not select any Product.');
            return response()->json(['error' => 1]);
        } else {
            Product::whereIn('id', $request->strIds)->get()->map(function ($product){
                $product->status = 1;
                $product->save();
            });
            session()->flash('success', 'Product has been Published successfully');
            return response()->json(['success' => 1]);
        }
    }
    public function productUnpublishMultiple(Request $request)
    {
        if ($request->strIds == null) {
            session()->flash('error', 'You do not select any Product.');
            return response()->json(['error' => 1]);
        } else {
            Product::whereIn('id', $request->strIds)->get()->map(function ($product){
                $product->status = 0;
                $product->save();
            });
            session()->flash('success', 'Product has been Unpublished successfully');
            return response()->json(['success' => 1]);
        }
    }

    public function setToHome(Request $request)
    {
        if ($request->strIds == null) {
            session()->flash('error', 'You do not select any Product.');
            return response()->json(['error' => 1]);
        } else {
            $attributes = [
                'homeStyle' => [
                    'home-1' => 'home_style_one',
                    'home-2' => 'home_style_two',
                    'home-3' => 'home_style_three'
                ],
                'inFeatured' => 'in_featured',
                'inNewArrival' => 'in_new_arrival',
                'inBestSelling' => 'in_best_selling',
                'inSpecial' => 'in_special',
                'inTrending' => 'in_trending',
                'inWeekDeal' => 'in_week_deal',
            ];

            foreach ($request->strIds as $id) {
                $product = Product::find($id);
                if (isset($attributes['homeStyle'][$request->homeStyle])) {
                    $product->{$attributes['homeStyle'][$request->homeStyle]} = true;
                }
                foreach (['inFeatured', 'inNewArrival', 'inBestSelling', 'inSpecial', 'inTrending', 'inWeekDeal'] as $attribute) {
                    if ($request->$attribute == 1) {
                        $product->{$attributes[$attribute]} = true;
                    }else{
                        $product->{$attributes[$attribute]} = false;
                    }
                }
                $product->save();
            }

            session()->flash('success', 'Product has been Set successfully');
            return response()->json(['success' => 1]);
        }
    }


    public function productSlugUpdate(Request $request)
    {
        $rules = [
            "productId" => "required|exists:products,id",
            "newSlug" => ["required", "min:1", "max:500",
                new AlphaDashWithoutSlashes(),
                Rule::unique('products', 'slug')->ignore($request->productId)
            ],
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        }

        $productId = $request->productId;
        $newSlug = $request->newSlug;
        $product = Product::find($productId);

        if (!$product) {
            return back()->with("error", "Product not found");
        }

        $product->update([
            'slug' => $newSlug
        ]);

        return response([
            'success' => true,
            'slug' => $product->slug
        ]);
    }



    //style change

    public function productListPageStyle()
    {
        return view('admin.products.listPageStyle.index');
    }

    public function selectProductListPageStyle($val)
    {
        if (!in_array($val, ['style_1', 'style_2','style_3'])) {
            return response()->json('failed');
        }
        $basicControl = BasicControl::firstOrFail();
        $basicControl->product_list_page_style = $val;
        $basicControl->update();

        Artisan::call('cache:clear');
        return response()->json('success');

    }


    public function productDetailsPageStyle()
    {
        return view('admin.products.detailsPageStyle.index');
    }

    public function selectProductDetailsPageStyle($val)
    {
        if (!in_array($val, ['style_1', 'style_2'])) {
            return response()->json('failed');
        }
        $basicControl = BasicControl::firstOrFail();
        $basicControl->product_details_page_style = $val;
        $basicControl->update();

        Artisan::call('cache:clear');
        return response()->json('success');

    }


    private function generateUniqueSlug($title)
    {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $count = 1;

        while (Product::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }
        return $slug;
    }




}
