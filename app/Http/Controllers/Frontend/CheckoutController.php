<?php

namespace App\Http\Controllers\Frontend;

use App\Helpers\UserSystemInfo;
use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\BillingInformation;
use App\Models\Coupon;
use App\Models\Gateway;
use App\Models\Language;
use App\Models\Order;
use App\Models\Page;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\ProductPurchaseDetails;
use App\Models\ProductPurchaseInfo;
use App\Models\ShippingInformation;
use App\Models\User;
use App\Services\FacebookPixelService;
use App\Traits\Notify;
use FacebookAds\Object\ServerSide\Content;
use FacebookAds\Object\ServerSide\CustomData;
use FacebookAds\Object\ServerSide\UserData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use function Laravel\Prompts\error;

class CheckoutController extends Controller
{
    use Notify;

    public function __construct()
    {
        try {
            $connection = DB::connection()->getPdo();
            $this->theme = template();
        } catch (\Exception $exception) {
            \Cache::forget('ConfigureSetting');

            die("Unable to establish a connection to the database. Please check your connection settings and try again later");
        }
    }


    public function index(Request $request)
    {
        $cartItems = \Cart::getContent();
        $fbc = $_COOKIE["_fbc"] ?? null;
        $fbp = $_COOKIE["_fbp"] ?? null;
        $email = auth()->user()->email ?? "";
        $phone = auth()->user()->phone ?? "";
        $eventId = substr($fbc, -8);
        $eventName = 'InitiateCheckout';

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
            foreach (json_decode($cartItems) as $item) {
                $contents[] = (new Content())
                    ->setProductId($item->id)
                    ->setQuantity($item->quantity)
                    ->setItemPrice($item->price);

                $totalPrice += $item->price * $item->quantity;
                $totalQuantity += $item->quantity;
            }

            $customData = (new CustomData())
                ->setCurrency('BDT')
                ->setValue($totalPrice)
                ->setContents($contents)
                ->setNumItems($totalQuantity);
            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
            $current_url = $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            FacebookPixelService::eventTrigger($userData, $customData, $eventId, $eventName, $current_url);
        }

        $pageSeo = Page::where('slug', 'checkout')->first();
        $pageSeo['breadcrumb_image'] = $pageSeo->breadcrumb_status == 1 ?  getFile($pageSeo->breadcrumb_image_driver, $pageSeo->breadcrumb_image) : null;

        $data['user'] = Auth::user();
        $data['gateways'] = Gateway::where('status', 1)->get();

        $data['SubTotalPrice'] = \Cart::getSubTotal();
        $data['productPurchaseInfoWithShipping'] = ProductPurchaseInfo::with('shippingInformation')
                                                        ->whereHas('shippingInformation')
                                                        ->where('user_id', Auth::id())
                                                        ->where('order_type', 'ONLINE_STORE')
                                                        ->select('shipping_information_id')
                                                        ->get()
                                                        ->unique('shipping_information_id');

        if ($cartItems->isEmpty()){
            return redirect()->route('products')->with('warning', 'Cart Item is Empty');
        }else{
            return view($this->theme . 'frontend.checkout.details', $data, compact('cartItems', 'pageSeo'));
        }
    }

    public function checkValidateCoupon(Request $request)
    {
        $couponCode = $request->input('coupon_code');
        $existingCoupon = Coupon::where('coupon_code', $couponCode)->first();
        return $existingCoupon;
    }

    public function getShippingCharges(Request $request)
    {
        $shippingCharge = 0;
        $tax = 0;
        $vat = 0;
        if (!empty($request->productsId)) {
            foreach ($request->productsId as $id){
                $product = Product::where('id', $id)->first();
                if ($product) {
                    $shippingCharge += $product->shipping_charge;
                    $tax += $product->tax;
                    $vat += $product->vat;
                }
            }
        }
        return response()->json([
            'shipping_charge' => $shippingCharge,
            'tax' => $tax,
            'vat' => $vat,
        ]);
    }

    public function storeShippingDetails(Request $request)
    {
        $this->requestValidate($request);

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
                    ->setProductId($item->id)
                    ->setQuantity($item->quantity)
                    ->setItemPrice($item->price);
                $totalPrice += $item->price * $item->quantity;
                $totalQuantity += $item->quantity;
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

        DB::beginTransaction();
        try {
            $cartItems = collect(json_decode($request->cartItems));

            //decrease purchase product qty
            foreach ($cartItems as $item){
                $data = ProductPrice::where('id', $item->id)
                    ->whereJsonContains('variants', $item->attributes->variants)->first();
                $data->qty = $data->qty - $item->quantity;
                $data->update();
            }

            if (Auth::check()) {
                $shippingInformation = $this->createShippingInformation($request);
                $billingInformation = $this->createBillingInformation($request, $shippingInformation);
            }else{
                if ($request->create_account){
                    $createdUser = $this->createNewUser($request);
                    Auth::login($createdUser);
                }
                $shippingInformation = $this->createShippingInformation($request, true);
                $billingInformation = $this->createBillingInformation($request, $shippingInformation, true);
            }
            $productPurchaseInfo =  ProductPurchaseInfo::create([
                'user_id' => Auth::id() ?? null,
                'sub_total' => $request->subtotal_amount,
                'shipping_charge' => $request->shipping_charge,
                'tax' => $request->tax,
                'vat' => $request->vat,
                'discount' => $request->discount,
                'total' => $request->total_amount,
                'country_name' => $country,
                'country_iso_code' => $country_iso_code,
                'ip_address' => $viewer_ip,
                'shipping_information_id' => $shippingInformation->id,
                'billing_information_id' => $billingInformation->id,
            ]);

            $this->logActivity($productPurchaseInfo, 7); // 7 => order created
            $this->processCartItems($cartItems, $productPurchaseInfo);

        $trackingRoute = route("order_tracking");
        $subjectOrderCreated = basicControl()->site_title . " | Your Order has been created.";
        if ($request->create_account) {
            $newUser = Auth::user();
            $profileRoute = route("user.profile");
            $message = [
                'username' => $newUser->username,
                'email' => $newUser->email,
                'password' => $request->password,
            ];
            $params = [
                'message' => '<a href="' . $profileRoute . '?email=' . $newUser->email . '" target="_blank">Click To Update profile</a>'
            ];
            $subject = basicControl()->site_title . " | Your Account has been created while placing an order.";

            $this->sendMailSms($newUser, 'ADD_NEW_USER', $params, $subject, $message);
        } elseif (Auth::check() && !$request->create_account) {
            $user = Auth::user();
            $message = [
                'username' => $user->username,
                'order_number' => $productPurchaseInfo->order_number,
            ];
            $action = [
                "image" => getFile($user->image_driver, $user->image),
                "link" => $trackingRoute,
            ];
            $params = [
                'message' => '<a href="' . $trackingRoute . '?email=' . $user->email . '" target="_blank">Track your Order</a>'
            ];

            $this->userPushNotification($user, 'ORDER_INFO_SEND_TO_USER', $message, $action);
            $this->userFirebasePushNotification($user, 'ORDER_INFO_SEND_TO_USER', $message, '#');
            $this->sendMailSms($user, 'ORDER_INFO_SEND_TO_USER', $params, $subjectOrderCreated, $message);
        } else {
            $user = $request->billing_address_same_as_shipping_address ? $request->shipping_address : $request->billing_address;
            $user['language_id'] = Language::where('default_status', 1)->first()->id;

            $message = [
                'username' => $user['firstname'] . ' ' . $user['lastname'],
                'order_number' => $productPurchaseInfo->order_number,
            ];
            $params = [
                'message' => '<a href="' . $trackingRoute . '?email=' . $user['email'] . '" target="_blank">Track your Order</a>'
            ];
            $this->mail((object) $user, 'ORDER_INFO_SEND_TO_GUEST_USER', $params, $subjectOrderCreated, $message);
        }

            \Cart::clear();
            DB::commit();
            return redirect()->route('product.payment.page', $productPurchaseInfo->order_number)->with('success', 'Information taken now make a payment');
        }catch (\Exception $e){
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function getShippingInformation(Request $request)
    {
        $shippingInformation = ShippingInformation::findOrFail($request->shippingInformationId);
        return $shippingInformation;
    }
    public function updateShippingInformation(Request $request)
    {
        try {
            $requestData = html_entity_decode($request->data);
            parse_str($requestData, $requestDataArray);

            $shippingInformation = ShippingInformation::findOrFail($requestDataArray['id']);
            $shippingInformation->firstname = $requestDataArray['firstname'];
            $shippingInformation->lastname = $requestDataArray['lastname'];
            $shippingInformation->email = $requestDataArray['email'];
            $shippingInformation->phone = $requestDataArray['phone'];
            $shippingInformation->address = $requestDataArray['address'];
            $shippingInformation->state = $requestDataArray['state'];
            $shippingInformation->zipCode = $requestDataArray['zipCode'];
            $shippingInformation->save();
            return response()->json(['message' => "Information Updated Successfully", 'updatedShippingInfo' => $shippingInformation]);
        }catch (\Exception $e){
            return response()->json(['message' => $e->getMessage()]);
        }
    }

    public function productPaymentPage($order_number)
    {
        $pageSeo = Page::where('slug', 'checkout')->first();
        $pageSeo['breadcrumb_image'] = $pageSeo->breadcrumb_status == 1 ?  getFile($pageSeo->breadcrumb_image_driver, $pageSeo->breadcrumb_image) : null;

        $user = Auth::user();
        $productPurchaseInfo = ProductPurchaseInfo::with('order')
            ->where('order_number', $order_number)
            ->first();
        $gateways = Gateway::where('status', 1)->get();

        if ($productPurchaseInfo->order == null || optional($productPurchaseInfo->order)->payment_type == 1 && optional($productPurchaseInfo->order)->payment_status == 0){
            return view($this->theme . 'frontend.checkout.payment_page', compact('user', 'productPurchaseInfo', 'gateways', 'pageSeo'));
        }else{
            return redirect()->back()->with('success', 'You are already done your Payment');
        }
    }

    public function orderConfirmationPage($product_purchase_info_id = null)
    {
        $pageSeo = Page::where('slug', 'order-confirmation')->first();
        $pageSeo['breadcrumb_image'] = $pageSeo->breadcrumb_status == 1 ?  getFile($pageSeo->breadcrumb_image_driver, $pageSeo->breadcrumb_image) : null;

        $data['productPurchaseInfo'] = ProductPurchaseInfo::with('order', 'productPurchaseDetails',  'shippingInformation')->where('id', $product_purchase_info_id)->first();
        return view($this->theme . 'user.orderCornfirmPage', $data, compact('pageSeo'));
    }

    private function createNewUser($request)
    {
        $address = $request->billing_address_same_as_shipping_address ? $request->shipping_address : $request->billing_address;

        $baseUsername = strtolower($address['firstname']) . '.' . strtolower($address['lastname']);
        $username = $baseUsername;
        $counter = 1;
        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . $counter;
            $counter++;
        }

        $user = User::create([
            'firstname' => $address['firstname'],
            'lastname' => $address['lastname'],
            'username' => $username,
            'email' => $address['email'],
            'phone' => $address['phone'],
            'state' => $address['state'],
            'zip_code' => $address['zipCode'],
            'address_one' => $address['address'],
            'password' => Hash::make($request->password),
            'email_verification' => 1,
            'sms_verification' => 1,
        ]);
        return $user;
    }

    private function createShippingInformation($request, $isGuest = false)
    {
        if (Auth::check() && $request->chooseAddress) {
            return ShippingInformation::findOrFail($request->chooseAddress);
        }

        $shippingAddress = $isGuest ? $request->shipping_address : $request->new_shipping_address;

        return ShippingInformation::create([
            'user_id' => Auth::check() ? Auth::id() : null,
            'firstname' => $shippingAddress['firstname'],
            'lastname' => $shippingAddress['lastname'],
            'email' => $shippingAddress['email'],
            'phone' => $shippingAddress['phone'],
            'address' => $shippingAddress['address'],
            'state' => $shippingAddress['state'],
            'zipCode' => $shippingAddress['zipCode'],
        ]);
    }

    private function createBillingInformation($request, $shippingInformation, $isGuest = false)
    {
        if (Auth::check() && $request->chooseAddress && $request->billing_address_same_as_shipping_address) {
            $billingAddress = $shippingInformation;
        }else{
            $billingAddress = $request->billing_address_same_as_shipping_address
                ? ($isGuest ? $request->shipping_address : $request->new_shipping_address)
                : $request->billing_address;
        }

        return BillingInformation::create([
            'user_id' => Auth::check() ? Auth::id() : null,
            'firstname' => $billingAddress['firstname'],
            'lastname' => $billingAddress['lastname'],
            'email' => $billingAddress['email'],
            'phone' => $billingAddress['phone'],
            'address' => $billingAddress['address'],
            'state' => $billingAddress['state'],
            'zipCode' => $billingAddress['zipCode'],
        ]);
    }

    private function logActivity($productPurchaseInfo, $status)
    {
        $activity = new Activity();
        $activity->status = $status;
        $activity->note = config('activity')[$status];
        $productPurchaseInfo->activities()->save($activity);
    }

    private function processCartItems($cartItems, $productPurchaseInfo)
    {
        $cartItemCount = $cartItems->count();
        $discount = $productPurchaseInfo['discount'];
        $vendorWiseDiscountValue = round($discount / $cartItemCount, 2);

        foreach ($cartItems as $item) {
            // Create product purchase details
            ProductPurchaseDetails::create([
                'product_purchase_infos_id' => $productPurchaseInfo->id,
                'variants_id' => $item->id,
                'vendor_id' => $item->attributes->vendor_id[0]->vendor_id,
                'product_id' => $item->attributes->product_id,
                'product_name' => $item->name,
                'price' => $item->price,
                'quantity' => $item->quantity,
                'variants' => $item->attributes->variants,
                'image' => $item->attributes->image,
            ]);

            // Update vendor balance
            $vendorData = User::find($item->attributes->vendor_id[0]->vendor_id);
            if ($vendorData) {
                $vendorData->balance += ($item->price * $item->quantity) - $vendorWiseDiscountValue;
                $vendorData->update();
            }
        }
    }


    private function requestValidate ($request)
    {
        $commonBillingAddressRules = [
            'billing_address.firstname' => 'required_without:billing_address_same_as_shipping_address|string|max:100',
            'billing_address.lastname' => 'required_without:billing_address_same_as_shipping_address|string|max:100',
            'billing_address.email' => 'required_without:billing_address_same_as_shipping_address|email|max:100',
            'billing_address.phone' => 'required_without:billing_address_same_as_shipping_address|numeric',
            'billing_address.state' => 'required_without:billing_address_same_as_shipping_address|string|max:100',
            'billing_address.zipCode' => 'required_without:billing_address_same_as_shipping_address|numeric',
            'billing_address.address' => 'required_without:billing_address_same_as_shipping_address|string|max:500',
        ];

        if (Auth::check()) {
            $rules = [
                'new_shipping_address.firstname' => 'required_without:chooseAddress|string|max:100',
                'new_shipping_address.lastname' => 'required_without:chooseAddress|string|max:100',
                'new_shipping_address.email' => 'required_without:chooseAddress|email|max:100',
                'new_shipping_address.phone' => 'required_without:chooseAddress|numeric',
                'new_shipping_address.state' => 'required_without:chooseAddress|string|max:100',
                'new_shipping_address.zipCode' => 'required_without:chooseAddress|numeric',
                'new_shipping_address.address' => 'required_without:chooseAddress|string|max:500',
            ];
        } else {
            $rules = [
                'shipping_address.firstname' => 'required|string|max:100',
                'shipping_address.lastname' => 'required|string|max:100',
                'shipping_address.email' => 'required|email|max:100',
                'shipping_address.phone' => 'required|numeric',
                'shipping_address.state' => 'required|string|max:100',
                'shipping_address.zipCode' => 'required|numeric',
                'shipping_address.address' => 'required|string|max:500',
                'password' => 'required_if:create_account,1|nullable|string|min:8|confirmed',
            ];
        }

        $rules = array_merge($rules, $commonBillingAddressRules);

        $messages = [
            'shipping_address.firstname.required' => 'Please enter your first name.',
            'shipping_address.lastname.required' => 'Please enter your last name.',
            'shipping_address.email.required' => 'Please provide a valid email address.',
            'shipping_address.email.email' => 'Your email address must be in a valid format.',
            'shipping_address.phone.required' => 'Please provide your phone number.',
            'shipping_address.phone.numeric' => 'Your phone number must be numeric.',
            'shipping_address.state.required' => 'Please provide your state.',
            'shipping_address.zipCode.required' => 'Please provide your zip code.',
            'shipping_address.zipCode.numeric' => 'Your zip code must be numeric.',
            'shipping_address.address.required' => 'Please provide your address.',

            'new_shipping_address.firstname.required_without' => 'Please enter your new shipping first name.',
            'new_shipping_address.lastname.required_without' => 'Please enter your new shipping last name.',
            'new_shipping_address.email.required_without' => 'Please provide a valid email address for your new shipping.',
            'new_shipping_address.email.email' => 'Your new shipping email must be in a valid format.',
            'new_shipping_address.phone.required_without' => 'Please provide your new shipping phone number.',
            'new_shipping_address.phone.numeric' => 'Your new shipping phone number must be numeric.',
            'new_shipping_address.state.required_without' => 'Please provide your new shipping state.',
            'new_shipping_address.zipCode.required_without' => 'Please provide your new shipping zip code.',
            'new_shipping_address.zipCode.numeric' => 'Your new shipping zip code must be numeric.',
            'new_shipping_address.address.required_without' => 'Please provide your new shipping address.',

            'billing_address.firstname.required_without' => 'Please enter your billing first name.',
            'billing_address.lastname.required_without' => 'Please enter your billing last name.',
            'billing_address.email.required_without' => 'Please provide a valid email address for billing.',
            'billing_address.email.email' => 'Your billing email must be in a valid format.',
            'billing_address.phone.required_without' => 'Please provide your billing phone number.',
            'billing_address.phone.numeric' => 'Your billing phone number must be numeric.',
            'billing_address.state.required_without' => 'Please provide your billing state.',
            'billing_address.zipCode.required_without' => 'Please provide your billing zip code.',
            'billing_address.zipCode.numeric' => 'Your billing zip code must be numeric.',
            'billing_address.address.required_without' => 'Please provide your billing address.',

            'password.required_if' => 'Please provide a password if you want to create an account.',
            'password.min' => 'Your password must be at least :min characters long.',
            'password.confirmed' => 'The password confirmation does not match.',
        ];

        $request->validate($rules, $messages);

    }


}
