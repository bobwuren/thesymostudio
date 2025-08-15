<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory;

    // Colonnes modifiables en masse
    protected $fillable = [
        'title',       // titre du projet
        'description', // description du projet
        'image',       // chemin ou nom de l'image associée
        // ajoute ici d'autres colonnes si nécessaire
    ];

    // Si tu souhaites personnaliser le nom de la table (optionnel)
    // protected $table = 'projects';

    // Exemple de relation (facultative) si un projet appartient à un utilisateur
    // public function user()
    // {
    //     return $this->belongsTo(User::class);
    // }
}
