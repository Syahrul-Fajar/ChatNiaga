<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductPurchaseDetails extends Model
{
    use HasFactory;
    protected $table = "product_purchase_details";
    protected $casts = [
        'variants' => 'object',
    ];
    protected $guarded = ['id'];

    public function productPurchaseInfo()
    {
        return $this->belongsTo(ProductPurchaseInfo::class, 'product_purchase_infos_id');
    }

    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_id')->select(['id', 'firstname', 'lastname', 'username','email','phone_code','phone','image_driver','image']);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }


}
