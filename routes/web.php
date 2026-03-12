<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/admin');
});

Route::get('/locale/{locale}', function (string $locale) {
    abort_unless(in_array($locale, ['fr', 'en'], true), 404);

    session(['locale' => $locale]);

    if (Auth::check()) {
        Auth::user()->forceFill(['locale' => $locale])->save();
    }

    return redirect()->back();
})->name('locale.switch');
