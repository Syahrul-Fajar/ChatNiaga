<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogCategoryDetails extends Model
{
    use HasFactory;
    protected $table = 'blog_category_details';
    protected $guarded = ['id'];

    protected $casts = [
        'details' => 'object'
    ];

    public function category(){
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }
}
