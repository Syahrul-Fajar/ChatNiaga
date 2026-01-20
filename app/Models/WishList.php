<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WishList extends Model
{
    use HasFactory;
    protected $table ="wish_lists";
    protected $guarded = ['id'];
    public function getUser(){
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function getProduct(){
        return $this->belongsTo(Product::class, 'product_id', 'id')->with('media');
    }

}
