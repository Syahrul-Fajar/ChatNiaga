<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ProductPurchaseDetails;
use App\Models\ProductPurchaseInfo;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnalyticsController extends Controller
{
    public function __construct()
    {
        $this->theme = template();
    }

    public function index()
    {

        $productPurchaseDetails = ProductPurchaseDetails::with('productPurchaseInfo')
            ->selectRaw('SUM(price * quantity) as total_earned, COUNT(DISTINCT product_purchase_infos_id) as total_orders')
            ->where('vendor_id', Auth::id())
            ->first();

        $total_earned = $productPurchaseDetails->total_earned ?? 0;
        $total_orders = $productPurchaseDetails->total_orders ?? 0;
        $average_total_earned = $total_orders > 0 ? $total_earned / $total_orders : 0;

        $data = [
            'total_earned' => $total_earned,
            'total_orders' => $total_orders,
            'average_total_earned' => $average_total_earned,
        ];

        return view($this->theme . 'user.analytics.index', $data);
    }



    public  function averageOrderValue()
    {
        $todayAverageOrders = ProductPurchaseInfo::with('productPurchaseDetails.vendor', 'order')
            ->whereHas('productPurchaseDetails.vendor', function ($query){
                $query->where('vendor_id', Auth::id());
            })
            ->whereHas('order', function ($query){
                $query->where('payment_status', 1);
            })
            ->selectRaw('HOUR(created_at) as hour, AVG(total) as average')
            ->whereDate('created_at', Carbon::today())
            ->groupBy('hour')
            ->pluck('average', 'hour')
            ->toArray();

        $yesterdayAverageOrders = ProductPurchaseInfo::with('productPurchaseDetails.vendor', 'order')
            ->whereHas('productPurchaseDetails.vendor', function ($query){
                $query->where('vendor_id', Auth::id());
            })
            ->whereHas('order', function ($query){
                $query->where('payment_status', 1);
            })
            ->selectRaw('HOUR(created_at) as hour, AVG(total) as average')
            ->whereDate('created_at', Carbon::yesterday())
            ->groupBy('hour')
            ->pluck('average', 'hour')
            ->toArray();

        $labels = $this->getFormattedHours();
        $todayOrdersAverageByHour = [];
        $yesterdayOrdersAverageByHour = [];

        foreach ($labels as $hourLabel) {
            $hour = Carbon::createFromFormat('ga', $hourLabel)->format('G');
            $todayOrdersAverageByHour[] = $todayAverageOrders[$hour] ?? 0;
            $yesterdayOrdersAverageByHour[] = $yesterdayAverageOrders[$hour] ?? 0;
        }

        return response()->json([
            'labels' => $labels,
            'dataSet1' => $todayOrdersAverageByHour,
            'dataSet2' => $yesterdayOrdersAverageByHour,
        ]);
    }



    private function getFormattedHours()
    {
        $formattedHours = [];
        for ($hour = 0; $hour < 24; $hour++) {
            $formattedHours[] = Carbon::createFromTime($hour, 0)->format('ga');
        }

        return $formattedHours;
    }




}
