<?php

namespace App\Http\Controllers\Admin\product;

use App\Http\Controllers\Controller;
use App\Models\BasicControl;
use App\Models\Order;
use App\Models\ProductPurchaseInfo;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class RefundController extends Controller
{
    public function refundOrders()
    {
        return view('admin.product_orders_refund.refunds');
    }


    public function refundOrderSearch(Request $request)
    {
        $search = @$request->search['value'];
        $filterOrderId = $request->filterOrderId;
        $filterStatus = $request->filterStatus;
        $filterDate = explode('-', $request->filterDate);
        $startDate = $filterDate[0];
        $endDate = isset($filterDate[1]) ? trim($filterDate[1]) : null;

        $orders = ProductPurchaseInfo::query()->with(['order', 'user' => function ($qry) {
            $qry->withTrashed();
        },'order.gateway'])
            ->whereHas('order', function ($qq) {
                return $qq->where('payment_status', 1)
                    ->where('status', 6);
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
                return '<span class="'.$color.'">#' . $item->order_number . '</span>';
            })
            ->addColumn('customer', function ($item) {
                if ($item->user->firstname !== null){
                    $name = $item->user->firstname .' '.$item->user->lastname;
                }else{
                    $name = $item->user->username;
                }
                return '<div class="d-flex">
                          ' . $item->user->profilePicture() . '
                            <div class="flex-grow-1 ms-3">
                              <h5 class="text-hover-primary mb-0">' . $name . '</h5>
                              <span class="fs-6 text-body">@' . $item->user->username . '</span>
                            </div>
                        </div>';
            })
            ->addColumn('payment-method', function ($item) {
                if ($item->order != null && $item->order->gateway_id != null){
                    $img = getFile($item->order->gateway->driver, $item->order->gateway->image);
                    return '<div class="d-flex align-items-center me-2">
                                <div class = "flex-shrink-0">
                                    <div class = "avatar avatar-sm avatar-circle">
                                        <img class="avatar-img" src="'.$img.'" alt="Image">
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                  <span class="text-hover-primary mb-0">'.$item->order->gateway->name.'</span>
                                </div>
                            </div>';
                }else{
                    $img = asset('assets/themes/light/img/gateway/cod-pay.png');
                    return '<div class="d-flex align-items-center me-2">
                                <div class = "flex-shrink-0">
                                    <div class = "avatar avatar-sm avatar-circle">
                                        <img class="avatar-img" src="'.$img.'" alt="Image">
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
                if ($item->order->status == 5 || $item->order->status == 6){
                    $statusHtml .= '<sup class="customSub">
                            <a href="javascript:void(0)"
                            class="listingRejectedInfo"
                            data-ordernumber="' .$item->order_number. '"
                            data-reason="' .$item->order->cancel_reason. '"
                            data-bs-toggle="modal" data-bs-target="#orderCanceledInfoModal"
                            title="Canceled Reason"><i class="fas fa-info text-danger" title="click to see reason"></i></a></sup>';
                }
                elseif ($item->order->status < 5) {
                    return $statusHtml;
                } else {
                    return '<span class="badge text-danger">Unpaid</span>';
                }
                return $statusHtml;
            })
            ->addColumn('action', function ($item) {
                $url = route('admin.refund.order.details.view', $item->order_number);
                return '<a class="btn btn-white btn-sm" href="' . $url . '">
                      <i class="bi-eye"></i> ' . trans("View") . '
                    </a>';
            })
            ->rawColumns(['order-number', 'customer', 'payment-method', 'payment-status', 'amount', 'order-date', 'order-status', 'action'])
            ->make(true);
    }


    public function refundOrderDetails($order_number)
    {
        $data['orderNumber'] = $order_number;
        $data['productPurchaseInfo'] = ProductPurchaseInfo::with(['activities', 'order', 'order.activities', 'productPurchaseDetails', 'productPurchaseDetails.vendor', 'shippingInformation', 'user' => function ($qry) {
            $qry->withTrashed();
        }])
            ->where('order_number', $order_number)
            ->whereHas('order', function ($query) {
                $query->where('status', 6);
            })
            ->first();
        $user = $data['productPurchaseInfo']->user_id;
        $orderItemCount = 0;
        foreach ($data['productPurchaseInfo']->productPurchaseDetails as $item) {
            $orderItemCount += $item->quantity;
        }
        $activities =  $data['productPurchaseInfo']->activities->merge($data['productPurchaseInfo']->order->activities);
        $activitiesByDay = $activities->groupBy(function ($activity) {
            return $activity->created_at->format('l, d F, Y');
        })->reverse();

        $productPurchaseInfo = ProductPurchaseInfo::where('user_id', $user)
            ->select('id','order_number')
            ->withCount('order', 'productPurchaseDetails')
            ->get();
        $beforePurchaseInfo = [
            'order_number' => [],
            'beforeOrderCount' => 0,
            'beforeOrderProductCount' => 0,
        ];
        $productPurchaseInfo->map(function ($item) use (&$beforePurchaseInfo, &$order_number) {
            if ($item->order_number != $order_number){
                $beforePurchaseInfo['order_number'][] = $item->order_number;
                $beforePurchaseInfo['beforeOrderCount'] += $item->order_count;
                $beforePurchaseInfo['beforeOrderProductCount'] += $item->product_purchase_details_count;
            }
        });
        return view('admin.product_orders_refund.refund_order_details', $data, compact('orderItemCount','activitiesByDay', 'beforePurchaseInfo'));
    }




}
