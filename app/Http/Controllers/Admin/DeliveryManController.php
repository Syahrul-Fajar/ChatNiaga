<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryMen;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class DeliveryManController extends Controller
{
    public function index()
    {
        return view('admin.delivery_men.index');
    }

    public function delivaryManSearch(Request $request)
    {
        $search = @$request->search['value'];
        $deliveryMen = DeliveryMen::query()
            ->when(!empty($search), function ($query) use ($search) {
                $query->where('id', 'LIKE', "%{$search}%")
                        ->orWhere('name', 'LIKE', "%{$search}%")
                        ->orWhere('username', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%")
                        ->orWhere('phone', 'LIKE', "%{$search}%");
            })
            ->orderBy('id', 'DESC');

        return DataTables::of($deliveryMen)
            ->addColumn('no', function ($item) {
                static $counter = 0;
                $counter++;
                return $counter;
            })
            ->addColumn('name', function ($item) {
                return '<div class="d-flex">
                          ' . $item->profilePicture() . '
                            <div class="flex-grow-1 ms-3">
                              <h5 class="text-hover-primary mb-0">' . $item->name . '</h5>
                              <span class="fs-6 text-body">@' . $item->username . '</span>
                            </div>
                        </div>';
            })
            ->addColumn('email', function ($item) {
                return $item->email;
            })
            ->addColumn('phone', function ($item) {
                return $item->phone;
            })
            ->addColumn('balance', function ($item) {
                return currencyPosition($item->product_amount_collection);
            })
            ->addColumn('status', function ($item) {
                if ($item->status == 0) {
                    return '<span class="badge bg-soft-warning text-warning"><span class="legend-indicator bg-warning"></span> ' . 'Inactive' . '</span>';
                } else {
                    return '<span class="badge bg-soft-success text-success"><span class="legend-indicator bg-success"></span> ' . 'Active' . '</span>';
                }
            })
            ->addColumn('action', function ($item) {
                $editUrl = route('admin.delivery.men.edit', $item->id);
                $getCollectionUrl = route('admin.delivery.men.getCollection', $item->id);
                $loginAsUrl = route('admin.login.as.delivery.man', $item->id);
                $deleteUrl = route('admin.delivery.men.destroy', $item->id);
                return "<div class='btn-group' role='group'>
                            <a class='btn btn-white btn-sm' href='". $editUrl ."'>
                                <i class='bi-pencil-fill me-1'></i>" . trans("Edit") . "
                            </a>
                            <div class='btn-group'>
                                <button type='button' class='btn btn-white btn-icon btn-sm dropdown-toggle dropdown-toggle-empty' id='productsEditDropdown1' data-bs-toggle='dropdown' aria-expanded='false'></button>

                                <div class='dropdown-menu dropdown-menu-end mt-1' aria-labelledby='productsEditDropdown1'>
                                    <a class='dropdown-item getCollection'
                                       href='javascript:void(0)'
                                       data-route='" . $getCollectionUrl . "'
                                       data-id='" . $item->id . "'
                                       data-product_amount_collection='" . $item->product_amount_collection . "'
                                       data-bs-toggle='modal' data-bs-target='#getCollectionModal'>
                                        <i class='bi bi-cash-coin dropdown-item-icon'></i> " . trans("Get Collection") . "
                                    </a>
                                    <a class='dropdown-item loginAccount'
                                       href='javascript:void(0)'
                                       data-route='" . $loginAsUrl . "'
                                       data-bs-toggle='modal' data-bs-target='#loginAsUserModal'>
                                        <i class='bi bi-box-arrow-in-right dropdown-item-icon'></i> " . trans("Login As Delivery Man") . "
                                    </a>
                                    <a class='dropdown-item deleteBtn text-danger'
                                       href='javascript:void(0)'
                                       data-route='" . $deleteUrl . "'
                                       data-bs-toggle='modal' data-bs-target='#deleteModal'>
                                        <i class='bi-trash dropdown-item-icon text-danger'></i> " . trans('Delete') . "
                                    </a>
                                </div>
                            </div>
                        </div>";
            })
            ->rawColumns(['no', 'name', 'email', 'phone', 'status', 'action'])
            ->make(true);
    }


    public function create()
    {
        return view('admin.delivery_men.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:delivery_mens,username,NULL,id,deleted_at,NULL',
            'email' => 'required|email|unique:delivery_mens,email,NULL,id,deleted_at,NULL',
            'phone' => 'required|min:11|numeric',
            'password' => 'required|min:5',
        ]);

        try {
            $deliveryMen = new DeliveryMen();
            $deliveryMen->name = html_entity_decode($request->name);
            $deliveryMen->username = $request->username;
            $deliveryMen->email = $request->email;
            $deliveryMen->phone = $request->phone;
            $deliveryMen->password = bcrypt($request->password);
            $deliveryMen->status = $request->status;
            $deliveryMen->save();

            throw_if(!$deliveryMen, 'Something went wrong while storing delivery man data. Please try again later.');
            return redirect()->route('admin.delivery.men')->with('success', 'Delivery Man added successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    public function edit($id)
    {
        try {
            $data['deliveryMen'] = DeliveryMen::where('id', $id)->firstOr(function () {
                throw new \Exception('No delivery man data found.');
            });
            return view('admin.delivery_men.edit', $data);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:delivery_mens,username,' .$id,
            'email' => 'required|email|unique:delivery_mens,email,' .$id,
            'phone' => 'required|min:11|numeric',
        ]);
        try {
            $deliveryMen = DeliveryMen::where('id', $id)->firstOr(function () {
                throw new \Exception('No delevery man data found.');
            });

            $deliveryMen->name = html_entity_decode($request->name);
            $deliveryMen->username = $request->username;
            $deliveryMen->email = $request->email;
            $deliveryMen->phone = $request->phone;
            if ($request->filled('password')) {
                $deliveryMen->password = bcrypt($request->password);
            }
            $deliveryMen->status = $request->status;
            $deliveryMen->update();

            throw_if(!$deliveryMen, 'Something went wrong while storing delivery man data. Please try again later.');
            return redirect()->route('admin.delivery.men')->with('success', 'delivery man updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $deliveryMen = DeliveryMen::where('id', $id)->firstOr(function () {
                throw new \Exception('No blog delevery man data found.');
            });
            $deliveryMen->delete();
            return redirect()->back()->with('success', 'Delivery Men deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function getCollection(Request $request)
    {
        $request->validate([
            'receivedAmount' => 'required|numeric',
        ]);

        DB::beginTransaction();
        try {
            if ($request->totalCollectionAmount >= $request->receivedAmount){
                $deliveryMan = DeliveryMen::where('id', $request->id)->firstOr(function () {
                    throw new \Exception('No delivery man data found.');
                });
                $deliveryMan->product_amount_collection -= $request->receivedAmount;
                $deliveryMan->update();
                $this->makeTransaction($deliveryMan, $request->receivedAmount, '+', 'Payment Collected from Deliveryman by admin (COD)');
                throw_if(!$deliveryMan, 'Something went wrong while storing data. Please try again later.');
                DB::commit();
                return redirect()->route('admin.delivery.men')->with('success', 'Collection get successfully.');
            }else{
                return redirect()->route('admin.delivery.men')->with('warning', 'Receiving Amount is greater than Total Amount.');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public  function makeTransaction($deliveryman, $amount, $trx_type = null, $remarks = null)
    {
        $transaction = new Transaction();
        $transaction->delivery_man_id = $deliveryman->id;
        $transaction->trx_id = strRandom();
        $transaction->amount = $amount;
        $transaction->trx_type = $trx_type;
        $transaction->remarks = $remarks;
        $deliveryman->transactional()->save($transaction);
        $transaction->save();
        return $transaction;
    }

    public function loginAsDeliveryMan($id)
    {
        Auth::guard('deliveryman')->loginUsingId($id);
        return redirect()->route('deliveryman.dashboard');
    }


}
