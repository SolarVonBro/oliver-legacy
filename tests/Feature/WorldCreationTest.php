<?php

namespace Tests\Feature;

use App\Enums\WorldRole;
use App\Models\User;
use App\Models\World;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class WorldCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/worlds/create')->assertRedirect('/login');
    }

    public function test_create_page_renders_for_authenticated_user(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/worlds/create')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Worlds/Create'));
    }

    public function test_authenticated_user_can_create_a_world_with_cover_and_content(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();

        $content = json_encode([
            'type' => 'doc',
            'content' => [
                ['type' => 'paragraph', 'content' => [['type' => 'text', 'text' => 'Once upon a time.']]],
            ],
        ]);

        $response = $this->actingAs($user)->post('/worlds', [
            'name' => 'Aetheria',
            'slug' => 'aetheria',
            'summary' => 'A floating archipelago.',
            'content' => $content,
            'is_public' => '1',
            'cover' => UploadedFile::fake()->image('cover.jpg'),
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('dashboard'));

        $world = World::firstOrFail();

        $this->assertSame('Aetheria', $world->name);
        $this->assertSame('aetheria', $world->slug);
        $this->assertTrue($world->is_public);
        $this->assertSame('Once upon a time.', $world->content_text);

        $this->assertDatabaseHas('world_user', [
            'world_id' => $world->id,
            'user_id' => $user->id,
            'role' => WorldRole::Master->value,
        ]);

        $this->assertCount(1, $world->getMedia('cover'));
    }

    public function test_duplicate_world_names_get_unique_slugs(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/worlds', ['name' => 'Duplicate Realm']);
        $this->actingAs($user)->post('/worlds', ['name' => 'Duplicate Realm']);

        $slugs = World::query()->pluck('slug')->sort()->values();

        $this->assertSame(['duplicate-realm', 'duplicate-realm-2'], $slugs->all());
    }
}
