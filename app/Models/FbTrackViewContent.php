<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FbTrackViewContent extends Model
{
    use HasFactory;
    protected $table = 'fb_track_view_contents';
    protected $guarded = ['id'];
}
