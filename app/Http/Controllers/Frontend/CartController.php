<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Services\FacebookPixelService;
use FacebookAds\Object\ServerSide\CustomData;
use FacebookAds\Object\ServerSide\UserData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{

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


    public function cartList()
    {
        $pageSeo = Page::where('slug', 'cart-list')->first();
        $pageSeo['breadcrumb_image'] = $pageSeo->breadcrumb_status == 1 ?  getFile($pageSeo->breadcrumb_image_driver, $pageSeo->breadcrumb_image) : null;
        $cartItems = \Cart::getContent();

        if (\Cart::getTotalQuantity() > 0){
            $basic = basicControl();
            return view($this->theme.'frontend.cart.list', compact('cartItems', 'basic', 'pageSeo'));
        }else{
            return redirect()->route('products')->with('warning', 'Your shopping cart is empty.');
        }
    }


    public function addToCart(Request $request)
    {
        $fbc = $_COOKIE["_fbc"] ?? null;
        $fbp = $_COOKIE["_fbp"] ?? null;
        $email = auth()->user()->email ?? "";
        $phone = auth()->user()->phone ?? "";
        $eventId = substr($fbc, -8);
        $eventName = 'AddToCart';

        if (isset($fbc) && isset($fbp)) {
            $userData = (new UserData())
                ->setEmails(array($email))
                ->setPhones(array($phone))
                ->setClientIpAddress($_SERVER['REMOTE_ADDR'])
                ->setClientUserAgent($_SERVER['HTTP_USER_AGENT'])
                ->setFbc($fbc)
                ->setFbp($fbp);

            $product = Product::where('id', $request->id)->first();
            $customData = (new CustomData())
                ->setValue($product->price)
                ->setContentIds([$product->id])
                ->setContentName($product->title)
                ->setContentCategory(optional($product->category)->name)
                ->setCurrency(basicControl()->base_currency);

            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
            $current_url = $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            FacebookPixelService::eventTrigger($userData, $customData, $eventId, $eventName, $current_url);
        }

        $vendor_id = Product::where('id', $request->id)->select('vendor_id')->get();
        $variant = ProductPrice::where('product_id', $request->id)
            ->whereJsonContains('variants', json_decode($request->variants))
            ->select('id','price')
            ->first();

        $cartItem = [
            'id' => $variant->id,
            'name' => $request->name,
            'price' => $variant->price,
            'quantity' => $request->quantity,
            'attributes' => [
                'variants' => json_decode($request->variants),
                'image' => getFile($request->driver, $request->image),
                'vendor_id' => $vendor_id,
                'product_id' => $request->id,
                ],
        ];

        \Cart::add($cartItem);
        $totalCartItem = \Cart::getContent();
        $totalQuantity = \Cart::getTotalQuantity();
        $SubTotalPrice = \Cart::getSubTotal();
        $totalPrice = \Cart::getTotal();
        return response()->json(['message' => "Added to Cart Successfully!",
            "totalCartItem" => $totalCartItem,"totalQuantity" => $totalQuantity, "subTotalPrice" => $SubTotalPrice, "totalPrice" => $totalPrice]);
    }

    public function getCartData(Request $request)
    {
        $totalCartItem = \Cart::getContent();
        $SubTotalPrice = \Cart::getSubTotal();
        return response()->json(["totalCartItem" => $totalCartItem, "subTotalPrice" => $SubTotalPrice]);
    }

    public function updateCart(Request $request)
    {
        \Cart::update($request->item_id, array(
            'quantity' => array(
                'relative' => false,
                'value' => $request->new_quantity
            ),
        ));

        $totalCartItem = \Cart::getContent();
        $totalQuantity = \Cart::getTotalQuantity();
        $totalPrice = \Cart::getTotal();

        return response()->json(['message' => "Cart Updated Successfully!",
            "totalCartItem" => $totalCartItem, "totalQuantity" => $totalQuantity, "totalPrice" => $totalPrice]);
    }

    public function removeCart(Request $request)
    {
        \Cart::remove($request->itemId);
        $totalQuantity = \Cart::getTotalQuantity();
        $totalCartItem = \Cart::getContent();
        $SubTotalPrice = \Cart::getSubTotal();
        $totalPrice = \Cart::getTotal();
        return response()->json(['message' => "Cart Item Deleted Successfully!",
            "totalCartItem" => $totalCartItem, "totalQuantity"=>$totalQuantity, "subTotalPrice" => $SubTotalPrice, "totalPrice" => $totalPrice]);
    }

    public function clearAllCart()
    {
        \Cart::clear();
        return response()->json(['message' => "All cart item Deleted Successfully!"]);
    }



}
