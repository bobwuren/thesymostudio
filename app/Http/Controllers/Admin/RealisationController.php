<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Realisation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RealisationController extends Controller
{
    public function index()
    {
        $realisations = Realisation::latest()->get();
        return view('admin.realisations.index', compact('realisations'));
    }

    public function create()
    {
        return view('admin.realisations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            //'category' => 'nullable|string|max:100',
            'url' => 'required|url|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('projects', 'public');
        }

        Realisation::create($validated);
        return redirect()->route('admin.realisations.index')->with('success', 'Réalisation ajoutée.');
    }

    public function edit(Realisation $realisation)
    {
        return view('admin.realisations.edit', compact('realisation'));
    }

    // DANS votre RealisationController ou ProjectController

public function update(Request $request, Realisation $realisation) // Ou (Project $project)
{
    // 1. On valide les données entrantes.
    // La méthode validate() retourne un tableau des données validées. On le stocke.
    $validatedData = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'category' => 'reqired|string|max:100',
        'url' => 'required|url|max:255',
        'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Soyez précis sur les mimes
    ]);

    // 2. On gère l'upload de la nouvelle image (si une nouvelle image a été fournie).
    if ($request->hasFile('image')) {
        // a. On supprime l'ancienne image pour ne pas encombrer le serveur.
        if ($realisation->image) {
            Storage::disk('public')->delete($realisation->image);
        }

        // b. On stocke la nouvelle image et on met à jour le chemin dans nos données validées.
        $validatedData['image'] = $request->file('image')->store('projects', 'public');
    }

    // 3. On met à jour le modèle avec les données validées (et potentiellement la nouvelle image).
    $realisation->update($validatedData);

    // 4. On redirige avec le message de succès.
    return redirect()->route('admin.realisations.index')->with('success', 'Réalisation mise à jour.');
}

    public function destroy(Realisation $realisation)
    {
        if ($realisation->image) {
            Storage::disk('public')->delete($realisation->image);
        }
        $realisation->delete();
        return redirect()->route('admin.realisations.index')->with('success', 'Réalisation supprimée.');
    }
}
