<?php

namespace App\Models;

use App\Models\Subcategory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name'];
    protected $table ="product_categories";



    public function subcategories()
    {
        return $this->hasMany(Subcategory::class,'category_id');
    }
    public function activeSubcategories()
    {
        return $this->hasMany(Subcategory::class,'category_id')->where('status',1);
    }

    public function product()
    {
        return $this->hasMany(Product::class,'category_id')->where('status',1);
    }


}
