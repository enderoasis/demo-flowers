<?php

use App\Http\Controllers\DemoGeneratorController;
use App\Http\Controllers\InternalTlsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('template.preview');
});

Route::get('/template-preview', [DemoGeneratorController::class, 'templatePreview'])
    ->name('template.preview');

Route::get('/internal/tls/allow', [InternalTlsController::class, 'allow'])
    ->name('internal.tls.allow');
