<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ProductPurchaseInfo extends Model
{
    use HasFactory;

    protected $table = "product_purchase_infos";

    protected $guarded = ['id'];


    public function order()
    {
        return $this->hasOne(Order::class, 'product_purchase_info_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }

    public function shippingInformation()
    {
        return $this->belongsTo(ShippingInformation::class);
    }
    public function billingInformation()
    {
        return $this->belongsTo(BillingInformation::class);
    }

    public function productPurchaseDetails()
    {
        return $this->hasMany(ProductPurchaseDetails::class, 'product_purchase_infos_id');
    }

    public function activities()
    {
        return $this->morphMany(Activity::class, 'activityable');
    }

    public function PeekUpOrder()
    {
        return $this->hasOne(PeekUpOrder::class, 'product_purchase_infos_id');
    }


    public static function boot(): void
    {
        parent::boot();
        static::creating(function (ProductPurchaseInfo $productPurchaseInfo) {
            if (empty($productPurchaseInfo->order_number)) {
                $productPurchaseInfo->order_number = self::generateOrderNumber();
            }
        });
    }

    public static function generateOrderNumber()
    {
        return DB::transaction(function () {
            // Lock the last order to prevent race conditions
            $lastOrder = self::lockForUpdate()->orderBy('id', 'desc')->first();

            if ($lastOrder && isset($lastOrder->order_number)) {
                $lastOrderNumber = (int)filter_var($lastOrder->order_number, FILTER_SANITIZE_NUMBER_INT);
                $newOrderNumber = $lastOrderNumber + 1;
            } else {
                $newOrderNumber = strRandomNum(10);
            }

            // Check again to ensure the new trx_id doesn't already exist (extra safety)
            while (self::where('order_number', 'O'.$newOrderNumber)->exists()) {
                $newOrderNumber = (int)$newOrderNumber + 1;
            }
            return 'O' . $newOrderNumber;
        });
    }

}
