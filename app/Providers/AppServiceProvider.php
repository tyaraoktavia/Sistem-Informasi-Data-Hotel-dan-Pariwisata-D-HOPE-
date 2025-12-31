<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;
use App\Models\Hotel;
use App\Models\Pariwisata;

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
        Paginator::useTailwind();
        // Morph map untuk enum reviewable_type
        Relation::morphMap([
            'hotel' => Hotel::class,
            'pariwisata' => Pariwisata::class,
        ]);
    }
}
