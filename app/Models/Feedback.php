<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Feedback extends My_Model
{
    use HasFactory;

    protected $table = 'feedbacks';

    protected $fillable = [
        'feed1_img',
        'feed1_name',
        'feed1_subtitle',
        'feed1_description',
        'feed2_img',
        'feed2_name',
        'feed2_subtitle',
        'feed2_description',
        'feed3_img',
        'feed3_name',
        'feed3_subtitle',
        'feed3_description',
        'feed4_img',
        'feed4_name',
        'feed4_subtitle',
        'feed4_description',
        'video1_img',
        'video1_link',
        'video2_img',
        'video2_link',
    ];

    protected $appends = [
        'feed1_img_path',
        'feed2_img_path',
        'feed3_img_path',
        'feed4_img_path',
        'video1_img_path',
        'video2_img_path',
    ];

    public function getFeed1ImgPathAttribute()
    {
        return !empty($this->feed1_img)
            ? asset_url('storage/' . $this->feed1_img)
            : default_img();
    }

    public function getFeed2ImgPathAttribute()
    {
        return !empty($this->feed2_img)
            ? asset_url('storage/' . $this->feed2_img)
            : default_img();
    }

    public function getFeed3ImgPathAttribute()
    {
        return !empty($this->feed3_img)
            ? asset_url('storage/' . $this->feed3_img)
            : default_img();
    }

    public function getFeed4ImgPathAttribute()
    {
        return !empty($this->feed4_img)
            ? asset_url('storage/' . $this->feed4_img)
            : default_img();
    }

    public function getVideo1ImgPathAttribute()
    {
        return !empty($this->video1_img)
            ? asset_url('storage/' . $this->video1_img)
            : default_img();
    }

    public function getVideo2ImgPathAttribute()
    {
        return !empty($this->video2_img)
            ? asset_url('storage/' . $this->video2_img)
            : default_img();
    }
}
