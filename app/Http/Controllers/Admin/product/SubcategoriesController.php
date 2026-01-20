<?php

namespace App\Http\Controllers\Admin\product;

use App\Http\Controllers\Controller;
use App\Models\Category;

use App\Models\Language;
use App\Models\Subcategory;
use App\Models\SubcategoryDetail;
use App\Traits\Upload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use App\Rules\CheckSubCategory;

class SubcategoriesController extends Controller
{
    use  Upload;

    public function index()
    {
        return view('admin.product_subcategories.index');
    }

    public function subCategoriesSearch(Request $request)
    {
        $search = @$request->search['value'];
        $subcategories = Subcategory::query()->with(['details', 'category'])
            ->when(!empty($search),function ($query) use ($search){
                $query->whereHas('details',function ($q) use ($search){
                    $q->where('name','LIKE',"%{$search}%");
                })
                ->orWhereHas('category',function ($q) use ($search){
                    $q->where('name','LIKE',"%{$search}%");
                });
            })
            ->orderBy('id', 'DESC');

        return DataTables::of($subcategories)
            ->addColumn('no', function ($item) {
                static $counter = 0;
                $counter++;
                return $counter;
            })
            ->addColumn('category-name', function ($item) {
                return optional($item->category)->name;
            })
            ->addColumn('sub-category-name', function ($item) {
                return optional($item->details)->name;
            })
            ->addColumn('status', function ($item) {
                if ($item->status == 0) {
                    return '<span class="badge bg-soft-danger text-danger"><span class="legend-indicator bg-danger"></span> ' . 'Inactive' . '</span>';
                } else {
                    return '<span class="badge bg-soft-success text-success"><span class="legend-indicator bg-success"></span> ' . 'Active' . '</span>';
                }
            })
            ->addColumn('created-date', function ($item) {
                return dateTime($item->created_at, 'd M Y h:i A');
            })
            ->addColumn('action', function ($item) {
                $editUrl = route('admin.product_subcategories.edit',$item->id);
                $deleteUrl = route('admin.product_subcategories.destroy', $item->id);
                return '<div class="btn-group" role="group">
                            <a class="btn btn-white btn-sm" href="'. $editUrl .'">
                                <i class="bi-pencil-fill me-1"></i>' . trans("Edit") . '
                            </a>
                            <div class="btn-group">
                                <button type="button" class="btn btn-white btn-icon btn-sm dropdown-toggle dropdown-toggle-empty" id="productsEditDropdown1" data-bs-toggle="dropdown" aria-expanded="false"></button>

                                <div class="dropdown-menu dropdown-menu-end mt-1" aria-labelledby="productsEditDropdown1">
                                    <a class="dropdown-item deleteBtn text-danger"
                                       href="javascript:void(0)"
                                       data-route="' . $deleteUrl . '"
                                       data-bs-toggle="modal" data-bs-target="#deleteModal">
                                        <i class="bi-trash dropdown-item-icon text-danger"></i> ' . trans("Delete") . '
                                    </a>
                                </div>
                            </div>
                        </div>';
            })
            ->rawColumns(['no', 'category-name','sub-category-name', 'status', 'created-date', 'action'])
            ->make(true);
    }


    public function create()
    {
        $data['categories'] = Category::all();
        return view('admin.product_subcategories.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required',new CheckSubCategory($request->name, $request->category_id)],
            'category_id' => 'required',
        ]);

        DB::beginTransaction();
        try {
            $subcategory = Subcategory::create([
                'category_id' => $request->category_id,
                'status' => $request->status,
            ]);
            throw_if(!$subcategory, 'Something went wrong while storing sub-category data. Please try again later.');

            if ($request->hasFile('subcategory_image')) {
                try {
                    $image = $this->fileUpload($request->subcategory_image, config('filelocation.product_subcategory.path'), null, null, 'webp', 99);
                    if ($image) {
                        $subcategoryImage = $image['path'];
                        $driver = $image['driver'];
                    }
                } catch (\Exception $exp) {
                    return back()->with('error', 'Image could not be uploaded.');
                }
            }

            SubcategoryDetail::create([
                'subcategory_id' => $subcategory->id,
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'subcategory_image' => $subcategoryImage ?? null,
                'subcategory_image_driver' => $driver ?? null,
            ]);
            DB::commit();
            return redirect()->route('admin.product_subcategories')->with('success', 'sub-category save successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $data['categories'] = Category::all();
            $data['subcategory'] = Subcategory::with("details")->where('id', $id)->firstOr(function () {
                throw new \Exception('No sub-category data found.');
            });
            return view('admin.product_subcategories.edit', $data);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
        ]);

        try {
            $subcategory = Subcategory::with("details")->where('id', $id)->firstOr(function () {
                throw new \Exception('No sub-category data found.');
            });

            $response = $subcategory->update([
                'category_id' => $request->category_id,
                'status' => $request->status,
            ]);
            throw_if(!$response, 'Something went wrong while storing sub-category data. Please try again later.');

            if ($request->hasFile('subcategory_image')) {
                $image = $this->fileUpload($request->subcategory_image, config('filelocation.product_subcategory.path'), null, null, 'webp', 99, optional($subcategory->details)->subcategory_image, optional($subcategory->details)->subcategory_image_driver);
                throw_if(empty($image), 'Image could not be uploaded');
            }

            $subcategory->details()->update([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'subcategory_image' => $image['path'] ?? optional($subcategory->details)->subcategory_image,
                'subcategory_image_driver' => $image['driver'] ?? optional($subcategory->details)->subcategory_image_driver,
            ]);

            return redirect()->route('admin.product_subcategories')->with('success', 'sub-category update successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy(string $id)
    {
        try {
            $subcategory = Subcategory::with(['subcategories.details', 'subcategories.products.media', 'subcategories.products.variants_price'])
                ->findOrFail($id);
            $subcategory->details()->delete();
            foreach ($subcategory->products as $product) {
                $product->media()->delete();
                $product->variants_price()->delete();
                $product->delete();
            }
            $subcategory->delete();

            return redirect()->back()->with('success', 'sub-category deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }





}
