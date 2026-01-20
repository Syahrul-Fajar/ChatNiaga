<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductMedia extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = "product_media";

    protected $guarded = ['id'];

    protected $casts = [
        'image' => 'object'
    ];

    protected $appends = ['formated_image'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function getFormatedImageAttribute()
    {
        return getFile($this->image_driver, $this->image[0]);
    }
}
