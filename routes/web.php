<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NavegacionController;

// Página de inicio
Route::get('/', [NavegacionController::class, 'inicio'])->name('inicio');

// Navegación principal
Route::get('/acerca-de',  [NavegacionController::class, 'acercaDe'])->name('acerca-de');
Route::get('/resumen',    [NavegacionController::class, 'resumen'])->name('resumen');
Route::get('/servicio',   [NavegacionController::class, 'servicio'])->name('servicio');
Route::get('/portafolio', [NavegacionController::class, 'portafolio'])->name('portafolio');
Route::get('/contacto',   [NavegacionController::class, 'contacto'])->name('contacto');

// Alias / Redirecciones para compatibilidad con el template original
Route::redirect('/index.html', '/');
Route::redirect('/about.html', '/acerca-de');
Route::redirect('/resume.html', '/resumen');
Route::redirect('/services.html', '/servicio');
Route::redirect('/portfolio.html', '/portafolio');
Route::redirect('/contact.html', '/contacto');

// Opcional: mantener la vista welcome
Route::view('/welcome', 'welcome')->name('welcome');
