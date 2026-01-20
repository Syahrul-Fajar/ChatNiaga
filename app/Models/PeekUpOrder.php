<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeekUpOrder extends Model
{
    use HasFactory;
    protected $table = 'peek_up_orders';
    protected  $fillable = ['product_purchase_infos_id','delivery_man_id'];


    public function productPurchaseInfo()
    {
        return $this->belongsTo(ProductPurchaseInfo::class,'product_purchase_infos_id');
    }


}
