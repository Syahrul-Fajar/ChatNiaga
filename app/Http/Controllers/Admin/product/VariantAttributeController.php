<?php

namespace App\Http\Controllers\Admin\product;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\Varient;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class VariantAttributeController extends Controller
{
    public function index()
    {
        return view('admin.product_attributes.index');
    }

    public function attributesSearch(Request $request)
    {
        $search = @$request->search['value'];
        $varients = Attribute::query()
            ->when(!empty($search), function ($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%");
            })
            ->orderBy('id', 'DESC');

        return DataTables::of($varients)
            ->addColumn('no', function ($item) {
                static $counter = 0;
                $counter++;
                return $counter;
            })
            ->addColumn('name', function ($item) {
                return $item->name;
            })
            ->addColumn('created-date', function ($item) {
                return dateTime($item->created_at, 'd M Y h:i A');
            })
            ->addColumn('action', function ($item) {
                $editUrl = route('admin.product_attributes.edit', $item->id);
                $deleteUrl = route('admin.product_attributes.destroy', $item->id);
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
            ->rawColumns(['no', 'name', 'created-date', 'action'])
            ->make(true);
    }

    public function create()
    {
        return view('admin.product_attributes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:attributes',
        ]);
        try {
            $response = Attribute::create([
                'name' => $request->name,
            ]);
            throw_if(!$response, 'Something went wrong while storing Varient attribute data. Please try again later.');
            return redirect()->route('admin.product_attributes')->with('success', 'Product Varient Attribute Save Successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $data['varient'] = Attribute::where('id', $id)->firstOr(function () {
                throw new \Exception('No Varient attribute data found.');
            });

            return view('admin.product_attributes.edit', $data);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
        ]);
        try {
            $varient = Attribute::where('id', $id)->firstOr(function () {
                throw new \Exception('No Varient attribute data found.');
            });

            $response = $varient->update([
                'name' => $request->name,
            ]);
            throw_if(!$response, 'Something went wrong while storing Varient attribute data. Please try again later.');
            return redirect()->route('admin.product_attributes')->with('success', 'Product Varient Attribute Update Successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    public function destroy(string $id)
    {
        try {
            $varient = Attribute::where('id', $id)->firstOr(function () {
                throw new \Exception('No Varient attribute data found.');
            });
            $varient->delete();
            return redirect()->back()->with('success', 'Product Varient Attribute Deleted Successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
