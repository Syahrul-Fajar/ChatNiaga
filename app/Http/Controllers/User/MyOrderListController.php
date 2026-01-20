<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Gateway;
use App\Models\Order;
use App\Models\ProductPrice;
use App\Models\ProductPurchaseDetails;
use App\Models\ProductPurchaseInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class MyOrderListController extends Controller
{
    public function __construct()
    {
        $this->theme = template();
    }

    public function orderList()
    {
        return view($this->theme . 'user.myOrderList.index');
    }

    public function orderListSearch(Request $request)
    {
        $filterOrderNumber = $request->orderNumber;
        $filterStatus = $request->filterStatus;
        $search = $request->search['value'];
        $filterDate = explode('-', $request->filterDate);
        $startDate = $filterDate[0];
        $endDate = isset($filterDate[1]) ? trim($filterDate[1]) : null;
        $user = Auth::user();

        $productPurchaseInfos = ProductPurchaseInfo::query()
            ->with(['order', 'order.gateway'])
            ->where('user_id', $user->id)
            ->orderBy('id', 'DESC')
            ->when(!empty($search), function ($query) use ($search) {
                return $query->where('order_number', 'LIKE', "%$search%");
            })
            ->when(!empty($filterOrderNumber), function ($query) use ($filterOrderNumber) {
                return $query->where('order_number', $filterOrderNumber);
            })
            ->when(isset($filterStatus), function ($query) use ($filterStatus) {
                if ($filterStatus == "all") {
                    return $query->whereHas('order', function ($query) {
                        $query->where('payment_status', '!=', null);
                    });
                }
                return $query->whereHas('order', function ($query) use ($filterStatus) {
                    $query->where('payment_status', $filterStatus);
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

        return DataTables::of($productPurchaseInfos)
            ->addColumn('order-number', function ($item) {
                $color = (optional($item->order)->status == 5 || optional($item->order)->status == 6) ? 'text-danger' : '';
                return '<span class="'.$color.'">#' . $item->order_number . '</span>';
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
                if (optional($item->order)->payment_status == 0) {
                    return ' <span class="badge bg-soft-warning text-warning">
                                    <span class="legend-indicator bg-warning"></span> ' . trans('Unpaid') . '
                                </span>';
                } else if (optional($item->order)->payment_status == 1) {
                    return '<span class="badge bg-soft-success text-success">
                                    <span class="legend-indicator bg-success"></span> ' . trans('Paid') . '
                                </span>';
                }
            })
            ->addColumn('order-status', function ($item) {
                if ($item->order != null) {
                    $statusBgClass = $item->order->statusBgClass($item->order->status);
                    $statusBgSoftClass = $item->order->statusBgSoftClass($item->order->status);
                    $statusClass = $item->order->statusClass($item->order->status);
                    $status = $item->order->getStatus($item->order->status);
                    return '<span class="badge ' . $statusBgSoftClass . ' ' . $statusClass . '"><span class="legend-indicator ' . $statusBgClass . '"></span> ' . $status . '</span>';
                } else {
                    return '<span class="badge bg-soft-danger text-danger mx-2"><span class="legend-indicator bg-danger"></span>Incomplete</span>';
                }
            })
            ->addColumn('amount', function ($item) {
                return currencyPosition(getAmount($item->total));
            })
            ->addColumn('order-date', function ($item) {
                return dateTime($item->created_at);
            })
            ->addColumn('action', function ($item) {
                $viewUrl = route('user.order.single.view', $item->order_number);
                $paymentUrl = route('product.payment.page', $item->order_number);
                $viewButton = '<a class="btn btn-white btn-sm" href="' . $viewUrl . '">
                        <i class="bi-eye me-1"></i>' . trans("View") . '
                   </a>';
                $paymentButtonGroup = '';
                if ($item->order == null || $item->order->payment_type == 1 && $item->order->payment_status == 0) {
                    $paymentButtonGroup = '<div class="btn-group">
                                   <button type="button" class="btn btn-white btn-icon btn-sm dropdown-toggle dropdown-toggle-empty" id="productsEditDropdown1" data-bs-toggle="dropdown" aria-expanded="false"></button>
                                   <div class="dropdown-menu dropdown-menu-end mt-1" aria-labelledby="productsEditDropdown1">
                                       <a class="dropdown-item" href="' . $paymentUrl . '">
                                           <i class="fa-light fa-money-bill me-1"></i>' . trans("Pay Now") . '
                                       </a>
                                   </div>
                               </div>';
                }
                return '<div class="btn-group" role="group">' . $viewButton . $paymentButtonGroup . '</div>';
            })

            ->rawColumns(['order-number', 'payment-method', 'payment-status','order-status','amount','order-date', 'action'])
            ->make(true);
    }

    public function singleOrderViewPage($order_number)
    {
        $data['orderNumber'] = $order_number;
        $data['productPurchaseInfo'] = ProductPurchaseInfo::with('activities', 'order', 'order.gateway', 'order.activities', 'productPurchaseDetails', 'shippingInformation')
            ->where('order_number', $order_number)->first();

        $user = $data['productPurchaseInfo']->user->id;
        $data['orderCount'] = Order::where('user_id', $user)->count();
        $orderItemCount = 0;
        foreach ($data['productPurchaseInfo']->productPurchaseDetails as $item) {
            $orderItemCount += $item->quantity;
        }
        if ($data['productPurchaseInfo']->order != null){
            $activities =  $data['productPurchaseInfo']->activities->merge($data['productPurchaseInfo']->order->activities);
            $activitiesByDay = $activities->groupBy(function ($activity) {
                return $activity->created_at->format('l, d F, Y');
            })->reverse();
        }
        else{
            $activities =  $data['productPurchaseInfo']->activities;
            $activitiesByDay = $activities->groupBy(function ($activity) {
                return $activity->created_at->format('l, d F, Y');
            })->reverse();
        }
        return view($this->theme . 'user.myOrderList.single_view', $data, compact('orderItemCount','activitiesByDay'));
    }





    //seller order function
    public function sellerOrderList()
    {
        return view($this->theme . 'user.vendorOrder.index');
    }

    public function sellerOrderSearch(Request $request)
    {
        $filterOrderNumber = $request->orderNumber;
        $filterStatus = $request->filterStatus;
        $search = $request->search['value'];
        $filterDate = explode('-', $request->filterDate);
        $startDate = $filterDate[0];
        $endDate = isset($filterDate[1]) ? trim($filterDate[1]) : null;
        $user = Auth::user();

        $productPurchaseInfos = ProductPurchaseInfo::query()
            ->with(['productPurchaseDetails', 'user' => function ($qry)
            {
                $qry->withTrashed();
            }, 'order', 'order.gateway'])
            ->whereHas('productPurchaseDetails', function ($qq) use ($user) {
                return $qq->where('vendor_id', $user->id);
            })
            ->where('order_type', 'ONLINE_STORE')
            ->orderBy('created_at', 'DESC')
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
            ->when(!empty($filterOrderNumber), function ($query) use ($filterOrderNumber) {
                return $query->where('order_number', $filterOrderNumber);
            })
            ->when(isset($filterStatus), function ($query) use ($filterStatus) {
                if ($filterStatus == "all") {
                    return $query->whereHas('order', function ($query) {
                        $query->where('payment_status', '!=', null);
                    });
                }
                return $query->whereHas('order', function ($query) use ($filterStatus) {
                    $query->where('payment_status', $filterStatus);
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

        return DataTables::of($productPurchaseInfos)
            ->addColumn('order-number', function ($item) {
                $color = (optional($item->order)->status == 5 || optional($item->order)->status == 6) ? 'text-danger' : '';
                return '<span class="'.$color.'">#' . $item->order_number . '</span>';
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
                if (optional($item->order)->payment_status == 0) {
                    return ' <span class="badge bg-soft-warning text-warning">
                                    <span class="legend-indicator bg-warning"></span> ' . trans('Unpaid') . '
                                </span>';
                } else if (optional($item->order)->payment_status == 1) {
                    return '<span class="badge bg-soft-success text-success">
                                    <span class="legend-indicator bg-success"></span> ' . trans('Paid') . '
                                </span>';
                }
            })
            ->addColumn('order-status', function ($item) {
                if ($item->order != null) {
                    $statusBgClass = $item->order->statusBgClass($item->order->status);
                    $statusBgSoftClass = $item->order->statusBgSoftClass($item->order->status);
                    $statusClass = $item->order->statusClass($item->order->status);
                    $status = $item->order->getStatus($item->order->status);
                    return '<span class="badge ' . $statusBgSoftClass . ' ' . $statusClass . '"><span class="legend-indicator ' . $statusBgClass . '"></span> ' . $status . '</span>';
                } else {
                    return '<span class="badge bg-soft-danger text-danger mx-2"><span class="legend-indicator bg-danger"></span>Incomplete</span>';
                }
            })
            ->addColumn('amount', function ($item) {
                $totalPrice = 0;
                foreach ($item->productPurchaseDetails as $value){
                    if($value->vendor_id == auth()->id()){
                        $totalPrice += $value->price * $value->quantity;
                    }
                }
                return currencyPosition(getAmount($totalPrice));
            })
            ->addColumn('order-date', function ($item) {
                return dateTime($item->created_at);
            })
            ->addColumn('action', function ($item) {
                $viewUrl = route('user.product.order.single.view', $item->order_number);
                $viewButton = '<a class="btn btn-white btn-sm" href="' . $viewUrl . '">
                        <i class="bi-eye me-1"></i>' . trans("View") . '
                   </a>';

                return '<div class="btn-group" role="group">' . $viewButton . '</div>';
            })
            ->rawColumns(['order-number', 'customer', 'payment-method', 'payment-status','order-status','amount','order-date', 'action'])
            ->make(true);
    }



    public function sellerSingleOrderViewPage($order_number)
    {
        $data['orderNumber'] = $order_number;
        $data['productPurchaseInfo'] = ProductPurchaseInfo::with(['activities', 'order', 'order.gateway', 'order.activities', 'productPurchaseDetails', 'shippingInformation', 'user' => function ($qry) {
            $qry->withTrashed();
        }])
            ->where('order_number', $order_number)->first();

        $data['orderItemCount'] = 0;
        $data['totalPrice'] = 0;
        foreach ($data['productPurchaseInfo']->productPurchaseDetails as $item) {
            if ($item->vendor_id == Auth::id()){
                $data['orderItemCount'] += $item->quantity;
                $data['totalPrice'] += $item->price * $item->quantity;
            }
        }
        if ($data['productPurchaseInfo']->order != null){
            $activities =  $data['productPurchaseInfo']->activities->merge($data['productPurchaseInfo']->order->activities);
            $activitiesByDay = $activities->groupBy(function ($activity) {
                return $activity->created_at->format('l, d F, Y');
            })->reverse();
        }
        else{
            $activities =  $data['productPurchaseInfo']->activities;
            $activitiesByDay = $activities->groupBy(function ($activity) {
                return $activity->created_at->format('l, d F, Y');
            })->reverse();
        }
        $user = $data['productPurchaseInfo']->user_id;
        $orderItemCount = 0;
        foreach ($data['productPurchaseInfo']->productPurchaseDetails as $item) {
            $orderItemCount += $item->quantity;
        }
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
        return view($this->theme . 'user.vendorOrder.single_view', $data, compact('activitiesByDay', 'orderItemCount', 'beforePurchaseInfo'));
    }


    public function userBeforeOrders(Request $request, $userName)
    {
        if ($request->isMethod('post')) {
            $request->session()->put('orderNumbers', $request->orderNumbers);
            return response()->json([
                'redirect_url' => route('user.product.before.orders', $userName)
            ]);
        }
        if ($request->isMethod('get')) {
            $orderNumbers = $request->session()->get('orderNumbers');
            return view($this->theme . 'user.vendorOrder.userPreviousOrderList', compact('userName', 'orderNumbers'));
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
                $url = route('user.product.order.single.view', $item->order_number);
                return '<a class="btn btn-white btn-sm" href="' . $url . '">
                      <i class="bi-eye"></i> ' . trans("View") . '
                    </a>';
            })
            ->rawColumns(['order-number', 'customer', 'payment-method', 'payment-status', 'amount', 'order-date', 'order-status', 'action'])
            ->make(true);
    }




}
