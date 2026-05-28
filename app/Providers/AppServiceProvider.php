<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Vinyl;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Avoid "Base table or view not found" during migrations.
        if (!$this->app->runningInConsole() ||
            !in_array($this->app['request']->server->get('argv')[1] ?? '',
                ['migrate', 'migrate:fresh', 'migrate:reset', 'migrate:refresh', 'db:wipe'])) {

            try {
                View::share('vinylsresult', Vinyl::select('vinyl_id', 'title', 'artist', 'cover')->get());
                View::share('vinylRelease', Vinyl::select('vinyl_id', 'barcode')->get());
            } catch (\Exception $e) {
                // Ignore — DB not ready.
            }
        }
    }
}
