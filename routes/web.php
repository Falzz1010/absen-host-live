<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // Redirect based on user role
    if (auth()->check()) {
        if (auth()->user()->hasRole(['admin', 'Super Admin'])) {
            return redirect('/admin');
        }

        return redirect('/host');
    }

    return redirect('/admin/login');
});

require __DIR__.'/auth.php';
