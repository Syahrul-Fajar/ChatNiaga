<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ProductPurchaseDetails;
use App\Models\ProductPurchaseInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class CustomerController extends Controller
{
    public function __construct()
    {
        $this->theme = template();
    }

    public function customers()
    {
        return view($this->theme . 'user.customer.index');
    }

    public function customersSearch(Request $request)
    {
        $search = $request->search['value'];
        $user = Auth::user();

        $customers = ProductPurchaseDetails::query()
            ->with(['productPurchaseInfo' => function ($query) {
                $query->select('id', 'user_id');
            }, 'productPurchaseInfo.customer'])
            ->where('vendor_id', $user->id)
            ->whereHas('productPurchaseInfo', function ($query) {
                $query->whereNotNull('user_id');
            })
            ->when(!empty($search), function ($query) use ($search) {
                return $query->whereHas('productPurchaseInfo.customer', function ($q) use ($search) {
                    $q->where('firstname', 'LIKE', "%{$search}%")
                        ->orWhere('lastname', 'LIKE', "%{$search}%")
                        ->orWhere('username', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%")
                        ->orWhere('phone', 'LIKE', "%{$search}%");
                });
            })
            ->select('id', 'product_purchase_infos_id', 'vendor_id')
            ->get()
            ->pluck('productPurchaseInfo.customer')
            ->unique('id');

        return DataTables::of($customers)
            ->addColumn('no', function () {
                static $counter = 0;
                $counter++;
                return $counter;
            })
            ->addColumn('customer', function ($item) {
                $img = getFile($item->image_driver, $item->image);
                return '<a class="d-flex align-items-center me-2" href="javascript:void(0)">
                                <div class="flex-shrink-0">
                                  ' . $item->profilePicture() . '
                                </div>
                                <div class="flex-grow-1 ms-3">
                                  <h5 class="text-hover-primary mb-0">' . $item->firstname . ' ' . $item->lastname . '</h5>
                                  <span class="fs-6 text-body">@' . $item->username . '</span>
                                </div>
                              </a>';
            })
            ->addColumn('customer-email', function ($item) {
                return $item->email;
            })
            ->addColumn('customer-phone', function ($item) {
                return $item->phone;
            })
            ->addColumn('customer-address', function ($item) {
                return $item->address_one . ' ' . $item->address_two;
            })
            ->rawColumns(['no','customer','customer-email','customer-phone','customer-address'])
            ->make(true);
    }

}
