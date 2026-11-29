<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeSlider extends Model
{
    protected $fillable = [
        'image',
        'subtitle',
        'heading',
        'para1',
        'para2',
        'button_text',
        'button_link',
        'status',
    ];

    public function getImagePathAttribute()
    {
        return $this->image ? url('/public/storage/' . $this->image) : default_img();
    }
}
