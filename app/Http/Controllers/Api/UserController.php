<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
    // Devuelve todos los usuarios
    public function index()
    {
        $users = User::all(); // puedes usar ->orderBy('created_at', 'desc')->get() si quieres
        return response()->json($users);
    }
}
