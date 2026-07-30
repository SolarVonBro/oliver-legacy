<?php

namespace App\Http\Controllers;

use App\Enums\WorldRole;
use App\Models\User;
use App\Models\World;
use App\Models\WorldUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class WorldController extends Controller
{
    public function create(): Response
    {
        $this->authorize('create', World::class);

        return Inertia::render('Worlds/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', World::class);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'summary' => ['nullable', 'string', 'max:2000'],
            'content' => ['nullable', 'string'],
            'is_public' => ['boolean'],
            'cover' => ['nullable', 'image', 'max:8192'],
        ]);

        $content = null;

        if (! empty($data['content'])) {
            $decoded = json_decode($data['content'], true);
            $content = json_last_error() === JSON_ERROR_NONE ? $decoded : null;
        }

        $world = DB::transaction(function () use ($data, $content, $request) {
            $world = World::create([
                'owner_id' => $request->user()->id,
                'name' => $data['name'],
                'slug' => $data['slug'] ?? null,
                'summary' => $data['summary'] ?? null,
                'content' => $content,
                'is_public' => $request->boolean('is_public'),
            ]);

            WorldUser::create([
                'world_id' => $world->id,
                'user_id' => $request->user()->id,
                'role' => WorldRole::Master,
            ]);

            if ($request->hasFile('cover')) {
                $world->addMediaFromRequest('cover')->toMediaCollection('cover');
            }

            $this->reparentInlineMedia($world, $request->user());

            return $world;
        });

        return redirect()->route('dashboard')->with('success', "Мир «{$world->name}» создан.");
    }

    /**
     * Inline editor images are uploaded to the authenticated User (so they render before the
     * World exists). Once the World is saved, move any images actually referenced in its
     * content onto the World itself, so viewing them is governed by the World's own policy
     * instead of "only the uploader may view".
     */
    private function reparentInlineMedia(World $world, User $user): void
    {
        if (! is_array($world->content)) {
            return;
        }

        preg_match_all('~/media/(\d+)~', json_encode($world->content), $matches);

        if (empty($matches[1])) {
            return;
        }

        Media::query()
            ->whereIn('id', array_unique($matches[1]))
            ->where('model_type', User::class)
            ->where('model_id', $user->id)
            ->update([
                'model_type' => World::class,
                'model_id' => $world->id,
                'collection_name' => 'content-inline',
            ]);
    }
}
