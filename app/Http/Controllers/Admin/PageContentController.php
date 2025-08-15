<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use App\Models\AdminSetting;


class PageContentController extends Controller
{
    /**
     * Affiche la liste de toutes les pages.
     * C'est la page principale de votre section d'administration.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {

        $pages = Page::latest()->paginate(10);


        return view('admin.content.edit', compact('page'));
    }

    /**
     * Affiche le formulaire pour créer une nouvelle page.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {

        return view('admin.content.edit');
    }

    /**
     * Enregistre une nouvelle page dans la base de données.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {

        $validatedData = $request->validate([
            'title'   => 'required|string|max:255|unique:pages',
            'content' => 'required|string',
            // 'slug' => 'required|string|unique:pages', // Si vous gérez un slug manuellement
        ]);


        Page::create($validatedData);


        return redirect()->route('admin.content.edit')
                    ->with('success', 'La page a été créée avec succès !');
    }

    /**
     * Affiche les détails d'une page spécifique.
     * (Souvent non utilisée dans un back-office, mais incluse pour être complet)
     *
     * @param  \App\Models\Page  $page
     * @return \Illuminate\View\View
     */
    public function show(Page $page)
    {

        return view('admin.content.edit', compact('page'));
    }

    /**
     * Affiche le formulaire pour modifier une page existante.
     *
     * @param  \App\Models\Page  $page
     * @return \Illuminate\View\View
     */
    public function edit(Page $page)
    {
                $settings = AdminSetting::firstOrCreate([]);

        return view('admin.content.edit',
        [ 'content'  => $page,
            'settings' => $settings ], compact('page'));
    }

    /**
     * Met à jour une page existante dans la base de données.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Page  $page
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Page $page)
    {

        $validatedData = $request->validate([
            // 'unique:pages,title,' . $page->id
            'title'   => 'required|string|max:255|unique:pages,title,',$page->id,
            'content' => 'required|string',
        ]);


        $page->update($validatedData);


        return redirect()->route('admin.content.edit', )
            ->with('success', 'La page a été mise à jour avec succès !');
    }

    /**
     * Supprime une page de la base de données.
     *
     * @param  \App\Models\Page  $page
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Page $page)
    {

        $page->delete();


        return redirect()->route('admin.content.edit')
                         ->with('success', 'La page a été supprimée avec succès.');
    }
}
