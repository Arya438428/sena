<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BerandaContent extends Model
{
    protected $table = 'beranda_contents';

    protected $fillable = [
        'section_name',
        'text_content',
        'image_path',
        'order',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}