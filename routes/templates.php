<?php

use App\Http\Controllers\Templates\CrudController;
use App\Http\Controllers\Templates\CrudSingleController;
use App\Http\Controllers\Templates\EmailPreviewController;
use Illuminate\Support\Facades\Route;

Route::prefix('templates')->name('templates.')->group(function () {
    Route::redirect('/', '/templates/crud')->name('index');

    Route::delete('crud', [CrudController::class, 'destroy'])->name('crud.destroy');
    Route::resource('crud', CrudController::class)
        ->parameters(['crud' => 'user'])
        ->only(['index', 'create', 'store', 'show', 'edit', 'update']);

    Route::delete('crud-single', [CrudSingleController::class, 'destroy'])->name('crud-single.destroy');
    Route::resource('crud-single', CrudSingleController::class)
        ->parameters(['crud-single' => 'user'])
        ->only(['index', 'store', 'show', 'edit', 'update']);

    Route::prefix('auth-split')->name('auth-split.')->group(function () {
        Route::redirect('/', '/templates/auth-split/login');
        Route::view('login', 'templates.auth-split.login')->name('login');
        Route::view('register', 'templates.auth-split.register')->name('register');
        Route::view('forgot-password', 'templates.auth-split.forgot-password')->name('password.request');
        Route::view('reset-password/{token}', 'templates.auth-split.reset-password')->name('password.reset');
        Route::view('verify-email', 'templates.auth-split.verify-email')->name('verification.notice');
        Route::view('confirm-password', 'templates.auth-split.confirm-password')->name('password.confirm');
        Route::view('two-factor-challenge', 'templates.auth-split.two-factor-challenge')->name('two-factor.login');
    });

    Route::prefix('auth-full')->name('auth-full.')->group(function () {
        Route::redirect('/', '/templates/auth-full/login');
        Route::view('login', 'templates.auth-full.login')->name('login');
        Route::view('register', 'templates.auth-full.register')->name('register');
        Route::view('forgot-password', 'templates.auth-full.forgot-password')->name('password.request');
        Route::view('reset-password/{token}', 'templates.auth-full.reset-password')->name('password.reset');
        Route::view('verify-email', 'templates.auth-full.verify-email')->name('verification.notice');
        Route::view('confirm-password', 'templates.auth-full.confirm-password')->name('password.confirm');
        Route::view('two-factor-challenge', 'templates.auth-full.two-factor-challenge')->name('two-factor.login');
    });

    Route::prefix('errors')->name('errors.')->group(function () {
        Route::redirect('/', '/templates/errors/404');
        Route::get('{code}', function (string $code) {
            abort_unless(in_array($code, ['401', '402', '403', '404', '419', '429', '500', '503'], true), 404);

            return view("templates.errors.{$code}");
        })->where('code', '401|402|403|404|419|429|500|503')->name('show');
    });

    Route::prefix('emails')->name('emails.')->group(function () {
        Route::redirect('/', '/templates/emails/auth/verify-email');
        Route::get('{category}/{slug}/raw', [EmailPreviewController::class, 'raw'])->name('raw');
        Route::get('{category}/{slug}', [EmailPreviewController::class, 'show'])->name('show');
    });
});
