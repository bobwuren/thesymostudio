<?php

namespace App\Http\Controllers;

<<<<<<< HEAD
use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function dashboard()
    {
        return view('dashboard');
    }

    // Correction du nom de méthode (idex -> index)
    public function indexImages()
    {
        $images = Image::with('user')
                    ->latest()
                    ->paginate(10);

        return view('images.index', compact('images'));
    }

    public function galerie() // Correction du nom de méthode (galeri -> galerie)
    {
        $images = Image::with('user')
                    ->latest()
                    ->paginate(12); // Augmenté à 12 images par page pour mieux correspondre au design

        return view('pages.galerie', compact('images'));
    }
=======
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('dashboard');
    }
>>>>>>> secondaire/marco
}
