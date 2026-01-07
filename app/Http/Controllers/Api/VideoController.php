<?php

namespace App\Http\Controllers\Api;
use App\Models\Video;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{


        public function store(Request $request)
        {
            $request->validate([
                'video' => 'required|mimes:mp4,mov,avi,wmv|max:102400',
                'title' => 'nullable|string|max:255',
            ]);

            $file = $request->file('video');
            $path = $file->store('videos', 'public');
            $url = asset('storage/' . $path);

            // Guardar en BD
            $video = Video::create([
                'title' => $request->title,
                'path' => $path,
                'url' => $url
            ]);

            return response()->json([
                'message' => 'Video subido correctamente',
                'video' => $video
            ], 201);
        }

}
