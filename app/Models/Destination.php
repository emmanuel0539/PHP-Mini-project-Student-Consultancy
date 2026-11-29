<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image',
        'status'
    ];

    protected $appends = [
        'image_path'
    ];

    public function getImagePathAttribute()
    {
        return $this->image ? url('/public/storage/' . $this->image) : default_img();
    }
}
