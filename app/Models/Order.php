<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $table = "orders";
    protected $guarded = ['id'];

    public function gateway()
    {
        return $this->belongsTo(Gateway::class);
    }
    public function productPurchaseInfo()
    {
        return $this->belongsTo(ProductPurchaseInfo::class);
    }

    public function transactional()
    {
        return $this->morphOne(Transaction::class, 'transactional');
    }

    public function statusClass($status)
    {
        return [
          '0' => 'text-warning',
          '1' => 'text-secondary',
          '2' => 'text-info',
          '3' => 'text-primary',
          '4' => 'text-success',
          '5' => 'text-danger',
          '6' => 'text-danger',
        ][$status ?? 0];
    }

    public static function getStatus($status)
    {
        return [
            '0' => 'Pending',
            '1' => 'Confirmed',
            '2' => 'On Shipping',
            '3' => 'Shipped',
            '4' => 'Completed',
            '5' => 'Canceled',
            '6' => 'Returned',
        ][$status ?? 0];
    }

    public function statusBgClass($status)
    {
        return [
            '0' => 'bg-warning',
            '1' => 'bg-secondary',
            '2' => 'bg-info',
            '3' => 'bg-primary',
            '4' => 'bg-success',
            '5' => 'bg-danger',
            '6' => 'bg-danger',
        ][$status ?? 0];
    }
    public function statusBgSoftClass($status)
    {
        return [
            '0' => 'bg-soft-warning',
            '1' => 'bg-soft-secondary',
            '2' => 'bg-soft-info',
            '3' => 'bg-soft-primary',
            '4' => 'bg-soft-success',
            '5' => 'bg-soft-danger',
            '6' => 'bg-soft-danger',
        ][$status ?? 0];
    }

    public function activities()
    {
        return $this->morphMany(Activity::class, 'activityable');
    }
}
