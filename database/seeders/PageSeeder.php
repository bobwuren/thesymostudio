<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          Page::create(['title' => 'Page d\'Accueil', 'slug' => 'accueil', 'content' => []]);
        Page::create(['title' => 'À Propos', 'slug' => 'a-propos', 'content' => []]);
        Page::create(['title' => 'Contact', 'slug' => 'contact', 'content' => []]);
        Page::create(['title' => 'Services', 'slug' => 'services', 'content' => []]);
        Page::create(['title' => 'Réalisations', 'slug' => 'realisations', 'content' => []]);
        Page::create(['title' => 'Galerie', 'slug' => 'galerie', 'content' => []]);
   
    }
}
