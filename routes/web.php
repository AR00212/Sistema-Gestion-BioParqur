<?php

use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

// Rutas públicas
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

// Función helper para verificar acceso admin
function checkAdminAccess() {
    if (!session('logged_in') || session('user')['tipo'] !== 'admin') {
        return redirect('/login')->with('error', 'Acceso no autorizado. Se requiere permisos de administrador.');
    }
    return null;
}

// Función helper para verificar acceso visitante
function checkVisitanteAccess() {
    if (!session('logged_in') || session('user')['tipo'] !== 'visitante') {
        return redirect('/login')->with('error', 'Acceso no autorizado.');
    }
    return null;
}

// Rutas de ADMIN
Route::get('/admin/dashboard', function () {
    $redirect = checkAdminAccess();
    if ($redirect) return $redirect;
    return view('admin.dashboard');
})->name('admin.dashboard');

Route::get('/admin/gestion-usuarios', function () {
    $redirect = checkAdminAccess();
    if ($redirect) return $redirect;
    return view('admin.gestion_usuarios');
})->name('admin.gestion_usuarios');

Route::get('/admin/gestion-animals', function () {
    $redirect = checkAdminAccess();
    if ($redirect) return $redirect;
    return view('admin.gestion_animals');
})->name('admin.gestion_animals');

Route::get('/admin/gestion-alimentacion', function () {
    $redirect = checkAdminAccess();
    if ($redirect) return $redirect;
    return view('admin.gestion_alimentacion');
})->name('admin.gestion_alimentacion');

Route::get('/admin/gestion-salud', function () {
    $redirect = checkAdminAccess();
    if ($redirect) return $redirect;
    return view('admin.gestion_salud');
})->name('admin.gestion_salud');

Route::get('/admin/seguimiento-conductual', function () {
    $redirect = checkAdminAccess();
    if ($redirect) return $redirect;
    return view('admin.seguimiento_conductual');
})->name('admin.seguimiento_conductual');

Route::get('/admin/reportes', function () {
    $redirect = checkAdminAccess();
    if ($redirect) return $redirect;
    return view('admin.reportes');
})->name('admin.reportes');

// Rutas de VISITANTE
Route::get('/visitante/dashboard', function () {
    $redirect = checkVisitanteAccess();
    if ($redirect) return $redirect;
    return view('visitante.dashboard');
})->name('visitante.dashboard');

Route::get('/visitante/catalogo-animales', function () {
    $redirect = checkVisitanteAccess();
    if ($redirect) return $redirect;
    return view('visitante.catalogo_animales');
})->name('visitante.catalogo_animales');

Route::get('/visitante/ficha-animal', function () {
    $redirect = checkVisitanteAccess();
    if ($redirect) return $redirect;
    return view('visitante.ficha_animal');
})->name('visitante.ficha_animal');

Route::get('/visitante/contactos', function () {
    $redirect = checkVisitanteAccess();
    if ($redirect) return $redirect;
    return view('visitante.contactos');
})->name('visitante.contactos');

// Rutas para CUIDADOR (mantén las que ya tienes)
Route::get('/cuidador/dashboard', function () {
    if (!session('logged_in') || session('user')['tipo'] !== 'cuidador') {
        return redirect('/login')->with('error', 'Acceso no autorizado');
    }
    return view('cuidador.dashboard');
})->name('cuidador.dashboard');

// Ruta de inicio
Route::get('/', function () {
    return redirect('/login');
});