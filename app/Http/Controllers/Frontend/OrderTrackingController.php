<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\ProductPurchaseInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderTrackingController extends Controller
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

    public function orderTracking(Request $request)
    {
        $pageSeo = Page::where('slug', 'order_tracking')->first();
        $pageSeo['breadcrumb_image'] = $pageSeo->breadcrumb_status == 1 ?  getFile($pageSeo->breadcrumb_image_driver, $pageSeo->breadcrumb_image) : null;

        $orderNumber = $request->get('order_number');
        $productPurchaseInfo = null;
        if ($orderNumber) {
            $productPurchaseInfo = ProductPurchaseInfo::where('order_number', $orderNumber)->first();
        }
        return view($this->theme . 'frontend.order_tracking.index', compact('pageSeo', 'productPurchaseInfo'));
    }
}
