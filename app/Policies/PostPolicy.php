<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    /**
     * Détermine si l'utilisateur peut voir n'importe quel post.
     */
    public function viewAny(User $user): bool
    {
        return true; // Tous les utilisateurs peuvent voir la liste
    }

    /**
     * Détermine si l'utilisateur peut voir un post spécifique.
     */
    public function view(?User $user, Post $post): bool
    {
        return true; // Article visible publiquement
    }

    /**
     * Détermine si l'utilisateur peut créer un post.
     */
    public function create(User $user): bool
    {
        return true; // Tous les utilisateurs connectés peuvent créer
    }

    /**
     * Détermine si l'utilisateur peut mettre à jour un post.
     */
    public function update(User $user, Post $post): bool
    {
        return $user->id === $post->user_id; // Seulement l'auteur peut modifier
    }

    /**
     * Détermine si l'utilisateur peut supprimer un post.
     */
    public function delete(User $user, Post $post): bool
    {
        return $user->id === $post->user_id; // Seulement l'auteur peut supprimer
    }

    /**
     * Optionnel – Non utilisé : Restaurer un post supprimé
     */
    public function restore(User $user, Post $post): bool
    {
        return false;
    }

    /**
     * Optionnel – Non utilisé : Supprimer définitivement un post
     */
    public function forceDelete(User $user, Post $post): bool
    {
        return false;
    }
}
