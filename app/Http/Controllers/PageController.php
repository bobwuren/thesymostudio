<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    // Affiche la page Services
    public function services()
    {
        return view('pages.services');
    }

    // Affiche la page Réalisations
    public function realisations()
    {
        return view('pages.realisations');
    }

    // Affiche la page Contact
    public function contact()
    {
        return view('pages.contact');
    }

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
    }
}
