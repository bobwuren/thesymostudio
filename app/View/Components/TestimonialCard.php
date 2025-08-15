<?php

namespace App\View\Components;

use Illuminate\View\Component;

class TestimonialCard extends Component
{
    public string $name;
    public string $content;
    public ?string $photo;

    /**
     * Crée une nouvelle instance du composant.
     */
    public function __construct(string $name, string $content, string $photo = null)
    {
        $this->name = $name;
        $this->content = $content;
        $this->photo = $photo;
    }

    /**
     * Rendu de la vue du composant.
     */
    public function render()
    {
        return view('components.testimonial-card');
    }
}
