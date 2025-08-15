<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'blog', 'show']);
    }

    // Page d'accueil avec derniers articles publiés
    public function index()
    {
        $posts = Post::published()->latest('published_at')->paginate(6);
        return view('welcome', ['posts' => $posts]);
    }

    // Liste des articles (blog complet)
    public function blog()
    {
        $posts = Post::published()->latest('published_at')->paginate(9);
        return view('posts.index', compact('posts'));
    }

    // Détail d’un article
    public function show(Post $post)
    {
        abort_unless($post->is_published, 404);
        return view('posts.show', compact('post'));
    }

    // Formulaire de création
    public function create()
    {
        return view('posts.create');
    }

    // Enregistrement d’un nouvel article
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('posts', 'public');
        }

        $validated['user_id'] = Auth::id();
        $validated['is_published'] = true;
        $validated['published_at'] = now();

        Post::create($validated);

        return redirect()->route('posts.index')->with('status', 'Article publié avec succès !');
    }

    // Formulaire de modification
    public function edit(Post $post)
    {
        $this->authorize('update', $post);
        return view('posts.edit', compact('post'));
    }

    // Mise à jour
    public function update(Request $request, Post $post)
    {
        $this->authorize('update', $post);

        $validated = $request->validate($this->rules());

        if ($request->hasFile('image')) {
            if ($post->image && Storage::disk('public')->exists($post->image)) {
                Storage::disk('public')->delete($post->image);
            }
            $validated['image'] = $request->file('image')->store('posts', 'public');
        }

        $post->update($validated);

        return redirect()->route('posts.show', $post)->with('success', 'Article mis à jour avec succès !');
    }

    // Suppression
    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);

        if ($post->image && Storage::disk('public')->exists($post->image)) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return redirect()->route('posts.index')->with('status', 'Article supprimé avec succès !');
    }

    private function rules()
    {
        return [
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
            'image'   => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ];
    }
}
