<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Coupon;
use App\Models\Gateway;
use App\Models\Page;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\ProductPurchaseDetails;
use App\Models\ProductPurchaseInfo;
use App\Models\ShippingInformation;
use App\Models\User;
use App\Services\FacebookPixelService;
use App\Traits\ApiResponse;
use FacebookAds\Object\ServerSide\Content;
use FacebookAds\Object\ServerSide\CustomData;
use FacebookAds\Object\ServerSide\UserData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CheckoutController extends Controller
{
    use ApiResponse;


    public function getShippingCharges(Request $request)
    {
        $rules =[
            'products_id' => 'required'
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json($this->withError(collect($validator->errors())->collapse()));
        }

        $shippingCharge = 0;
        $tax = 0;
        $vat = 0;

        foreach (json_decode($request->products_id) as $id){
            $product = Product::where('id', $id)->first();
            $shippingCharge += $product->shipping_charge;
            $tax += $product->tax;
            $vat += $product->vat;
        }
        $data = [
            'currencySymbol' => basicControl()->currency_symbol,
            'shipping_charge' => $shippingCharge,
            'tax' => $tax,
            'vat' => $vat,
        ];
        return response()->json($this->withSuccess($data));
    }

    public function checkValidateCoupon(Request $request)
    {
        $rules =[
            'coupon_code' => 'required'
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json($this->withError(collect($validator->errors())->collapse()));
        }

        $existingCoupon = Coupon::where('coupon_code', $request->coupon_code)->first();

        $data = [
          'discount_type' => '0 => Fixed, 1 => Percent',
          'coupon' => $existingCoupon

        ];

        if ($existingCoupon){
            return response()->json($this->withSuccess($data));
        }else{
            return response()->json($this->withError('Invalid Coupon Code.'));
        }
    }

    public function getShippingInformation(Request $request)
    {
        $shippingInformation = ShippingInformation::where('user_id', Auth::id())->get();

        if (!$shippingInformation){
            return response()->json($this->withError('Shipping Information not found.'));
        }
        return response()->json($this->withSuccess($shippingInformation));
    }

    public function updateShippingInformation(Request $request)
    {
        try {
            $rules = [
                'id' => 'required',
                'firstname' => 'required|string|max:25',
                'lastname' => 'required|string|max:25',
                'email' => 'required|email',
                'phone' => 'required',
                'address' => 'required|string|max:200',
                'state' => 'required',
                'zipCode' => 'required|numeric',
            ];
            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return response()->json($this->withError(collect($validator->errors())->collapse()));
            }

            $shippingInformation = ShippingInformation::find($request->id);
            if (!$shippingInformation){
                return response()->json($this->withError('Shipping Information not found.'));
            }
            $shippingInformation->firstname = $request->firstname;
            $shippingInformation->lastname = $request->lastname;
            $shippingInformation->email = $request->email;
            $shippingInformation->phone = $request->phone;
            $shippingInformation->address = $request->address;
            $shippingInformation->state = $request->state;
            $shippingInformation->zipCode = $request->zipCode;
            $shippingInformation->save();
            return response()->json($this->withSuccess('Information Updated Successfully'));
        }catch (\Exception $exception){
            return response()->json($this->withError('Something Went Wrong.'));
        }
    }

    public function storeShippingDetails(Request $request)
    {
        $viewer_ip = $request->ip();
        $browserInfo = json_decode(json_encode(getIpInfo($viewer_ip)), true);
        $country = '';
        $country_iso_code = '';
        if (isset($browserInfo['country']) && is_array($browserInfo['country']) && count($browserInfo['country']) > 0) {
            $country = $browserInfo['country'][0];
        }
        if (isset($browserInfo['code']) && is_array($browserInfo['code']) && count($browserInfo['code']) > 0) {
            $country_iso_code = strtolower($browserInfo['code'][0]);
        }

        $fbc = $_COOKIE["_fbc"] ?? null;
        $fbp = $_COOKIE["_fbp"] ?? null;
        $email = auth()->user()->email ?? "";
        $phone = auth()->user()->phone ?? "";
        $eventId = substr($fbc, -8);
        $eventName = 'AddPaymentInfo';
        if (isset($fbc) && isset($fbp)) {
            $userData = (new UserData())
                ->setEmails(array($email))
                ->setPhones(array($phone))
                ->setClientIpAddress($_SERVER['REMOTE_ADDR'])
                ->setClientUserAgent($_SERVER['HTTP_USER_AGENT'])
                ->setFbc($fbc)
                ->setFbp($fbp);
            $totalPrice = 0;
            $totalQuantity = 0;
            $contents = [];
            foreach (json_decode($request->cartItems) as $item) {
                $contents[] = (new Content())
                    ->setProductId($item->attributes->product_id)
                    ->setQuantity($item->quantity)
                    ->setItemPrice($item->price);
                $totalPrice += (double) $item->price * (int) $item->quantity;
                $totalQuantity += (int) $item->quantity;
            }

            $customData = (new CustomData())
                ->setCurrency(basicControl()->base_currency)
                ->setValue($totalPrice)
                ->setContents($contents)
                ->setNumItems($totalQuantity);

            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
            $current_url = $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            FacebookPixelService::eventTrigger($userData, $customData, $eventId, $eventName, $current_url);
        }

        $cartItemData = array();
        foreach (json_decode($request->cartItems) as $key => $item){
            $product = Product::with('media', 'variants_price')->where('id', $item->id)->first();

            $variantData = ProductPrice::where('product_id', $item->id)
                ->whereJsonContains('variants', $item->variants)->first();

            $img = null;
            foreach (optional($product->media)->image as $img){
                $img = getFile(optional($product->media)->image_driver, $img);
                break;
            }
            $cartItem = [
                'id' => $product->id,
                'name' => $product->title,
                'price' => $variantData->price,
                'quantity' => $item->quantity,
                'attributes' => [
                    'variants' => $variantData->variants,
                    'image' => $img,
                    'vendor_id' => [
                        ['vendor_id' => $product->vendor_id],
                    ],
                    'product_id' => $product->id,
                ],
                'conditions' => [],
            ];
            $cartItemData[$product->id] = $cartItem;
        }

        DB::beginTransaction();
        try {
            //decrease purchase product qty
            foreach ($cartItemData as $item){
                $itemId = $item['id'];
                $itemVariants = $item['attributes']['variants'];
                $data = ProductPrice::where('product_id', $itemId)
                    ->whereJsonContains('variants', $itemVariants)->first();
                if (!$data){
                    return response()->json($this->withError('Product Prices not found.'));
                }
                $itemQty = (int) $item['quantity'];
                $data->qty = $data->qty - $itemQty;
                $data->update();
            }

            if (!empty($request->chooseAddress)){
                $shipping_information_id = $request->chooseAddress;
            }else{
                $rules = [
                    'firstname' => 'required|string|max:25',
                    'lastname' => 'required|string|max:25',
                    'email' => 'required|email',
                    'phone' => 'required',
                    'address' => 'required|string|max:200',
                    'state' => 'required',
                    'zipCode' => 'required|numeric',
                ];
                $validator = Validator::make($request->all(), $rules);
                if ($validator->fails()) {
                    return response()->json($this->withError(collect($validator->errors())->collapse()));
                }
                $shippingInformation = ShippingInformation::create([
                    'user_id' => Auth::id(),
                    'firstname' => $request->firstname,
                    'lastname' => $request->lastname,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'address' => $request->address,
                    'state' => $request->state,
                    'zipCode' => $request->zipCode,
                ]);
                $shipping_information_id = $shippingInformation->id;
            }

            $productPurchaseInfo =  ProductPurchaseInfo::create([
                'user_id' => Auth::id(),
                'sub_total' => $request->subtotal_amount,
                'total' => $request->total_amount,
                'shipping_charge' => $request->shipping_charge,
                'tax' => $request->tax ?? 0,
                'vat' => $request->vat ?? 0,
                'discount' => $request->discount ?? 0,
                'country_name' => $country,
                'country_iso_code' => $country_iso_code,
                'ip_address' => $viewer_ip,
                'shipping_information_id' => $shipping_information_id,
            ]);

            $activity = new Activity();
            $activity->status = 7; //7 => order created
            $activity->note = config('activity')[7];
            $productPurchaseInfo->activities()->save($activity);

            foreach (collect($cartItemData)->values() as $item){
                $itemId = $item['id'];
                $variants = $item['attributes']['variants'];
                $variantData = ProductPrice::where('product_id', $itemId)
                    ->whereJsonContains('variants', $variants)->select('id')->first();

                ProductPurchaseDetails::create([
                    'product_purchase_infos_id' => $productPurchaseInfo->id,
                    'variants_id' => $variantData->id,
                    'vendor_id' => $item['attributes']['vendor_id'][0]['vendor_id'],
                    'product_id' => $itemId,
                    'product_name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'variants' => $variants,
                    'image' => $item['attributes']['image'],
                ]);

                //add balance to vendor account
                $cartItemCount = count(collect($cartItemData)->values());
                $discount = $productPurchaseInfo->discount;
                $vendorWiseDiscountValue = round(($discount / $cartItemCount),2);
                $vendorId = $item['attributes']['vendor_id'][0]['vendor_id'];
                $vendorData = User::where('id', $vendorId)->select('id','balance')->first();
                $itemPrice = (double) $item['price'];
                $itemQuantity = (double) $item['quantity'];
                $vendorData->balance += $itemPrice * $itemQuantity - $vendorWiseDiscountValue;
                $vendorData->update();
            }
            $redirectUrl = route('product.payment.page', $productPurchaseInfo->order_number);
            $data = [
                'message' => 'Information taken now make a payment',
                'redirect_url' => $redirectUrl,
            ];
            DB::commit();
            return response()->json($this->withSuccess($data));
        }catch (\Exception $e){
            DB::rollBack();
            return response()->json($this->withError(collect($e->getMessage())));
        }

    }

    public function productPaymentPage($order_number)
    {
        try {
            $user = Auth::user();
            $productPurchaseInfo = ProductPurchaseInfo::with('order')
                ->where('user_id', $user->id)
                ->where('order_number', $order_number)
                ->first();

            if(!$productPurchaseInfo){
                return response()->json($this->withError('Product purchase data not found'));
            }

            $formatedProductPurchaseInfo = [
                'id' => $productPurchaseInfo->id,
                'user_id' => $productPurchaseInfo->user_id,
                'order_number' => $productPurchaseInfo->order_number,
                'sub_total' => $productPurchaseInfo->sub_total,
                'total' => $productPurchaseInfo->total,
                'shipping_information_id' => $productPurchaseInfo->shipping_information_id,
                'shipping_charge' => $productPurchaseInfo->shipping_charge,
                'order' => $productPurchaseInfo->order,
                'status' => $productPurchaseInfo->status,
                'statusLabel' => '0 => Unpaid, 1 => Paid',
            ];

            $data = [
                'productPurchaseInfo' => $formatedProductPurchaseInfo,
            ];

            if ($productPurchaseInfo->order == null || optional($productPurchaseInfo->order)->payment_type == 1 && optional($productPurchaseInfo->order)->payment_status == 0){
                return response()->json($this->withSuccess($data));
            }else{
                return response()->json($this->withError('You are already done your Payment'));
            }
        }catch (\Exception $e){
            return response()->json($this->withError(collect($e->getMessage())));
        }
    }

    public function orderConfirmationPage($product_purchase_info_id)
    {
        try {
            $productPurchaseInfo = ProductPurchaseInfo::with('order', 'productPurchaseDetails',  'shippingInformation')
                ->where('id', $product_purchase_info_id)
                ->first();
            if (!$productPurchaseInfo){
                return response()->json($this->withError('Product purchase data not found'));
            }

            $formatedProductPurchaseInfo = [
                'id' => $productPurchaseInfo->id,
                'user_id' => $productPurchaseInfo->user_id,
                'order_number' => $productPurchaseInfo->order_number,
                'sub_total' => currencyPosition($productPurchaseInfo->sub_total),
                'total' => currencyPosition($productPurchaseInfo->total),
                'created_at' => dateTime($productPurchaseInfo->created_at),
                'order' => [
                    'id' => $productPurchaseInfo->order->id,
                    'payment_type' => ($productPurchaseInfo->order->payment_type == 0 ) ? __('Cash On Delivery') : __('Payment with '.optional(optional($productPurchaseInfo->order)->gateway)->name),
                    'payment_status' => ($productPurchaseInfo->order->payment_status == 0 ) ? 'Unpaid' : 'Paid',
                    'gateway_id' => $productPurchaseInfo->order->gateway_id,
                ],
                'productPurchaseDetails' => collect($productPurchaseInfo->productPurchaseDetails)->map(function ($productPurchaseDetail) {
                    return [
                        'id' => $productPurchaseDetail->id,
                        'product_name' => $productPurchaseDetail->product_name,
                        'price' => currencyPosition($productPurchaseDetail->price),
                        'quantity' => $productPurchaseDetail->quantity,
                        'image' => $productPurchaseDetail->image,
                    ];
                }),
                'shipping_information' => [
                    'id' => $productPurchaseInfo->shippingInformation->id,
                    'firstname' => $productPurchaseInfo->shippingInformation->firstname,
                    'lastname' => $productPurchaseInfo->shippingInformation->lastname,
                    'email' => $productPurchaseInfo->shippingInformation->email,
                    'phone' => $productPurchaseInfo->shippingInformation->phone,
                    'address' => $productPurchaseInfo->shippingInformation->address,
                    'state' => $productPurchaseInfo->shippingInformation->state,
                    'zipCode' => $productPurchaseInfo->shippingInformation->zipCode,
                ],
            ];

            $data = [
                'productPurchaseInfo' => $formatedProductPurchaseInfo,
            ];
            return response()->json($this->withSuccess($data));
        }catch (\Exception $e){
            return response()->json($this->withError(collect($e->getMessage())));
        }
    }

    public function appConfig()
    {
        $successUrl = [
            '0' => route('success'),
            '1' => route('order.confirmation'),
        ];
        $failedUrl = route('failed');

        $data = [
            'successUrl' => $successUrl,
            'failedUrl' => $failedUrl,
        ];
        return response()->json($this->withSuccess($data));

    }

}
