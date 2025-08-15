<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminSetting; // Importer le modèle Setting
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminSettingController extends Controller
{
    // Affiche la page des paramètres avec les valeurs actuelles
        public function index()
{
    // 1. On récupère les paramètres (cette ligne est bonne)
    $settings = AdminSetting::firstOrCreate([]);

    // 2. On retourne LA BONNE VUE avec TOUTES LES BONNES DONNÉES DANS UN SEUL TABLEAU
    return view('admin.adminsetting.index', [
        'settings'     => $settings,

    ]);
}

    public function update(Request $request)
    {

            $settings = AdminSetting::firstOrFail();

    // Validez les données du formulaire
    $validatedData = $request->validate([
        'primary_color' => 'required|string|size:7',
        'background_color' => 'required|string|size:7',
        'text_color' => 'required|string|size:7',
        'logo' => 'required|image|mimes:jpeg,png,svg,gif|max:2048', // 2MB Max
        'favicon' => 'required|image|mimes:png,ico|max:512',
        'hero_title' => 'required|string|max:255',
        'hero_subtitle' => 'required|string',
        'hero_background' => 'required|image|max:4096', // 4MB Max
    ]);

    // Gérer l'upload du logo
    if ($request->hasFile('logo')) {
        // Supprimer l'ancien logo s'il existe
        if ($settings->logo) {
            Storage::disk('public')->delete($settings->logo);
        }
        $validatedData['logo'] = $request->file('logo')->store('logos', 'public');
    }

    // Gérer l'upload du favicon
    if ($request->hasFile('favicon')) {
        if ($settings->favicon) {
            Storage::disk('public')->delete($settings->favicon);
        }
        $validatedData['favicon'] = $request->file('favicon')->store('favicons', 'public');
    }

    // Gérer l'upload de l'image de bannière
    if ($request->hasFile('hero_background')) {
        if ($settings->hero_background) {
            Storage::disk('public')->delete($settings->hero_background);
        }
        $validatedData['hero_background'] = $request->file('hero_background')->store('heros', 'public');
    }

    // Mettre à jour les paramètres
    $settings->update($validatedData);

    return redirect()->route('admin.adminsetting.index')->with('success', 'Les paramètres du site ont été mis à jour avec succès !');



            }
}
