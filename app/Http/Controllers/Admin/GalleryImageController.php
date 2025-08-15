<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\GalleryImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryImageController extends Controller
{
    public function index()
    {
        $images = GalleryImage::orderBy('display_order')->get();
        return view('admin.gallery.index', compact('images'));
    }

    public function create()
    {
        return view('admin.gallery.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'alt_text' => 'nullable|string|max:255',
            'display_order' => 'nullable|integer',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:4096', // Image requise à la création
        ]);

        $path = $request->file('image')->store('gallery', 'public');

        GalleryImage::create([
            'title' => $validated['title'],
            'alt_text' => $validated['alt_text'],
            'display_order' => $validated['display_order'] ?? 0,
            'path' => $path,
        ]);

        return redirect()->route('admin.gallery.index')->with('success', 'Image ajoutée à la galerie.');
    }

    // La méthode EDIT n'est pas toujours nécessaire pour une galerie simple,
    // mais on peut vouloir modifier le titre ou l'ordre.
    public function edit(GalleryImage $galleryImage)
    {
        return view('admin.gallery.edit', compact('galleryImage'));
    }

    public function update(Request $request, GalleryImage $galleryImage)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'alt_text' => 'nullable|string|max:255',
            'display_order' => 'nullable|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        ]);

        if ($request->hasFile('image')) {
            if ($galleryImage->path) {
                Storage::disk('public')->delete($galleryImage->path);
            }
            $validated['path'] = $request->file('image')->store('gallery', 'public');
        }

        $galleryImage->update($validated);
        return redirect()->route('admin.gallery.index')->with('success', 'Image mise à jour.');
    }

    public function destroy(GalleryImage $galleryImage)
    {
        if ($galleryImage->path) {
            Storage::disk('public')->delete($galleryImage->path);
        }
        $galleryImage->delete();
        return redirect()->route('admin.gallery.index')->with('success', 'Image supprimée.');
    }
}
