<?php

use Illuminate\Support\Facades\Route;

// 1. Ruta / (Raíz)
Route::get('/', function () {
    return view('inicio', [
        'alumno' => 'Nico', 
        'esAdmin' => true
    ]);
})->name('inicio');

// 2. Ruta /catalogo
Route::get('/catalogo', function () {
    $insumos = [
        ['nombre' => 'Arduino Uno', 'precio' => 15000],
        ['nombre' => 'Estaño', 'precio' => 2500],
        ['nombre' => 'Protoboard', 'precio' => 5000],
    ];

    return view('catalogo', compact('insumos'));
})->name('catalogo');

// 3. Ruta /insumo/{id}
Route::get('/insumo/{id}', function ($id) {
    return view('detalle', compact('id'));
})->name('detalle.show');
