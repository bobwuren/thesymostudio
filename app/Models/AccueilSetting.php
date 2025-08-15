<?php

namespace App\Models;
    use HasFactory;

use Illuminate\Database\Eloquent\Model;

class AccueilSetting extends Model
{


    /**
     * Les attributs qui sont assignables en masse.
     * C'est la "liste blanche" des colonnes que vous pouvez modifier depuis votre contrôleur.
     *
     * @var array
     */
    protected $fillable = [
        'hero_title',
        'hero_subtitle',
        'hero_background_image',
        'about_title',
        'about_description',
        'hero_logo',
                'about_background_image', 
    ];
}
