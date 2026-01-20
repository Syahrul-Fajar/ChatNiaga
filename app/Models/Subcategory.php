<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subcategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    protected $table ="product_subcategories";

    protected $casts = ['meta_keywords' => 'array'];

    public function details()
    {
        return $this->hasOne(SubcategoryDetail::class, 'subcategory_id');
    }
    public function products()
    {
        return $this->hasMany(Product::class, 'subcategory_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

}
