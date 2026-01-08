<?php

namespace App\Http\Controllers\Api;

use App\Models\SiteImage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class AdminImageController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'key' => 'required|string',
            'image' => 'required|image|mimes:jpg,png,jpeg,webp|max:20480'
        ]);


        $key = $request->key;

        // 🔍 Buscar imagen existente
        $existingImage = SiteImage::where('key', $key)->first();

        // 📦 Guardar nueva imagen
        $path = $request->file('image')->store('images', 'public');

        if ($existingImage) {
            // 🗑️ Borrar imagen anterior del storage
            if (Storage::disk('public')->exists($existingImage->path)) {
                Storage::disk('public')->delete($existingImage->path);
            }

            // ♻️ Actualizar BD
            $existingImage->update([
                'path' => $path
            ]);
        } else {
            // 🆕 Crear nuevo registro
            SiteImage::create([
                'key' => $key,
                'path' => $path
            ]);
        }

        return response()->json([
            'message' => 'Imagen actualizada correctamente',
            'path' => $path
        ]);
    }


    public function getImage($key)
    {
        $image = SiteImage::where('key', $key)->latest()->first();

        if (!$image) {
            return response()->json(['error' => 'Imagen no encontrada'], 404);
        }

        return response()->json(
            ['url' => asset('storage/' . $image->path)],
            200,
            [
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
                'Pragma' => 'no-cache',
                'Expires' => '0',
            ]
        );
    }


}
