<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitorFeedback extends Model
{
    use HasFactory;

    protected $table = 'visitor_feedback';

    protected $fillable = [
        'name',
        'country',
        'university',
        'course',
        'image',
        'message',
        'rating',
        'status'
    ];

    protected $appends = [
        'image_path'
    ];

    public function getImagePathAttribute()
    {
        return $this->image
            ? url('/public/storage/' . $this->image)
            : default_img();
    }
}
