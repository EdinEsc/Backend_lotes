<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SectionImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SectionImageController extends Controller
{
    // SUBIR IMAGEN
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,png,jpeg,webp|max:2048',
        ]);

        // Si ya hay 6 imágenes, borrar la más antigua
        if (SectionImage::count() >= 6) {
            $oldest = SectionImage::oldest()->first();
            Storage::disk('public')->delete($oldest->path);
            $oldest->delete();
        }

        $path = $request->file('image')->store('section-images', 'public');

        $image = SectionImage::create([
            'path' => $path
        ]);

        return response()->json([
            'message' => 'Imagen subida correctamente',
            'id' => $image->id,
            'url' => asset('storage/' . $path)
        ]);
    }

    // LISTAR LAS 6 IMÁGENES
    public function index()
    {
        return SectionImage::latest()->take(6)->get()->map(function ($img) {
            return [
                'id' => $img->id,
                'url' => asset('storage/' . $img->path)
            ];
        });
    }

    // ACTUALIZAR IMAGEN EXISTENTE
    public function update(Request $request, $id)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,png,jpeg,webp|max:2048',
        ]);

        // Buscar la imagen por id
        $img = SectionImage::findOrFail($id);

        // Borrar la imagen antigua del storage
        Storage::disk('public')->delete($img->path);

        // Guardar la nueva imagen
        $path = $request->file('image')->store('section-images', 'public');
        $img->update(['path' => $path]);

        return response()->json([
            'message' => 'Imagen actualizada correctamente',
            'url' => asset('storage/' . $path),
            'id' => $img->id
        ]);
    }

}
