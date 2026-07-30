<?php

namespace App\Providers;

use App\Models\Character;
use App\Models\Event;
use App\Models\Item;
use App\Models\Journal;
use App\Models\Location;
use App\Models\Organization;
use App\Models\Race;
use App\Models\Timeline;
use App\Models\World;
use App\Policies\EntityPolicy;
use App\Policies\WorldPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);

        Gate::before(fn ($user, string $ability) => $user->hasRole('admin') ? true : null);

        Gate::policy(World::class, WorldPolicy::class);

        foreach ([Race::class, Location::class, Character::class, Organization::class, Item::class, Timeline::class, Event::class, Journal::class] as $entityModel) {
            Gate::policy($entityModel, EntityPolicy::class);
        }
    }
}
