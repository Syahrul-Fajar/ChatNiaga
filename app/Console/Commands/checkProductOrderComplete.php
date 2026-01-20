<?php

namespace App\Console\Commands;

use App\Models\ProductPurchaseInfo;
use Illuminate\Console\Command;
use App\Traits\Notify;

class checkProductOrderComplete extends Command
{
    use Notify;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check-product-order-complete';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $productPurchaseInfos  =  ProductPurchaseInfo::with('user')->where('status',0)->get();
        foreach ($productPurchaseInfos as $productPurchaseInfo){
                $message = [
                    'order_number' => '#'.$productPurchaseInfo->order_number,
                    'total' => currencyPosition($productPurchaseInfo->total),
                ];
                $action = [
                    "link" => route("user.order.list"),
                    "icon" => "fas fa-money-bill-alt text-white"
                ];
                $this->userPushNotification($productPurchaseInfo->user, 'UNPAID_ORDER_NOTIFICATION',$message, $action);
                $this->userFirebasePushNotification($productPurchaseInfo->user,'UNPAID_ORDER_NOTIFICATION',$message, "#");
                $this->sendMailSms($productPurchaseInfo->user,'UNPAID_ORDER_NOTIFICATION',$message);
        }
    }
}
