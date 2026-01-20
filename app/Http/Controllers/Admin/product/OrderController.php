<?php

namespace App\Http\Controllers\Admin\product;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Deposit;
use App\Models\Gateway;
use App\Models\Language;
use App\Models\Order;
use App\Models\ProductPrice;
use App\Models\ProductPurchaseDetails;
use App\Models\ProductPurchaseInfo;
use App\Models\Transaction;
use App\Models\User;
use App\Services\FacebookPixelService;
use Carbon\Carbon;
use FacebookAds\Object\ServerSide\CustomData;
use FacebookAds\Object\ServerSide\UserData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use \App\Traits\Notify;

class OrderController extends Controller
{
    use Notify;

    public function index()
    {
        return view('admin.product_orders.index');
    }

    public function orderSearch(Request $request)
    {
        $search = @$request->search['value'];
        $filterOrderId = $request->filterOrderId;
        $filterStatus = $request->filterStatus;
        $filterDate = explode('-', $request->filterDate);
        $startDate = $filterDate[0];
        $endDate = isset($filterDate[1]) ? trim($filterDate[1]) : null;

        $orders = ProductPurchaseInfo::query()->with(['order', 'user' => function ($qry)
            {
                $qry->withTrashed();
            }, 'order.gateway'])
            ->whereHas('order', function ($qq) {
                return $qq->where('payment_status', 1)
                    ->orWhere('payment_type', 0);
            })
            ->orderBy('id', 'DESC')
            ->when(!empty($search), function ($query) use ($search) {
                return $query->where(function ($subquery) use ($search) {
                    $subquery->where('order_number', 'LIKE', "%{$search}%")
                        ->orWhereHas('user', function ($q) use ($search) {
                            $q->where('firstname', 'LIKE', "%$search%")
                                ->orWhere('lastname', 'LIKE', "%{$search}%")
                                ->orWhere('username', 'LIKE', "%{$search}%");
                        });
                });
            })
            ->when(!empty($filterOrderId), function ($query) use ($filterOrderId) {
                return $query->where('order_number', $filterOrderId);
            })
            ->when($filterStatus !== null && $filterStatus !== "all", function ($query) use ($filterStatus) {
                return $query->whereHas('order', function ($subQuery) use ($filterStatus) {
                    $subQuery->where('status', $filterStatus);
                });
            })
            ->when(!empty($request->filterDate) && $endDate == null, function ($query) use ($startDate) {
                $startDate = Carbon::createFromFormat('d/m/Y', trim($startDate));
                $query->whereDate('created_at', $startDate);
            })
            ->when(!empty($request->filterDate) && $endDate != null, function ($query) use ($startDate, $endDate) {
                $startDate = Carbon::createFromFormat('d/m/Y', trim($startDate));
                $endDate = Carbon::createFromFormat('d/m/Y', trim($endDate));
                $query->whereBetween('created_at', [$startDate, $endDate]);
            });


        return DataTables::of($orders)
            ->addColumn('order-number', function ($item) {
                $color = (optional($item->order)->status == 5 || optional($item->order)->status == 6) ? 'text-danger' : '';
                return '<span class="' . $color . '">#' . $item->order_number . '</span>';
            })
            ->addColumn('customer', function ($item) {
                $name = 'Anonymous';
                $username = 'Anonymous';
                $profilePicture = '<div class="avatar avatar-sm avatar-circle">
                      <img class="avatar-img" src="' . asset('assets/admin/img/default.png') . '" alt="">
                   </div>';

                if ($item->user) {
                    $name = $item->user->firstname ? $item->user->firstname . ' ' . $item->user->lastname : $item->user->username;
                    $username = '@' . $item->user->username;
                    $profilePicture = $item->user->profilePicture();
                }

                return '<div class="d-flex">
                          ' . $profilePicture . '
                          <div class="flex-grow-1 ms-3">
                            <h5 class="text-hover-primary mb-0">' . $name . '</h5>
                            <span class="fs-6 text-body">' . $username . '</span>
                          </div>
                        </div>';
            })
            ->addColumn('payment-method', function ($item) {
                if ($item->order != null && $item->order->gateway_id != null) {
                    $img = getFile($item->order->gateway->driver, $item->order->gateway->image);
                    return '<div class="d-flex align-items-center me-2">
                                <div class = "flex-shrink-0">
                                    <div class = "avatar avatar-sm avatar-circle">
                                        <img class="avatar-img" src="' . $img . '" alt="Image">
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                  <span class="text-hover-primary mb-0">' . $item->order->gateway->name . '</span>
                                </div>
                            </div>';
                } else {
                    $img = asset('assets/themes/light/img/gateway/cod-pay.png');
                    return '<div class="d-flex align-items-center me-2">
                                <div class = "flex-shrink-0">
                                    <div class = "avatar avatar-sm avatar-circle">
                                        <img class="avatar-img" src="' . $img . '" alt="Image">
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                  <span class="text-hover-primary mb-0">Cash On Delivery</span>
                                </div>
                            </div>';
                }
            })
            ->addColumn('payment-status', function ($item) {
                if ($item->order->payment_status == 0) {
                    return '<span class="badge bg-soft-warning text-warning"><span class="legend-indicator bg-warning"></span> ' . 'Unpaid' . '</span>';
                } else {
                    return '<span class="badge bg-soft-success text-success"><span class="legend-indicator bg-success"></span> ' . 'Paid' . '</span>';
                }
            })
            ->addColumn('amount', function ($item) {
                return currencyPosition(getAmount($item->total));
            })
            ->addColumn('order-date', function ($item) {
                return dateTime($item->created_at, 'd M Y h:i A');
            })
            ->addColumn('order-status', function ($item) {
                $statusBgClass = $item->order->statusBgClass($item->order->status);
                $statusBgSoftClass = $item->order->statusBgSoftClass($item->order->status);
                $statusClass = $item->order->statusClass($item->order->status);
                $status = $item->order->getStatus($item->order->status);
                $statusHtml = '<span class="badge ' . $statusBgSoftClass . ' ' . $statusClass . '"><span class="legend-indicator ' . $statusBgClass . '"></span> ' . $status . '</span>';
                if ($item->order->status == 5 || $item->order->status == 6) {
                    $statusHtml .= '<sup class="customSub">
                            <a href="javascript:void(0)"
                            class="listingRejectedInfo"
                            data-ordernumber="' . $item->order_number . '"
                            data-reason="' . $item->order->cancel_reason . '"
                            data-bs-toggle="modal" data-bs-target="#orderCanceledInfoModal"
                            title="Canceled Reason"><i class="fas fa-info text-danger" title="click to see reason"></i></a></sup>';
                } elseif ($item->order->status < 5) {
                    return $statusHtml;
                } else {
                    return '<span class="badge text-danger">Unpaid</span>';
                }
                return $statusHtml;
            })
            ->addColumn('action', function ($item) {
                $url = route('admin.product.order.details.view', $item->order_number);
                $invoiceUrl = route('admin.product.order.invoice', $item->order_number);
                return '<div class="btn-group" role="group">
                            <a class="btn btn-white btn-sm" href="' . $url . '">
                                <i class="bi-eye me-1"></i>' . trans("View") . '
                            </a>
                            <div class="btn-group">
                                <button type="button" class="btn btn-white btn-icon btn-sm dropdown-toggle dropdown-toggle-empty" id="productsEditDropdown1" data-bs-toggle="dropdown" aria-expanded="false"></button>
                                <div class="dropdown-menu dropdown-menu-end mt-1" aria-labelledby="productsEditDropdown1">
                                    <a class="dropdown-item text-success"
                                       href="'.$invoiceUrl.'">
                                        <i class="bi bi-receipt dropdown-item-icon text-success"></i> ' . trans("Invoice") . '
                                    </a>
                                </div>
                            </div>
                        </div>';
            })
            ->rawColumns(['order-number', 'customer', 'payment-method', 'payment-status', 'amount', 'order-date', 'order-status', 'action'])
            ->make(true);
    }

    public function userBeforeOrders(Request $request, $userName)
    {
        if ($request->isMethod('post')) {
            $request->session()->put('orderNumbers', $request->orderNumbers);
            return response()->json([
                'redirect_url' => route('admin.product.user.before.orders', $userName)
            ]);
        }
        if ($request->isMethod('get')) {
            $orderNumbers = $request->session()->get('orderNumbers');
            return view('admin.product_orders.userPreviousOrders.index', compact('userName', 'orderNumbers'));
        }
    }

    public function userBeforeOrdersSearch(Request $request, $userName)
    {
        $orderNumbers = $request->orderNumbers;
        $search = @$request->search['value'];
        $filterOrderId = $request->filterOrderId;
        $filterStatus = $request->filterStatus;
        $filterDate = explode('-', $request->filterDate);
        $startDate = $filterDate[0];
        $endDate = isset($filterDate[1]) ? trim($filterDate[1]) : null;

        $orders = ProductPurchaseInfo::query()->with(['order', 'user' => function ($qry)
        {
            $qry->withTrashed();
        }, 'order.gateway'])
            ->whereHas('order', function ($qq) {
                return $qq->where('payment_status', 1)
                    ->orWhere('payment_type', 0);
            })
            ->whereIn('order_number', $orderNumbers)
            ->orderBy('id', 'DESC')
            ->when(!empty($search), function ($query) use ($search) {
                return $query->where(function ($subquery) use ($search) {
                    $subquery->where('order_number', 'LIKE', "%{$search}%")
                        ->orWhereHas('user', function ($q) use ($search) {
                            $q->where('firstname', 'LIKE', "%$search%")
                                ->orWhere('lastname', 'LIKE', "%{$search}%")
                                ->orWhere('username', 'LIKE', "%{$search}%");
                        });
                });
            })
            ->when(!empty($filterOrderId), function ($query) use ($filterOrderId) {
                return $query->where('order_number', $filterOrderId);
            })
            ->when($filterStatus !== null && $filterStatus !== "all", function ($query) use ($filterStatus) {
                return $query->whereHas('order', function ($subQuery) use ($filterStatus) {
                    $subQuery->where('status', $filterStatus);
                });
            })
            ->when(!empty($request->filterDate) && $endDate == null, function ($query) use ($startDate) {
                $startDate = Carbon::createFromFormat('d/m/Y', trim($startDate));
                $query->whereDate('created_at', $startDate);
            })
            ->when(!empty($request->filterDate) && $endDate != null, function ($query) use ($startDate, $endDate) {
                $startDate = Carbon::createFromFormat('d/m/Y', trim($startDate));
                $endDate = Carbon::createFromFormat('d/m/Y', trim($endDate));
                $query->whereBetween('created_at', [$startDate, $endDate]);
            });


        return DataTables::of($orders)
            ->addColumn('order-number', function ($item) {
                $color = (optional($item->order)->status == 5 || optional($item->order)->status == 6) ? 'text-danger' : '';
                return '<span class="' . $color . '">#' . $item->order_number . '</span>';
            })
            ->addColumn('customer', function ($item) {
                $name = 'Anonymous';
                $username = 'Anonymous';
                $profilePicture = '<div class="avatar avatar-sm avatar-circle">
                      <img class="avatar-img" src="' . asset('assets/admin/img/default.png') . '" alt="">
                   </div>';

                if ($item->user) {
                    $name = $item->user->firstname ? $item->user->firstname . ' ' . $item->user->lastname : $item->user->username;
                    $username = '@' . $item->user->username;
                    $profilePicture = $item->user->profilePicture();
                }

                return '<div class="d-flex">
                          ' . $profilePicture . '
                          <div class="flex-grow-1 ms-3">
                            <h5 class="text-hover-primary mb-0">' . $name . '</h5>
                            <span class="fs-6 text-body">' . $username . '</span>
                          </div>
                        </div>';
            })
            ->addColumn('payment-method', function ($item) {
                if ($item->order != null && $item->order->gateway_id != null) {
                    $img = getFile($item->order->gateway->driver, $item->order->gateway->image);
                    return '<div class="d-flex align-items-center me-2">
                                <div class = "flex-shrink-0">
                                    <div class = "avatar avatar-sm avatar-circle">
                                        <img class="avatar-img" src="' . $img . '" alt="Image">
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                  <span class="text-hover-primary mb-0">' . $item->order->gateway->name . '</span>
                                </div>
                            </div>';
                } else {
                    $img = asset('assets/themes/light/img/gateway/cod-pay.png');
                    return '<div class="d-flex align-items-center me-2">
                                <div class = "flex-shrink-0">
                                    <div class = "avatar avatar-sm avatar-circle">
                                        <img class="avatar-img" src="' . $img . '" alt="Image">
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                  <span class="text-hover-primary mb-0">Cash On Delivery</span>
                                </div>
                            </div>';
                }
            })
            ->addColumn('payment-status', function ($item) {
                if ($item->order->payment_status == 0) {
                    return '<span class="badge bg-soft-warning text-warning"><span class="legend-indicator bg-warning"></span> ' . 'Unpaid' . '</span>';
                } else {
                    return '<span class="badge bg-soft-success text-success"><span class="legend-indicator bg-success"></span> ' . 'Paid' . '</span>';
                }
            })
            ->addColumn('amount', function ($item) {
                return currencyPosition(getAmount($item->total));
            })
            ->addColumn('order-date', function ($item) {
                return dateTime($item->created_at, 'd M Y h:i A');
            })
            ->addColumn('order-status', function ($item) {
                $statusBgClass = $item->order->statusBgClass($item->order->status);
                $statusBgSoftClass = $item->order->statusBgSoftClass($item->order->status);
                $statusClass = $item->order->statusClass($item->order->status);
                $status = $item->order->getStatus($item->order->status);
                $statusHtml = '<span class="badge ' . $statusBgSoftClass . ' ' . $statusClass . '"><span class="legend-indicator ' . $statusBgClass . '"></span> ' . $status . '</span>';
                if ($item->order->status == 5 || $item->order->status == 6) {
                    $statusHtml .= '<sup class="customSub">
                            <a href="javascript:void(0)"
                            class="listingRejectedInfo"
                            data-ordernumber="' . $item->order_number . '"
                            data-reason="' . $item->order->cancel_reason . '"
                            data-bs-toggle="modal" data-bs-target="#orderCanceledInfoModal"
                            title="Canceled Reason"><i class="fas fa-info text-danger" title="click to see reason"></i></a></sup>';
                } elseif ($item->order->status < 5) {
                    return $statusHtml;
                } else {
                    return '<span class="badge text-danger">Unpaid</span>';
                }
                return $statusHtml;
            })
            ->addColumn('action', function ($item) {
                $url = route('admin.product.order.details.view', $item->order_number);
                return '<a class="btn btn-white btn-sm" href="' . $url . '">
                      <i class="bi-eye"></i> ' . trans("View") . '
                    </a>';
            })
            ->rawColumns(['order-number', 'customer', 'payment-method', 'payment-status', 'amount', 'order-date', 'order-status', 'action'])
            ->make(true);
    }

    public function orderDetails($order_number)
    {
        $data['orderNumber'] = $order_number;
        $data['productPurchaseInfo'] = ProductPurchaseInfo::with(['activities', 'order', 'order.gateway', 'order.activities', 'productPurchaseDetails', 'productPurchaseDetails.vendor', 'shippingInformation','billingInformation', 'user' => function ($qry)
        {
            $qry->withTrashed();
        }])
            ->where('order_number', $order_number)->first();
        $user = $data['productPurchaseInfo']->user_id;
        $orderItemCount = 0;
        foreach ($data['productPurchaseInfo']->productPurchaseDetails as $item) {
            $orderItemCount += $item->quantity;
        }
        $activities = $data['productPurchaseInfo']->activities->merge($data['productPurchaseInfo']->order->activities);
        $activitiesByDay = $activities->groupBy(function ($activity) {
            return $activity->created_at->format('l, d F, Y');
        })->reverse();

        $productPurchaseInfo = ProductPurchaseInfo::where('user_id', $user)
            ->select('id', 'order_number')
            ->withCount('order', 'productPurchaseDetails')
            ->get();
        $beforePurchaseInfo = [
            'order_number' => [],
            'beforeOrderCount' => 0,
            'beforeOrderProductCount' => 0,
        ];
        $productPurchaseInfo->map(function ($item) use (&$beforePurchaseInfo, &$order_number) {
            if ($item->order_number != $order_number) {
                $beforePurchaseInfo['order_number'][] = $item->order_number;
                $beforePurchaseInfo['beforeOrderCount'] += $item->order_count;
                $beforePurchaseInfo['beforeOrderProductCount'] += $item->product_purchase_details_count;
            }
        });
        return view('admin.product_orders.details', $data, compact('orderItemCount', 'activitiesByDay', 'beforePurchaseInfo'));
    }

    public function orderItemDelete(Request $request)
    {
        $removeItemData = ProductPurchaseDetails::findOrFail($request->product_purchase_details_id);
        $vendorId = $removeItemData->vendor_id;
        $product_purchase_infos_id = $removeItemData->product_purchase_infos_id;
        $removeItemPrice = $removeItemData->price;
        $removeItemQuantity = $removeItemData->quantity;
        $removeItemTotal = $removeItemPrice * $removeItemQuantity;
        $variants_id = $removeItemData->variants_id;

        $vendorData = User::findOrFail($vendorId);
        $vendorData->balance -= $removeItemTotal;
        $vendorData->save();

        $ProductPurchaseInfoData = ProductPurchaseInfo::findOrFail($product_purchase_infos_id);
        $ProductPurchaseInfoData->sub_total -= $removeItemTotal;
        $ProductPurchaseInfoData->total -= $removeItemTotal;
        $ProductPurchaseInfoData->save();

        $orderData = Order::where('product_purchase_info_id', $product_purchase_infos_id)->firstOrFail();
        $orderData->total_amount -= $removeItemTotal;
        $orderData->save();

        $productPriceData = ProductPrice::findOrFail($variants_id);
        $productPriceData->qty += $removeItemQuantity;
        $productPriceData->save();

        $removeItemData->delete();

        $productPurchaseInfo = ProductPurchaseInfo::with('productPurchaseDetails', 'order', 'shippingInformation')->where('order_number', $request->orderNumber)->first();
        if ($productPurchaseInfo->productPurchaseDetails->isEmpty()) {
            $productPurchaseInfo->order->delete();
            $productPurchaseInfo->shippingInformation->delete();
            $productPurchaseInfo->delete();
            return response()->json(['message' => 'success']);
        } else {
            $orderItemTotal = currencyPosition($ProductPurchaseInfoData->total);
            $orderItemCount = 0;
            foreach ($productPurchaseInfo->productPurchaseDetails as $item) {
                $orderItemCount += $item->quantity;
            }
            return response()->json(['orderItemTotal' => $orderItemTotal, 'orderItemCount' => $orderItemCount]);
        }

    }

    public function orderInvoice($order_number)
    {
        $data['productPurchaseInfo'] = ProductPurchaseInfo::with(['productPurchaseDetails', 'shippingInformation','billingInformation'])
            ->where('order_number', $order_number)->first();

        return view('admin.product_orders.invoice', $data);
    }


    public function OrderStageChange(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $cancel_reason_suffix = '';
            $orderItem = Order::with(['productPurchaseInfo', 'productPurchaseInfo.productPurchaseDetails'])->findOrFail($id);
            $oldStatus = $orderItem->status;
            $userId = $orderItem->user_id;
            $user = User::where('id', $userId)->first();

            $productDetails = $orderItem->productPurchaseInfo->productPurchaseDetails;
            $variantSums = $productDetails->groupBy('variants_id')->map(function ($items) {
                return [
                    'quantity' => $items->sum('quantity'),
                    'totalPrice' => $items->sum(function ($item) {
                        return $item->price * $item->quantity;
                    }),
                ];
            });

            if($request->status == 1){
                $fbc = $_COOKIE["_fbc"] ?? null;
                $fbp = $_COOKIE["_fbp"] ?? null;
                $email = auth()->user()->email ?? "";
                $phone = auth()->user()->phone ?? "";
                $eventId = substr($fbc, -8);
                $eventName = 'Purchase';
                if (isset($fbc) && isset($fbp)) {
                    $userData = (new UserData())
                        ->setEmails(array($email))
                        ->setPhones(array($phone))
                        ->setClientIpAddress($_SERVER['REMOTE_ADDR'])
                        ->setClientUserAgent($_SERVER['HTTP_USER_AGENT'])
                        ->setFbc($fbc)
                        ->setFbp($fbp);
                    $customData = (new CustomData())
                        ->setValue($orderItem->total_amount)
                        ->setContentIds([$orderItem->id])
                        ->setCurrency(basicControl()->base_currency);
                    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
                    $current_url = $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
                    FacebookPixelService::eventTrigger($userData, $customData, $eventId, $eventName, $current_url);
                }
            }

            if ($request->status == 5) { // 5 = order canceled
                $refundChargePercentage = basicControl()->refund_charge;
                $refundCharge = ($orderItem->total_amount * $refundChargePercentage) / 100;
                $grossPrice = $orderItem->total_amount - $refundCharge;
                $refundDeadline = Carbon::parse($orderItem->created_at)->addDays(basicControl()->refund_time);

                if ($orderItem->payment_status == 1 && $request->is_refund == 1 && $refundDeadline >= now()) {
                    foreach ($variantSums as $variantId => $data) {
                        ProductPrice::where('id', $variantId)->increment('qty', $data['quantity']);
                    }

                    $vendorSums = $productDetails->groupBy('vendor_id')->map->sum(fn($item) => $item->price * $item->quantity);
                    foreach ($vendorSums as $vendorId => $totalPrice) {
                        User::where('id', $vendorId)->decrement('balance', $totalPrice);
                    }

                    $deposit = Deposit::where('depositable_id', $orderItem->id)->first();
                    $gateway = Gateway::findOrFail($deposit->payment_method_id);
                    $gatewayObj = 'App\\Services\\Gateway\\' . $gateway->code . '\\Payment';

                    if ($userId != null){
                        if ($request->refund_with_gateway == 1 && in_array($gateway->code, ['bkash', 'nagad'])) {
                            $cancel_reason_suffix = ' with ' . $gateway->code . ' refund';
                            $response = $gatewayObj::refund($deposit, $deposit->gateway_trx_id, $gateway, $grossPrice);

                            if (isset($response['status']) && $response['status'] == 'error') {
                                return back()->with('error', $response['msg']);
                            }
                            $deposit->gateway_refund_trx_id = $response['trx_id'];
                            $deposit->save();
                        } else{
                            $cancel_reason_suffix = ' with wallet refund';
                            $user->increment('balance', $grossPrice);
                        }
                    }

                    $cancelWithRefundStatus = 6;
                    $this->notifyUser($user, $request->order_number, $orderItem, $oldStatus, 6, 'ORDER_REFUND_NOTIFICATION', $cancel_reason_suffix);
                    if ($userId != null){
                        $this->makeTransaction($user, $orderItem, $refundCharge, '-', 'Order Refunded');
                    }
                } else {
                    $cancelWithRefundStatus = 5;
                }
            }

            $orderItem->status = $cancelWithRefundStatus ?? $request->status;
            $orderItem->cancel_reason = $request->cancel_reason . $cancel_reason_suffix;
            $orderItem->save();
            $this->logActivity($orderItem);

            if ($userId != null){
                if ($request->status != 6) {
                    $this->notifyUser($user, $request->order_number, $orderItem, $oldStatus, $request->status, 'ORDER_CHANGE_STATUS_NOTIFICATION');
                }
            }else{
                $guestUser = $orderItem->productPurchaseInfo->shippingInformation;
                $guestUser['language_id'] = Language::where('default_status', 1)->first()->id;
                if ($request->status != 6) {
                    $this->notifyUser($guestUser, $request->order_number, $orderItem, $oldStatus, $request->status, 'ORDER_CHANGE_STATUS_NOTIFICATION');
                }
            }
            DB::commit();
            return redirect()->back()->with('success', 'Order status updated successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Order status update failed: ' . $e->getMessage());
        }
    }

    private function logActivity($orderItem)
    {
        $activity = new Activity();
        $activity->status = $orderItem->status;
        $activity->note = config('activity')[$orderItem->status];
        $orderItem->activities()->save($activity);
    }

    private function notifyUser($user, $orderNumber, $orderItem, $oldStatus, $newStatus, $notificationType, $suffix = '')
    {
        $message = [
            'order_number' => '#' . $orderNumber,
            'old_status' => $orderItem->getStatus($oldStatus),
            'new_status' => $orderItem->getStatus($orderItem->status),
        ];

        $subject = "Your Order [#{$orderNumber}] Item Status Changed from " . $orderItem->getStatus($oldStatus) . " to " . $orderItem->getStatus($newStatus) . " {$suffix}";
        $action = [
            "image" => getFile(Auth::user()->image_driver, Auth::user()->image),
            "link" => route("user.order.single.view", $orderNumber),
        ];

       if ($orderItem->user_id != null){
           $this->userPushNotification($user, $notificationType, $message, $action);
           $this->userFirebasePushNotification($user, $notificationType, $message, "#");
       }
       $this->sendMailSms($user, $notificationType, $message, $subject);
    }

    public function makeTransaction($user, $orderItem, $charge, $trx_type = null, $remarks = null)
    {
        $transaction = new Transaction();
        $transaction->user_id = $user->id;
        $transaction->trx_id = strRandom();
        $transaction->amount = $orderItem->total_amount;
        $transaction->charge = $charge;
        $transaction->trx_type = $trx_type;
        $transaction->remarks = $remarks;
        $orderItem->transactional()->save($transaction);
        $transaction->save();
        return $transaction;
    }


}
