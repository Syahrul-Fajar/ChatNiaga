<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Subcategory;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubcategoryDetail extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];


    protected $table = "product_subcategory_details";

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class, 'subcategory_id');
    }
}
