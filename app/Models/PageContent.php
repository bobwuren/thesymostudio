<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class PageContent extends Model
{
            use HasFactory;


    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
            protected $fillable = ['key', 'value'];
            protected $table = 'page_content';
    // ...
}

    /*protected $fillable = [

        'hero_title', 'hero_subtitle', 'hero_button_text',
        'philosophy_title', 'philosophy_description',
        'feature1_title', 'feature1_description',
        'feature2_title', 'feature2_description',
        'feature3_title', 'feature3_description',
        'cta_title', 'cta_subtitle', 'cta_button_text',
        'footer_description', 'footer_email', 'footer_phone', 'footer_address',
    ];*/


