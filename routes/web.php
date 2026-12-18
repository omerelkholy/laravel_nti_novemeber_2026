<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', [
        "ideas" => [
            "learning PHP",
            "trying to have good skills",
            "walking my dog"
        ]
    ]);
    // return view('welcome', [
    //     "name" => request('person') ?? "Guest"
    // ]);
    // return view('welcome', compact(['person']));
});


// Route::view('/', 'welcome');

Route::get('about', function() {
    return view('about');
});

Route::get('contact', function() {
    return view('contact');
});