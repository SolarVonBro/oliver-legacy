<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MediaController extends Controller
{
    /**
     * A media's `model` is either the entity/World it has been attached to (gated by that
     * model's own view policy), or, for images uploaded inline into the editor before the
     * containing article is saved, the uploading User themselves (only they may view it
     * until it is re-parented onto a real entity on save).
     */
    public function show(Request $request, Media $media): BinaryFileResponse
    {
        $model = $media->model;

        abort_unless($model, 404);

        if ($model instanceof User) {
            abort_unless($model->is($request->user()), 403);
        } else {
            $this->authorize('view', $model);
        }

        return response()->file($media->getPath(), [
            'Content-Type' => $media->mime_type,
        ]);
    }
}
