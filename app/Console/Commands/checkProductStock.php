<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;
use App\Traits\Notify;

class checkProductStock extends Command
{
    use Notify;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check-product-stock';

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
        $products  =  Product::with(['vendor','variants_price'=>function($query){
            $query->where('qty', '<=', 5);
        }])
            ->whereHas('variants_price', function ($query) {
            $query->where('qty', '<=', 5);
        })->get();

        foreach ($products as $product){
            foreach ($product->variants_price as $price){
                $message = [
                    'product_name' => $product->title,
                    'qty' => $price->qty,
                    'variants_name' => $price->variants_name,
                ];
                $action = [
                    "link" => route("user.products.edit", ['slug' => $product->slug, 'id' => $product->id]),
                    "icon" => "fas fa-money-bill-alt text-white"
                ];
                $this->userPushNotification($product->vendor, 'LOW_QUANTITY_NOTIFICATION',$message, $action);
                $this->userFirebasePushNotification($product->vendor,'LOW_QUANTITY_NOTIFICATION',$message, "#");
                $this->sendMailSms($product->vendor,'LOW_QUANTITY_NOTIFICATION',$message);
            }
        }
    }
}
