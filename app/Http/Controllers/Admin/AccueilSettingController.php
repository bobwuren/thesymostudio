<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccueilSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class AccueilSettingController extends Controller
{
    /**
     * Affiche le formulaire pour modifier la page d'accueil.
     *
     * @return \Illuminate\View\View
     */
    public function edit()
    {
        // On récupère la première (et unique) ligne de paramètres pour la page d'accueil.
        // Si la table est vide, on crée une ligne avec les valeurs par défaut.
        $accueilsetting = AccueilSetting::firstOrCreate([]);

        // On retourne la vue du formulaire en lui passant les données.
        return view('admin.accueilsetting.edit', compact('accueilsetting'));
    }

    /**
     * Met à jour les informations de la page d'accueil dans la base de données.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
    // On récupère la ligne de paramètres à mettre à jour.
    $accueilsetting = AccueilSetting::firstOrFail();

    // On valide TOUTES les données reçues du formulaire, y compris les nouvelles images.
    $validatedData = $request->validate([
        'hero_title' => 'required|string|max:255',
        'hero_subtitle' => 'nullable|string',
        'about_title' => 'required|string|max:255',
        'about_description' => 'nullable|string',

        // On ajoute les règles pour les images
        'hero_background_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
        'hero_logo' => 'nullable|image|mimes:png,svg|max:1024',
        'about_background_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
    ]);

    // On gère l'upload de l'image de fond "Hero"
    if ($request->hasFile('hero_background_image')) {
        if ($accueilsetting->hero_background_image) {
            Storage::disk('public')->delete($accueilsetting->hero_background_image);
        }
        $validatedData['hero_background_image'] = $request->file('hero_background_image')->store('home/backgrounds', 'public');
    }

    // On gère l'upload du logo "Hero"
    if ($request->hasFile('hero_logo')) {
        if ($accueilsetting->hero_logo) {
            Storage::disk('public')->delete($accueilsetting->hero_logo);
        }
        $validatedData['hero_logo'] = $request->file('hero_logo')->store('home/logos', 'public');
    }

    // On gère l'upload de l'image de fond "À Propos"
    if ($request->hasFile('about_background_image')) {
        if ($accueilsetting->about_background_image) {
            Storage::disk('public')->delete($accueilsetting->about_background_image);
        }
        $validatedData['about_background_image'] = $request->file('about_background_image')->store('home/backgrounds', 'public');
    }

    // On met à jour la ligne dans la base de données avec toutes les données validées.
    $accueilsetting->update($validatedData);

    // On redirige l'utilisateur vers la même page avec un message de succès.
    return redirect()->route('admin.accueilsetting.edit')->with('success', 'La page d\'accueil a été mise à jour avec succès.');
}

}
