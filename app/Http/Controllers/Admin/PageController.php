<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Page;

class PageController extends Controller
{
    // Affiche le formulaire d'édition d'une page
    public function edit(Page $page)
    {
        return view('admin.page.edit', compact('page'));
    }

    // Met à jour les données de la page
    public function update(Request $request, Page $page)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            // ajoute ici les autres champs de la table 'pages'
        ]);

        $page->update($data);

        return redirect()->route('admin.page.edit', $page)
                         ->with('success', 'Page mise à jour avec succès.');
    }
}
