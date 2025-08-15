<?php

namespace App\View\Components;

use Illuminate\View\Component;

class PostCard extends Component
{
    public $post;

    /**
     * Crée une nouvelle instance du composant.
     */
    public function __construct($post)
    {
        $this->post = $post;
    }

    /**
     * Rendu de la vue du composant.
     */
    public function render()
    {
        return view('components.post-card');
    }
}
