<?php

namespace App\Http\Controllers;

<<<<<<< HEAD
use App\Models\Image;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
=======
>>>>>>> secondaire/marco
use Illuminate\Http\Request;

class PageController extends Controller
{
<<<<<<< HEAD
    public function about()
    {
        return view('pages.about');
    }

=======
    // Affiche la page Services
>>>>>>> secondaire/marco
    public function services()
    {
        return view('pages.services');
    }

<<<<<<< HEAD
    public function portfolio()
    {
        return view('pages.portfolio');
    }

=======
    // Affiche la page Réalisations
    public function realisations()
    {
        return view('pages.realisations');
    }

    // Affiche la page Contact
>>>>>>> secondaire/marco
    public function contact()
    {
        return view('pages.contact');
    }

<<<<<<< HEAD
    public function galerie()
    {
        // $images = Image::with('user','path')->latest()->get();


            $images = Image::with('user')->latest()->get(); // Récupère toutes les images avec l'utilisateur



        return view('pages.galerie', compact('images'));
=======
    // Méthode pour traiter le formulaire de contact si tu veux gérer ici (optionnel)
    public function sendContact(Request $request)
    {
        // Ici tu peux valider les données et envoyer un mail, par exemple
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'message' => 'required|string',
        ]);

        // Traitement (mail, sauvegarde, etc.)

        return redirect()->back()->with('success', 'Message envoyé avec succès !');
>>>>>>> secondaire/marco
    }
}
