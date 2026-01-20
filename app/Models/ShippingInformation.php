<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingInformation extends Model
{
    use HasFactory;
    protected $table = 'shipping_information';
    protected $guarded = ['id'];

    public function ProductPurchaseInfo()
    {
        return $this->hasOne(ProductPurchaseInfo::class, 'shipping_information_id');
    }
}
