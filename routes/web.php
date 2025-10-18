<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
<<<<<<< HEAD
    return ['Laravel' => app()->version()];
});

require __DIR__.'/auth.php';
=======
    return view('welcome');
});
>>>>>>> colleague/main
