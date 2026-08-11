<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'name' => config('app.name'),
    'api' => url('/api/v1'),
    'docs' => url('/swagger'),
]))->name('home');

/*
| Swagger UI, rendered against the OpenAPI document Scribe generates.
| Regenerate the document with: php artisan scribe:generate
*/
Route::view('/swagger', 'swagger', ['specUrl' => '/docs.openapi'])->name('swagger');
