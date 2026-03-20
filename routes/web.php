<?php

use App\Models\Tarea;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get("/tareas", function () {
    $tareas = Tarea::all();
    return view("tareas.index", [
        "tareas" => $tareas
    ]);
});

Route::get("/tareas/create", function () {
    return view("tareas.create");
});

Route::post("/tareas/create", function () {
    Tarea::create([
        "description" => request("description"),
        "state" => request("state")
    ]);
    return redirect("/tareas");
});

Route::get("/tareas/{tarea}", function (Tarea $tarea) {
    return view("tareas.show", [
        "tarea" => $tarea
    ]);
});

Route::delete("/tareas/{tarea}", function (Tarea $tarea) {
    $tarea->delete();
    return redirect("/tareas");
});

Route::patch("/tareas/{tarea}", function (Tarea $tarea) {
    $tarea->update([
        "description" => request("description"),
        "state" => request("state")
    ]);
    return redirect("/tareas/{$tarea->id}");
});

Route::get("/tareas/{tarea}/edit", function (Tarea $tarea) {
    return view("tareas.edit", [
        "tarea" => $tarea
    ]);
});
