<?php

use Contensio\SocialLinks\Http\Controllers\Admin\SocialLinkController;
use Illuminate\Support\Facades\Route;

Route::prefix(config('contensio.route_prefix', 'account'))
    ->middleware(['web', 'contensio.auth', 'contensio.admin'])
    ->group(function () {
        Route::get('/social-links',           [SocialLinkController::class, 'index'])  ->name('contensio-social-links.index');
        Route::get('/social-links/create',    [SocialLinkController::class, 'create']) ->name('contensio-social-links.create');
        Route::post('/social-links',          [SocialLinkController::class, 'store'])  ->name('contensio-social-links.store');
        Route::get('/social-links/{id}/edit', [SocialLinkController::class, 'edit'])   ->name('contensio-social-links.edit');
        Route::put('/social-links/{id}',      [SocialLinkController::class, 'update']) ->name('contensio-social-links.update');
        Route::delete('/social-links/{id}',   [SocialLinkController::class, 'destroy'])->name('contensio-social-links.destroy');
    });
