<?php

namespace App\Http\Controllers\Api;

use App\Models\GalleryImage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class GalleryImageController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'section' => 'required|string',
            'images.*' => 'required|image|mimes:jpg,png,jpeg,webp|max:20480'
        ]);

        foreach ($request->file('images') as $i => $image) {
            $path = $image->store('gallery', 'public');

            GalleryImage::create([
                'section' => $request->section,
                'path' => $path,
                'order' => $i
            ]);
        }

        return response()->json([
            'message' => 'Galería subida correctamente'
        ]);
    }

    public function index(Request $request)
    {
        $request->validate([
            'section' => 'required|string'
        ]);

        return GalleryImage::where('section', $request->section)
            ->orderBy('order')
            ->get()
            ->map(fn ($img) => [
                'id' => $img->id,
                'url' => asset('storage/' . $img->path)
            ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,png,jpeg,webp|max:20480'
        ]);

        $image = GalleryImage::findOrFail($id);

        // borrar imagen anterior
        if (Storage::disk('public')->exists($image->path)) {
            Storage::disk('public')->delete($image->path);
        }

        // guardar nueva
        $path = $request->file('image')->store('gallery', 'public');
        $image->update(['path' => $path]);

        return response()->json([
            'id' => $image->id,
            'url' => asset('storage/' . $path)
        ]);
    }
}
