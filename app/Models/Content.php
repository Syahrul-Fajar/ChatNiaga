<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Artisan;

class Content extends Model
{
    use HasFactory;

    public $fillable = ['name', 'type', 'media'];

    public $casts = ['media' => "object"];

    public function contentDetails()
    {
        return $this->hasMany(ContentDetails::class, 'content_id', 'id');
    }

    protected static function boot()
    {
        parent::boot();
        static::saved(function () {
            Artisan::call('optimize:clear');
        });
    }

}
