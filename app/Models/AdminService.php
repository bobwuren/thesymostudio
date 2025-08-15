<?php

namespace App\Models;
use HasFactory;


use Illuminate\Database\Eloquent\Model;

class AdminService extends Model
{

    /**
     * Le nom de la table associée au modèle.
     * Laravel le devine automatiquement ('services'), mais c'est bien de le savoir.
     *
     * @var string
     */
    // protected $table = 'services'; // Décommentez si votre nom de table est différent

    /**
     * Les attributs qui sont assignables en masse.
     * C'est la liste des champs que vous autorisez à être remplis depuis un formulaire.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
       
        'description',
        'icon',
    ];

}
