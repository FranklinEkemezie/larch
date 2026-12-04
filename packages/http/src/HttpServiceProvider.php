<?php

namespace Larch\Http;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class HttpServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the shared HTTP layer.
     */
    public function boot(): void
    {
        JsonResource::withoutWrapping();

        Route::middleware('web')->group(__DIR__.'/../routes/web.php');
    }
}
