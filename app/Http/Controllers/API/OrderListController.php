<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\ProductPurchaseInfo;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderListController extends Controller
{
    use ApiResponse;
    public function orderList()
    {
        try {
            $user = Auth::user();
            $productPurchaseInfos = ProductPurchaseInfo::with(['order', 'order.gateway', 'productPurchaseDetails'])
                ->where('user_id', Auth::id())
                ->whereHas('order')
                ->latest()
                ->paginate(basicControl()->paginate);

            if ($productPurchaseInfos->isEmpty()) {
                return response()->json($this->withError('Product purchase info not found'));
            }

            $formatedProductPurchaseInfos = $productPurchaseInfos->getCollection()->map(function ($item) {
                $paymentType = optional($item->order)->payment_type == 1 ? optional(optional($item->order)->gateway)->name : 'Cash on Delivery';
                $payment_status = optional($item->order)->payment_status == 1 ? 'Paid' : 'Unpaid';
                $order_status = [
                    0 => 'Pending',
                    1 => 'Processing',
                    2 => 'On Shipping',
                    3 => 'Shipped',
                    4 => 'Completed',
                    5 => 'Canceled',
                    6 => 'Returned'
                ][$item->order->status];

                if (optional($item->order)->gateway != null) {
                    $formatedGatway = [
                        'id' => optional($item->order)->gateway->id,
                        'name' => optional($item->order)->gateway->name,
                        'image' => getFile(optional(optional($item->order)->gateway)->driver, optional(optional($item->order)->gateway)->image),
                    ];
                }

                $foramtedOrderData = [
                    'id' => optional($item->order)->id,
                    'product_purchase_info_id' => optional($item->order)->product_purchase_info_id,
                    'total_amount' => currencyPosition(optional($item->order)->total_amount),
                    'payment_type' => $paymentType,
                    'payment_status' => $payment_status,
                    'order_status' => $order_status,
                    'gateway_id' => optional($item->order)->gateway_id,
                    'gateway' => $formatedGatway ?? null,
                ];

                $formattedProductPurchaseDetails = array();
                foreach ($item->productPurchaseDetails as $detail) {
                    $formattedProductPurchaseDetails[] = [
                        'id' => $detail->id,
                        'product_purchase_infos_id' => $detail->product_purchase_infos_id,
                        'variants_id' => $detail->variants_id,
                        'product_id' => $detail->product_id,
                        'product_name' => $detail->product_name,
                        'price' => $detail->price,
                        'quantity' => $detail->quantity,
                        'variants' => $detail->variants,
                        'image' => $detail->image,
                    ];
                }

                return [
                    'id' => $item->id,
                    'user_id' => $item->user_id,
                    'order_number' => $item->order_number,
                    'order' => $foramtedOrderData,
                    'product_purchase_details' => $formattedProductPurchaseDetails
                ];
            });

            return response()->json($this->withSuccess($formatedProductPurchaseInfos));
        }catch (\Exception $e){
            return response()->json($this->withError($e->getMessage()));
        }
    }

    public function orderDetails($order_number)
    {
        try {
            $productPurchaseInfoData = ProductPurchaseInfo::with('productPurchaseDetails','shippingInformation', 'order', 'order.gateway')
                ->where('order_number', $order_number)
                ->first();
            if (!$productPurchaseInfoData) {
                return response()->json($this->withError('Product purchase info not found'));
            }

            $paymentType = $productPurchaseInfoData->order->payment_type == 1 ? $productPurchaseInfoData->order->gateway->name : 'Cash on Delivery';
            $payment_status = $productPurchaseInfoData->order->payment_status == 1 ? 'Paid' : 'Unpaid';
            $order_status = [
                0 => 'Pending',
                1 => 'Processing',
                2 => 'On Shipping',
                3 => 'Shipped',
                4 => 'Completed',
                5 => 'Canceled',
                6 => 'Returned'
            ][$productPurchaseInfoData->order->status];

            $formattedProductPurchaseDetails = $productPurchaseInfoData->productPurchaseDetails->map(function ($detail) {
                return [
                    'id' => $detail->id,
                    'product_name' => $detail->product_name,
                    'price' => currencyPosition($detail->price),
                    'quantity' => $detail->quantity,
                    'variants' => $detail->variants,
                    'image' => $detail->image,
                ];
            });

            if ($productPurchaseInfoData->order->gateway != null) {
                $formatedGatway = [
                    'id' => $productPurchaseInfoData->order->gateway->id,
                    'name' => $productPurchaseInfoData->order->gateway->name,
                    'image' => getFile($productPurchaseInfoData->order->gateway->driver, $productPurchaseInfoData->order->gateway->image),
                ];
            }

            $formatedProductPurchaseInfoData = [
                'id' => $productPurchaseInfoData->id,
                'order_number' => $productPurchaseInfoData->order_number,
                'order_date' => dateTime($productPurchaseInfoData->created_at),
                'total' => currencyPosition($productPurchaseInfoData->total),
                'productPurchaseDetails' => $formattedProductPurchaseDetails,
                'shippingInformation' => [
                    'id' => $productPurchaseInfoData->shippingInformation->id,
                    'firstname' => $productPurchaseInfoData->shippingInformation->firstname,
                    'lastname' => $productPurchaseInfoData->shippingInformation->lastname,
                    'email' => $productPurchaseInfoData->shippingInformation->email,
                    'phone' => $productPurchaseInfoData->shippingInformation->phone,
                    'address' => $productPurchaseInfoData->shippingInformation->address,
                    'state' => $productPurchaseInfoData->shippingInformation->state,
                    'zipCode' => $productPurchaseInfoData->shippingInformation->zipCode,
                ],
                'order' => [
                    'id' => $productPurchaseInfoData->order->id,
                    'payment_type' => $paymentType,
                    'payment_status' => $payment_status,
                    'order_status' => $order_status,
                    'status_level' => $productPurchaseInfoData->order->status,
                    'gateway' => $formatedGatway ?? null,
                ],
            ];
            $data['productPurchaseInfo'] = $formatedProductPurchaseInfoData;
            return response()->json($this->withSuccess($data));
        }catch (\Exception $e){
            return response()->json($this->withError($e->getMessage()));
        }
    }


    public function sellerOrderList()
    {
        try {
            $productPurchaseInfos = ProductPurchaseInfo::with(['productPurchaseDetails', 'order', 'order.gateway'])
                ->whereHas('productPurchaseDetails', function ($qq) {
                    return $qq->where('vendor_id', Auth::user()->id);
                })
                ->orderByDesc('created_at')
                ->paginate(basicControl()->paginate);
            if ($productPurchaseInfos->isEmpty()) {
                return response()->json($this->withError('Product purchase info not found'));
            }

            $formattedProductPurchaseInfos = $productPurchaseInfos->getCollection()->map(function ($item) {
                $paymentType = $item->order->payment_type == 1 ? $item->order->gateway->name : 'Cash on Delivery';
                $payment_status = $item->order->payment_status == 1 ? 'Paid' : 'Unpaid';
                $order_status = [
                    0 => 'Pending',
                    1 => 'Processing',
                    2 => 'On Shipping',
                    3 => 'Shipped',
                    4 => 'Completed',
                    5 => 'Canceled',
                    6 => 'Returned'
                ][$item->order->status];

                if ($item->order->gateway != null) {
                    $formatedGatway = [
                        'id' => $item->order->gateway->id,
                        'name' => $item->order->gateway->name,
                        'image' => getFile($item->order->gateway->driver, $item->order->gateway->image),
                    ];
                }

                $formatedData = [
                    'id' => $item->id,
                    'user_id' => $item->user_id,
                    'order_number' => $item->order_number,
                    'order_date' => dateTime($item->created_at),
                    'total' => currencyPosition($item->total),
                    'order' => [
                        'id' => $item->order->id,
                        'payment_type' => $paymentType,
                        'payment_status' => $payment_status,
                        'order_status' => $order_status,
                        'gateway' => $formatedGatway ?? null,
                        'gateway_comment' => ' null => Cash on Delivery,  !null => Online Payment',
                    ],
                ];
                return $formatedData;
            });

            $productPurchaseInfos->setCollection($formattedProductPurchaseInfos);
            return response()->json($this->withSuccess($productPurchaseInfos));
        }catch (\Exception $e){
            return response()->json($this->withError($e->getMessage()));
        }
    }

    public function sellerOrderDetails($order_number)
    {
        try {
            $productPurchaseInfoData = ProductPurchaseInfo::with('productPurchaseDetails','shippingInformation', 'order', 'order.gateway')
                ->where('order_number', $order_number)
                ->first();
            if (!$productPurchaseInfoData) {
                return response()->json($this->withError('Product purchase info not found'));
            }

            $paymentType = $productPurchaseInfoData->order->payment_type == 1 ? $productPurchaseInfoData->order->gateway->name : 'Cash on Delivery';
            $payment_status = $productPurchaseInfoData->order->payment_status == 1 ? 'Paid' : 'Unpaid';
            $order_status = [
                0 => 'Pending',
                1 => 'Processing',
                2 => 'On Shipping',
                3 => 'Shipped',
                4 => 'Completed',
                5 => 'Canceled',
                6 => 'Returned'
            ][$productPurchaseInfoData->order->status];

            $formattedProductPurchaseDetails = $productPurchaseInfoData->productPurchaseDetails->map(function ($detail) {
                return [
                    'id' => $detail->id,
                    'product_name' => $detail->product_name,
                    'price' => currencyPosition($detail->price),
                    'quantity' => $detail->quantity,
                    'variants' => $detail->variants,
                    'image' => $detail->image,
                ];
            });

            if ($productPurchaseInfoData->order->gateway != null) {
                $formatedGatway = [
                    'id' => $productPurchaseInfoData->order->gateway->id,
                    'name' => $productPurchaseInfoData->order->gateway->name,
                    'image' => getFile($productPurchaseInfoData->order->gateway->driver, $productPurchaseInfoData->order->gateway->image),
                ];
            }

            $formatedProductPurchaseInfoData = [
                'id' => $productPurchaseInfoData->id,
                'order_number' => $productPurchaseInfoData->order_number,
                'order_date' => dateTime($productPurchaseInfoData->created_at),
                'total' => currencyPosition($productPurchaseInfoData->total),
                'productPurchaseDetails' => $formattedProductPurchaseDetails,
                'shippingInformation' => [
                    'id' => $productPurchaseInfoData->shippingInformation->id,
                    'firstname' => $productPurchaseInfoData->shippingInformation->firstname,
                    'lastname' => $productPurchaseInfoData->shippingInformation->lastname,
                    'email' => $productPurchaseInfoData->shippingInformation->email,
                    'phone' => $productPurchaseInfoData->shippingInformation->phone,
                    'address' => $productPurchaseInfoData->shippingInformation->address,
                    'state' => $productPurchaseInfoData->shippingInformation->state,
                    'zipCode' => $productPurchaseInfoData->shippingInformation->zipCode,
                ],
                'order' => [
                    'id' => $productPurchaseInfoData->order->id,
                    'payment_type' => $paymentType,
                    'payment_status' => $payment_status,
                    'order_status' => $order_status,
                    'status_level' => $productPurchaseInfoData->order->status,
                    'gateway' => $formatedGatway ?? null,
                ],
            ];
            $data['productPurchaseInfo'] = $formatedProductPurchaseInfoData;
            return response()->json($this->withSuccess($data));
        }catch (\Exception $e){
            return response()->json($this->withError($e->getMessage()));
        }
    }


    public function orderTracking($order_number)
    {
        try {
            $productPurchaseInfoData = ProductPurchaseInfo::with('productPurchaseDetails','shippingInformation', 'order', 'order.gateway')
                ->where('order_number', $order_number)
                ->first();
            if (!$productPurchaseInfoData) {
                return response()->json($this->withError('Product purchase info not found'));
            }

            if ($productPurchaseInfoData->order == null) {
                return response()->json($this->withError('Order is Incompleted'));
            }

            $paymentType = $productPurchaseInfoData->order != null && $productPurchaseInfoData->order->payment_type == 1 ? $productPurchaseInfoData->order->gateway->name : ($productPurchaseInfoData->order != null && $productPurchaseInfoData->order->payment_type == 0 ? 'Cash on Delivery' : 'Incomplete');
            $payment_status = $productPurchaseInfoData->order != null && $productPurchaseInfoData->order->payment_status == 1 ? 'Paid' : 'Unpaid';
            $order_status = isset($productPurchaseInfoData->order)
                ? [
                0 => 'Pending',
                1 => 'Processing',
                2 => 'On Shipping',
                3 => 'Shipped',
                4 => 'Completed',
                5 => 'Canceled',
                6 => 'Returned'
            ][$productPurchaseInfoData->order->status]
            : 'Incompleted';

            $formattedProductPurchaseDetails = $productPurchaseInfoData->productPurchaseDetails->map(function ($detail) {
                return [
                    'id' => $detail->id,
                    'product_name' => $detail->product_name,
                    'price' => currencyPosition($detail->price),
                    'quantity' => $detail->quantity,
                    'variants' => $detail->variants,
                    'image' => $detail->image,
                ];
            });


            if ($productPurchaseInfoData->order != null && $productPurchaseInfoData->order->gateway != null) {
                $formatedGatway = [
                    'id' => $productPurchaseInfoData->order->gateway->id,
                    'name' => $productPurchaseInfoData->order->gateway->name,
                    'image' => getFile($productPurchaseInfoData->order->gateway->driver, $productPurchaseInfoData->order->gateway->image),
                ];
            }


            $formatedProductPurchaseInfoData = [
                'id' => $productPurchaseInfoData->id,
                'order_number' => $productPurchaseInfoData->order_number,
                'shipping_charge' => $productPurchaseInfoData->shipping_charge,
                'tax' => $productPurchaseInfoData->tax,
                'vat' => $productPurchaseInfoData->vat,
                'discount' => $productPurchaseInfoData->discount,
                'total' => currencyPosition($productPurchaseInfoData->total),
                'order_date' => dateTime($productPurchaseInfoData->created_at),
                'productPurchaseDetails' => $formattedProductPurchaseDetails,
                'shippingInformation' => [
                    'id' => $productPurchaseInfoData->shippingInformation->id,
                    'firstname' => $productPurchaseInfoData->shippingInformation->firstname,
                    'lastname' => $productPurchaseInfoData->shippingInformation->lastname,
                    'email' => $productPurchaseInfoData->shippingInformation->email,
                    'phone' => $productPurchaseInfoData->shippingInformation->phone,
                    'address' => $productPurchaseInfoData->shippingInformation->address,
                    'state' => $productPurchaseInfoData->shippingInformation->state,
                    'zipCode' => $productPurchaseInfoData->shippingInformation->zipCode,
                ],
                'order' => [
                    'id' => $productPurchaseInfoData->order->id,
                    'payment_type' => $paymentType,
                    'payment_status' => $payment_status,
                    'order_status' => $order_status,
                    'gateway' => $formatedGatway ?? null,
                ],
            ];
            $data['productPurchaseInfo'] = $formatedProductPurchaseInfoData;
            return response()->json($this->withSuccess($data));
        }catch (\Exception $e){
            return response()->json($this->withError($e->getMessage()));
        }
    }


}
