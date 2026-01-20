<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\{ ProductMedia, Subcategory, Variant };

class Product extends Model
{
    use HasFactory, SoftDeletes;
    protected $table ="products";

    protected $guarded = ['id'];

    protected $casts = [
        'meta_keywords' => 'array'
    ];
    protected $appends = ['title_compact','product_discount_going'];


    public function getTitleCompactAttribute()
    {
        return \Str::limit($this->title,28,'');
    }

    public function getProductDiscountGoingAttribute()
    {
        // Ensure that compare_price and price are not null and are numeric
        $comparePrice = $this->compare_price ?? 0; // Default to 0 if null
        $price = $this->price ?? 0; // Default to 0 if null

        if ($comparePrice > 0) {
            return round((($comparePrice - $price) / $comparePrice) * 100);
        }

        // Return 0% if compare_price is 0 or null
        return 0;
    }

    public function media()
    {
        return $this->hasOne(ProductMedia::class, 'product_id');
    }
    public function price()
    {
        return $this->hasMany(ProductPrice::class, 'product_id')->whereNull('variants');
    }
    public function variants_price()
    {
        return $this->hasMany(ProductPrice::class, 'product_id');
    }

    public function attribute()
    {
        return $this->hasMany(Attribute::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_id')->select(['id', 'firstname', 'lastname', 'username']);
    }




}
