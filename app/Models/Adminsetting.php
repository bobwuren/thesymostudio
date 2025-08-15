<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AdminSetting extends Model
{
        use HasFactory;

    protected $fillable = [
        
        'primary_color',
    'background_color',
    'text_color',
    'website_title',
    'logo',
    'favicon',
    'hero_title',
    'hero_subtitle',
    'hero_background',

    ];
}
