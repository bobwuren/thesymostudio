<?php

namespace App\Models;

 use HasFactory;
use Illuminate\Database\Eloquent\Model;

class Realisation extends Model
{


    protected $fillable = [
        'title',
        'description',
        'image',
        'category',
            'url', 
    ];
}
