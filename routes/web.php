<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get("/tareas", function () {
    return view("tareas.index");
});
