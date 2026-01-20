<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogCategory extends Model
{
    use HasFactory;
    protected $table = 'blog_categories';

    public $fillable = ['name', 'slug'];

    public function language()
    {
        return $this->hasMany(Language::class, 'foreign_key', 'local_key');
    }

    public function details()
    {
        return $this->hasOne(BlogCategoryDetails::class);
    }

    public function blog()
    {
        return $this->hasMany(Blog::class, 'category_id');
    }
}
