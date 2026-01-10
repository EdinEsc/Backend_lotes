<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Referencia;
use Illuminate\Http\Request;

class ReferenciaController extends Controller
{
    // 📥 Listar referencias (frontend)
    public function index()
    {
        return Referencia::where('estado', 1)
            ->orderBy('id', 'desc')
            ->get();
    }

    // 📤 Guardar referencia (admin)
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'ciudad' => 'required|string|max:255',
            'texto' => 'required|string',
            'imagen' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagenPath = $request->file('imagen')
            ->store('referencias', 'public');

        $referencia = Referencia::create([
            'nombre' => $request->nombre,
            'ciudad' => $request->ciudad,
            'texto' => $request->texto,
            'imagen' => $imagenPath,
            'estado' => 1,
        ]);

        return response()->json([
            'message' => 'Referencia creada correctamente',
            'data' => $referencia
        ], 201);
    }

    // ✏️ Actualizar referencia
    public function update(Request $request, $id)
    {
        $referencia = Referencia::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:255',
            'ciudad' => 'required|string|max:255',
            'texto' => 'required|string',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('imagen')) {
            $imagenPath = $request->file('imagen')
                ->store('referencias', 'public');
            $referencia->imagen = $imagenPath;
        }

        $referencia->update([
            'nombre' => $request->nombre,
            'ciudad' => $request->ciudad,
            'texto' => $request->texto,
        ]);

        return response()->json([
            'message' => 'Referencia actualizada correctamente'
        ]);
    }

    // ❌ Desactivar referencia
    public function destroy($id)
    {
        $referencia = Referencia::findOrFail($id);
        $referencia->update(['estado' => 0]);

        return response()->json([
            'message' => 'Referencia desactivada'
        ]);
    }
}
