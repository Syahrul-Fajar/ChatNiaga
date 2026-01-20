<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BillingInformation extends Model
{
    use HasFactory;
    protected $table = 'billing_information';
    protected $guarded = ['id'];


    public function ProductPurchaseInfo()
    {
        return $this->hasOne(ProductPurchaseInfo::class, 'billing_information_id');
    }
}
