<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    // Guardar mensaje (ya lo tienes)
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string',
            'email' => 'required|email',
            'telefono' => 'nullable|string',
            'mensaje' => 'required|string',
        ]);

        ContactMessage::create($data);

        // (Opcional) Enviar correo
        // Mail::to('ventas@lotes.com')->send(new ContactMail($data));

        return response()->json([
            'message' => 'Mensaje enviado correctamente'
        ], 201);
    }

    // NUEVO: Obtener todos los mensajes
    public function index()
    {
        $mensajes = ContactMessage::all(); // trae todos los campos: nombre, email, telefono, mensaje
        return response()->json($mensajes);
    }
}
