<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EditorUploadController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'max:8192'],
        ]);

        $media = $request->user()
            ->addMediaFromRequest('image')
            ->toMediaCollection('editor-uploads');

        return response()->json([
            'url' => route('media.show', $media),
        ]);
    }
}
