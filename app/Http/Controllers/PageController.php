<?php

namespace App\Http\Controllers;

use App\Models\Image;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about');
    }

    public function services()
    {
        return view('pages.services');
    }

    public function portfolio()
    {
        return view('pages.portfolio');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function galerie()
    {
        // $images = Image::with('user','path')->latest()->get();


            $images = Image::with('user')->latest()->get(); // Récupère toutes les images avec l'utilisateur



        return view('pages.galerie', compact('images'));
    }
}
