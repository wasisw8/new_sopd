<?php

namespace App\Providers;

use App\Http\View\ClarvoShellComposer;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);
        // Compose once on the root shell layout; all @include partials inherit $clarvoShell.
        View::composer('layouts.clarvo', ClarvoShellComposer::class);
    }
}
