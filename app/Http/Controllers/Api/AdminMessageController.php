<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;

class AdminMessageController extends Controller
{
    public function index()
    {
        return response()->json(
            ContactMessage::latest()->get()
        );
    }
}
