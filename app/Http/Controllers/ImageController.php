<?php

namespace App\Http\Controllers;

use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image as InterventionImage;

class ImageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index']);
    }

    public function index()
    {
        $images = Image::with(['user', 'likes'])
            ->withCount(['likes', 'comments'])
            ->latest()
            ->paginate(12);

        return view('pages.galerie', compact('images'));
    }

    public function store(Request $request)
    {
        // Validation du formulaire
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|max:2048', // 2MB max
        ]);

        // Récupération du fichier image
        $file = $request->file('image');
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

        // Stockage de l'image originale
        $path = $file->storeAs('public/images', $filename);

        // Enregistrement en base de données
        Image::create([
            'title' => $request->title,
            'path' => 'images/' . $filename,
            'user_id' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Image enregistré avec succès !');
    }


    public function stor(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:100',
            'image' => 'required|image|mimes:jpeg,png,webp|max:5120', // 5MB
            'description' => 'nullable|string|max:500',
            'tags' => 'nullable|string|max:100'
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Stockage de l'image originale
            $file = $request->file('image');
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('public/images', $filename);

            // Création d'une miniature
            $thumbnail = InterventionImage::make($file)
                ->fit(300, 300)
                ->encode($file->getClientOriginalExtension(), 75);

            Storage::put('public/thumbnails/' . $filename, $thumbnail);

            // Enregistrement en base de données
            $image = Image::create([
                'title' => $request->title,
                'description' => $request->description,
                'path' => 'images/' . $filename,
                'thumbnail_path' => 'thumbnails/' . $filename,
                'user_id' => Auth::id(),
                'tags' => $request->tags ? explode(',', $request->tags) : null
            ]);

            return redirect()
                ->route('pages.galerie') // Adapté à votre route
                ->with('success', 'Image téléversée avec succès !');

        } catch (\Exception $e) {
            // Nettoyage en cas d'erreur
            if (isset($path)) {
                Storage::delete($path);
            }
            if (isset($thumbnail)) {
                Storage::delete('public/thumbnails/' . $filename);
            }

            return back()
                ->with('error', 'Erreur lors du téléversement : ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(Image $image)
    {
        $image->load(['user', 'comments.user', 'likes']);
        $image->increment('views');

        return view('pages.galerie-show', compact('image'));
    }

    public function destroy(Image $image)
    {
        $this->authorize('delete', $image);

        try {
            // Suppression des fichiers
            Storage::delete([
                'public/images/' . basename($image->path),
                'public/thumbnails/' . basename($image->thumbnail_path)
            ]);

            // Suppression en base de données
            $image->delete();

            return redirect()
                ->route('galerie') // Adapté à votre route
                ->with('success', 'Image supprimée avec succès !');

        } catch (\Exception $e) {
            return back()
                ->with('error', 'Erreur lors de la suppression :  yemo' . $e->getMessage());
        }
    }

    public function toggleLike(Image $image)
    {
        $user = Auth::user();

        if ($image->likes()->where('user_id', $user->id)->exists()) {
            $image->likes()->detach($user->id);
            $message = 'Like retiré !';
        } else {
            $image->likes()->attach($user->id);
            $message = 'Image likée !';
        }

        return back()->with('success', $message);
    }
}
