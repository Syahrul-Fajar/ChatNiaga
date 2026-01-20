<?php

namespace App\Http\Controllers\DeliveryMan;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\BasicControl;
use App\Models\DeliveryMen;
use App\Models\Language;
use App\Models\Order;
use App\Models\PeekUpOrder;
use App\Models\ProductPurchaseInfo;
use App\Models\Transaction;
use App\Traits\Notify;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class OrderController extends Controller
{
    use Notify;

    public function __construct()
    {
        $this->theme = template();
    }

    public function availableOrder()
    {
        return view($this->theme . 'delivery-man.order.available-order');
    }

    public function availableOrderSearch(Request $request)
    {
        $filterOrderNumber = $request->orderNumber;
        $filterStatus = $request->filterStatus;
        $search = $request->search['value'];

        $availableOrders = Order::query()->with(['productPurchaseInfo', 'productPurchaseInfo.shippingInformation'])
            ->where("status", 1)
            ->when(!empty($search), function ($query) use ($search) {
                return $query->whereHas('productPurchaseInfo', function ($qq) use ($search) {
                    $qq->where('order_number', 'LIKE', "%{$search}%")
                        ->orWhereHas('shippingInformation', function ($qq2) use ($search) {
                            $qq2->where('address', 'LIKE', "%{$search}%")
                                ->orWhere('phone', 'LIKE', "%{$search}%");
                        });
                });
            })
            ->when(!empty($filterOrderNumber), function ($query) use ($filterOrderNumber) {
                return $query->whereHas('productPurchaseInfo', function ($qq) use($filterOrderNumber){
                    $qq->where('order_number', $filterOrderNumber);
                });
            })
            ->when(isset($filterStatus), function ($query) use ($filterStatus) {
                if ($filterStatus == "all") {
                    return $query->where('payment_status', '!=', null);
                }
                return $query->where('payment_status', $filterStatus);
            });

        return DataTables::of($availableOrders)
            ->addColumn('order-number', function ($item) {
                return '#'.$item->productPurchaseInfo->order_number;
            })
            ->addColumn('location', function ($item) {
                return $item->productPurchaseInfo->shippingInformation->address;
            })
            ->addColumn('phone', function ($item) {
                return $item->productPurchaseInfo->shippingInformation->phone;
            })
            ->addColumn('delivery-charge', function ($item) {
                return currencyPosition(basicControl()->delivery_charge);
            })
            ->addColumn('amount', function ($item) {
                return currencyPosition($item->productPurchaseInfo->total);
            })
            ->addColumn('payment-status', function ($item) {
                if ($item->payment_status == 0) {
                    return ' <span class="badge bg-soft-warning text-warning">
                                    <span class="legend-indicator bg-warning"></span> ' . trans('Unpaid') . '
                                </span>';
                } else if ($item->payment_status == 1) {
                    return '<span class="badge bg-soft-success text-success">
                                    <span class="legend-indicator bg-success"></span> ' . trans('Paid') . '
                                </span>';
                }
            })
            ->addColumn('action', function ($item) {
                $peekUrl = route('deliveryman.peekup');
                $token = csrf_token();
                return '<div class="btn-group" role="group">
                            <form action="'.$peekUrl.'" method="post" id="setRoute">
                                <input type="hidden" value="'.$item->product_purchase_info_id.'" name="product_purchase_info_id"/>
                                <input type="hidden" value="2" name="order_status"/> <!-- value 2 = on shipping -->
                                <input type="hidden" value="'.$token.'" name="_token"/>
                                <button type="submit" class="btn btn-white btn-sm peekUpBtn">
                                    <i class="bi bi-truck me-1"></i>' . trans("Peek") . '
                                </button>
                            </form>
                            <div class="btn-group">
                                <button type="button" class="btn btn-white btn-icon btn-sm dropdown-toggle dropdown-toggle-empty" id="productsEditDropdown1" data-bs-toggle="dropdown" aria-expanded="false"></button>
                                <div class="dropdown-menu dropdown-menu-end mt-1" aria-labelledby="productsEditDropdown1">
                                    <a class="dropdown-item deleteBtn text-primary"
                                       href="javascript:void(0)"
                                       data-bs-toggle="modal" data-bs-target="#editModal" onclick="viewDetails(' . $item->product_purchase_info_id . ')">
                                        <i class="bi bi-eye dropdown-item-icon text-primary"></i> ' . trans("View") . '
                                    </a>
                                </div>
                            </div>
                        </div>';
            })
            ->rawColumns(['order-number', 'location', 'phone','delivery-charge','amount','payment-status', 'action'])
            ->make(true);
    }

    public function orderDetails(Request $request)
    {
        $productPurchaseInfo = ProductPurchaseInfo::with(['productPurchaseDetails', 'shippingInformation', 'order'])->findOrFail($request->product_purchase_info_id);
        return $productPurchaseInfo;
    }

    public function peekup(Request $request)
    {
        $request->validate([
            'product_purchase_info_id' => ['required', Rule::exists('product_purchase_infos', 'id')]
        ]);

        DB::beginTransaction();
        try {
            $peekup = new PeekUpOrder();
            $peekup->product_purchase_infos_id = $request->product_purchase_info_id;
            $peekup->delivery_man_id = auth()->id();
            $peekup->save();

            $productPurchaseInfo = ProductPurchaseInfo::with('order','user')->findOrFail($request->product_purchase_info_id);
            $productPurchaseInfo->delivery_man_id = auth()->id();
            $productPurchaseInfo->delivery_man_charge = basicControl()->delivery_charge;
            $productPurchaseInfo->save();

            if ($productPurchaseInfo->order) {
                $productPurchaseInfo->order->status = $request->order_status;
                $productPurchaseInfo->order->save();
            }

            $activity = new Activity();
            $activity->status = $request->order_status;
            $activity->note = config('activity')[$request->order_status];
            $productPurchaseInfo->activities()->save($activity);

            $params = [
                'status' => $productPurchaseInfo->order->getStatus($productPurchaseInfo->order->status),
            ];
            $action = [
                "image" => getFile(Auth::user()->image_driver, Auth::user()->image),
                "link" => route('user.order.single.view',$productPurchaseInfo->order_number),
            ];

            $subject = "Your Order [#{$productPurchaseInfo->order_number}] Item Status Changed to " . $productPurchaseInfo->order->getStatus($productPurchaseInfo->order->status);

            if ($productPurchaseInfo->user_id != null){
                $this->userPushNotification($productPurchaseInfo->user, 'DELIVERY_STATUS', $params, $action);
            }else{
                $guestUser = $productPurchaseInfo->shippingInformation;
                $guestUser['language_id'] = Language::where('default_status', 1)->first()->id;
                $this->sendMailSms($guestUser, 'DELIVERY_STATUS', $params, $subject);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Order Peeked Successfully');

        }catch (\Exception $e){
            DB::rollback();
            return redirect()->back()->with('error', 'Order Peeked Failed');
        }
    }


    protected function peekupOrders()
    {
        return view($this->theme . 'delivery-man.order.peekup-order');
    }

    public function peekupOrdersSearch(Request $request)
    {
        $filterOrderNumber = $request->orderNumber;
        $filterStatus = $request->filterStatus;
        $search = $request->search['value'];

        $peekUpOrders = PeekUpOrder::query()->with(['productPurchaseInfo', 'productPurchaseInfo.order', 'productPurchaseInfo.shippingInformation'])
            ->whereHas('productPurchaseInfo.order', function ($query) {
                $query->where('status', 2); // 2 = on_shipping
            })
            ->where('delivery_man_id', auth()->id())
            ->orderBy('id', 'DESC')
            ->when(!empty($search), function ($query) use ($search) {
                return $query->whereHas('productPurchaseInfo', function ($qq) use ($search) {
                    $qq->where('order_number', 'LIKE', "%{$search}%")
                        ->orWhereHas('shippingInformation', function ($qq2) use ($search) {
                            $qq2->where('address', 'LIKE', "%{$search}%")
                                ->orWhere('phone', 'LIKE', "%{$search}%");
                        });
                });
            })
            ->when(!empty($filterOrderNumber), function ($query) use ($filterOrderNumber) {
                return $query->whereHas('productPurchaseInfo', function ($qq) use($filterOrderNumber){
                    $qq->where('order_number', $filterOrderNumber);
                });
            })
            ->when(isset($filterStatus), function ($query) use ($filterStatus) {
                if ($filterStatus == "all") {
                    return $query->whereHas('productPurchaseInfo.order', function ($qq) use($filterStatus) {
                        $qq->where('payment_status', '!=', null);
                    });
                }
                return $query->whereHas('productPurchaseInfo.order', function ($qq) use($filterStatus) {
                    $qq->where('payment_status', $filterStatus);
                });
            });

        return DataTables::of($peekUpOrders)
            ->addColumn('order-number', function ($item) {
                return '#'.$item->productPurchaseInfo->order_number;
            })
            ->addColumn('location', function ($item) {
                return $item->productPurchaseInfo->shippingInformation->address;
            })
            ->addColumn('phone', function ($item) {
                return $item->productPurchaseInfo->shippingInformation->phone;
            })
            ->addColumn('delivery-charge', function ($item) {
                return currencyPosition(basicControl()->delivery_charge);
            })
            ->addColumn('amount', function ($item) {
                return currencyPosition($item->productPurchaseInfo->total);
            })
            ->addColumn('payment-status', function ($item) {
                if ($item->productPurchaseInfo->order->payment_status == 0) {
                    return ' <span class="badge bg-soft-warning text-warning">
                                    <span class="legend-indicator bg-warning"></span> ' . trans('Unpaid') . '
                                </span>';
                } else if ($item->productPurchaseInfo->order->payment_status == 1) {
                    return '<span class="badge bg-soft-success text-success">
                                    <span class="legend-indicator bg-success"></span> ' . trans('Paid') . '
                                </span>';
                }
            })
            ->addColumn('action', function ($item) {
                $shippedUrl = route('deliveryman.shipped');
                return '<div class="btn-group" role="group">
                            <button type="button" title="click to confirm shipped"
                                    class="btn btn-white btn-sm shippingConfirm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#confirmShippingModal"
                                    data-route="' . $shippedUrl . '"
                                    data-product_purchase_infos_id="' .$item->product_purchase_infos_id. '">
                                <i class="bi bi-truck me-1"></i>' . trans("Shipped") . '
                            </button>
                            <div class="btn-group">
                                <button type="button" class="btn btn-white btn-icon btn-sm dropdown-toggle dropdown-toggle-empty" id="productsEditDropdown1" data-bs-toggle="dropdown" aria-expanded="false"></button>
                                <div class="dropdown-menu dropdown-menu-end mt-1" aria-labelledby="productsEditDropdown1">
                                    <a class="dropdown-item deleteBtn text-primary"
                                       href="javascript:void(0)"
                                       data-bs-toggle="modal" data-bs-target="#editModal" onclick="viewDetails(' . $item->product_purchase_infos_id . ')">
                                        <i class="bi bi-eye dropdown-item-icon text-primary"></i> ' . trans("View") . '
                                    </a>
                                </div>
                            </div>
                        </div>';
            })
            ->rawColumns(['order-number', 'location', 'phone','delivery-charge','amount','payment-status', 'action'])
            ->make(true);
    }

    public function peekupOtpSend(Request $request)
    {
        $productPurchaseInfo = ProductPurchaseInfo::with('order', 'user')->findOrFail($request->product_purchase_info_id);

        if ($productPurchaseInfo) {
            $productPurchaseInfo->delivery_otp = random_int(100000, 999999);
            $productPurchaseInfo->otp_send_time = carbon::now();
            $productPurchaseInfo->save();

            $params = [
                'otp' => $productPurchaseInfo->delivery_otp,
            ];
            $action = [
                "image" => getFile(Auth::user()->image_driver, Auth::user()->image),
                "link" => route('user.order.single.view',$productPurchaseInfo->order_number),
            ];

            if ($productPurchaseInfo->user_id != null){
                $this->userPushNotification($productPurchaseInfo->user, 'DELIVERY_OTP', $params, $action);
                $this->sendMailSms($productPurchaseInfo->user, 'DELIVERY_OTP', $params);
            }else{
                $guestUser = $productPurchaseInfo->shippingInformation;
                $guestUser['language_id'] = Language::where('default_status', 1)->first()->id;
                $this->sendMailSms($guestUser, 'DELIVERY_OTP', $params);
            }
            return response()->json([
                'status' => 'success'
            ]);
        }
    }

    public function peekupOrdersShipped(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'product_purchase_info_id' => ['required', Rule::exists('product_purchase_infos', 'id')],
                'otp' => $request->has('otp') ? 'required' : ''
            ]);

            $productPurchaseInfo = ProductPurchaseInfo::with('order', 'user')->findOrFail($request->product_purchase_info_id);

            if ($request->has('otp')) {
                if(Carbon::parse($productPurchaseInfo->otp_send_time)->addMinutes(5) <= Carbon::now()){
                    return redirect()->back()->with('warning', 'OTP timeout');
                }
                if ($productPurchaseInfo->delivery_otp != $request->otp){
                    return redirect()->back()->with('warning', 'OTP dose not matched');
                }
                $productPurchaseInfo->delivery_otp = null;
                $productPurchaseInfo->otp_send_time = null;
                $productPurchaseInfo->save();
            }

            $productPurchaseInfo->order->status = $request->order_status;
            $productPurchaseInfo->order->payment_status = 1; // 1 = paid
            $productPurchaseInfo->order->save();

            if ($productPurchaseInfo->order->status == 3){  //3 = shipped
                $deliveryman = DeliveryMen::findOrFail(auth()->guard('deliveryman')->id());
                $deliveryman->balance += basicControl()->delivery_charge;
                if (optional($productPurchaseInfo->order)->payment_type == 0){ // 0 = Cash on Delivery
                    $deliveryman->product_amount_collection += $productPurchaseInfo->total;
                }
                $deliveryman->save();
                $this->makeTransaction($deliveryman, $productPurchaseInfo->order, '+', 'Payment received by deliveryman (COD)');
            }

            $activity = new Activity();
            $activity->status = $request->order_status;
            $activity->note = config('activity')[$request->order_status];
            $productPurchaseInfo->activities()->save($activity);

            $params = [
                'status' => $productPurchaseInfo->order->getStatus($productPurchaseInfo->order->status),
            ];
            $action = [
                "image" => getFile(Auth::user()->image_driver, Auth::user()->image),
                "link" => route('user.order.single.view',$productPurchaseInfo->order_number),
            ];
            if ($productPurchaseInfo->user_id != null){
                $this->userPushNotification($productPurchaseInfo->user, 'DELIVERY_STATUS', $params, $action);
                $this->sendMailSms($productPurchaseInfo->user, 'DELIVERY_STATUS', $params);
            }else{
                $guestUser = $productPurchaseInfo->shippingInformation;
                $guestUser['language_id'] = Language::where('default_status', 1)->first()->id;
                $this->sendMailSms($guestUser, 'DELIVERY_STATUS', $params);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Order Shipped Successfully');
        }catch (\Exception $e){
            DB::rollback();
            return redirect()->back()->with('error', 'An error occurred while processing the request.');
        }
    }

    public function deliveredOrders()
    {
        return view($this->theme . 'delivery-man.order.delivered-order');
    }

    public function deliveredOrdersSearch(Request $request)
    {
        $filterOrderNumber = $request->orderNumber;
        $filterStatus = $request->filterStatus;
        $search = $request->search['value'];

        $deliveredOrders = PeekUpOrder::query()->with(['productPurchaseInfo', 'productPurchaseInfo.order', 'productPurchaseInfo.shippingInformation'])
            ->whereHas('productPurchaseInfo.order', function ($query) {
                $query->where('status', 3) // 3 = shipped
                ->orWhere('status', 4); // 4 = completed
            })
            ->where('delivery_man_id', auth()->id())
            ->orderBy('id', 'DESC')
            ->when(!empty($search), function ($query) use ($search) {
                return $query->whereHas('productPurchaseInfo', function ($qq) use ($search) {
                    $qq->where('order_number', 'LIKE', "%{$search}%")
                        ->orWhereHas('shippingInformation', function ($qq2) use ($search) {
                            $qq2->where('address', 'LIKE', "%{$search}%")
                                ->orWhere('phone', 'LIKE', "%{$search}%");
                        });
                });
            })
            ->when(!empty($filterOrderNumber), function ($query) use ($filterOrderNumber) {
                return $query->whereHas('productPurchaseInfo', function ($qq) use($filterOrderNumber){
                    $qq->where('order_number', $filterOrderNumber);
                });
            })
            ->when(isset($filterStatus), function ($query) use ($filterStatus) {
                if ($filterStatus == "all") {
                    return $query->whereHas('productPurchaseInfo.order', function ($qq) use($filterStatus) {
                        $qq->where('payment_status', '!=', null);
                    });
                }
                return $query->whereHas('productPurchaseInfo.order', function ($qq) use($filterStatus) {
                    $qq->where('payment_status', $filterStatus);
                });
            });

        return DataTables::of($deliveredOrders)
            ->addColumn('order-number', function ($item) {
                return '#'.$item->productPurchaseInfo->order_number;
            })
            ->addColumn('location', function ($item) {
                return $item->productPurchaseInfo->shippingInformation->address;
            })
            ->addColumn('phone', function ($item) {
                return $item->productPurchaseInfo->shippingInformation->phone;
            })
            ->addColumn('delivery-charge', function ($item) {
                return currencyPosition(basicControl()->delivery_charge);
            })
            ->addColumn('amount', function ($item) {
                return currencyPosition($item->productPurchaseInfo->total);
            })
            ->addColumn('payment-status', function ($item) {
                if ($item->productPurchaseInfo->order->payment_status == 0) {
                    return ' <span class="badge bg-soft-warning text-warning">
                                    <span class="legend-indicator bg-warning"></span> ' . trans('Unpaid') . '
                                </span>';
                } else if ($item->productPurchaseInfo->order->payment_status == 1) {
                    return '<span class="badge bg-soft-success text-success">
                                    <span class="legend-indicator bg-success"></span> ' . trans('Paid') . '
                                </span>';
                }
            })
            ->addColumn('action', function ($item) {
                $shippedUrl = route('deliveryman.shipped');
                return '<div class="btn-group" role="group">
                            <button type="button" title="click to confirm shipped"
                                    class="btn btn-white btn-sm shippingConfirm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editModal"
                                    data-route="' . $shippedUrl . '"
                                    data-product_purchase_infos_id="' .$item->product_purchase_infos_id. '"
                                    onclick="viewDetails(' . $item->product_purchase_infos_id . ')">
                                <i class="bi bi-eye me-1"></i>' . trans("View") . '
                            </button>
                        </div>';
            })
            ->rawColumns(['order-number', 'location', 'phone','delivery-charge','amount','payment-status', 'action'])
            ->make(true);
    }


    public  function makeTransaction($deliveryman, $orderItem, $trx_type = null, $remarks = null)
    {
        $transaction = new Transaction();
        $transaction->delivery_man_id =$deliveryman->id;
        $transaction->trx_id = strRandom();
        $transaction->amount = $orderItem->total_amount;
        $transaction->trx_type = $trx_type;
        $transaction->remarks = $remarks;
        $orderItem->transactional()->save($transaction);
        $transaction->save();
        return $transaction;
    }



}
