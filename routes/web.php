<?php

use App\Http\Controllers\AuthController;
use App\Models\Cita;
use App\Models\Paciente;
use App\Models\PadronInstitucional;
use App\Models\ReporteCaso;
use Illuminate\Support\Facades\Route;

// Ruta pública principal
Route::get('/', function () {
    return view('inicio');
})->name('inicio');

// Rutas solo para invitados (no logueados)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'mostrarLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/registro', [AuthController::class, 'mostrarRegistro'])->name('registro');
    Route::post('/registro', [AuthController::class, 'registrar'])->name('registro.post');
    Route::get('/registro/buscar-dni/{dni}', [AuthController::class, 'buscarDniPadron'])->name('registro.buscar_dni');
});

// Cerrar sesión (cualquier usuario autenticado)
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Rutas exclusivas del Psicólogo (Administrador total)
Route::middleware(['auth', 'rol:psicologo'])->prefix('psicologo')->name('psicologo.')->group(function () {
    Route::get('/panel', function () {
        return view('psicologo.panel', [
            'totalPadron' => PadronInstitucional::count(),
            'totalPacientes' => Paciente::count(),
            'citasHoy' => Cita::whereDate('fecha', today())->whereNotIn('estado', ['cancelada', 'reprogramada'])->count(),
            'casosPendientes' => ReporteCaso::where('estado', 'pendiente')->count(),
        ]);
    })->name('panel');
});

// Rutas exclusivas de Estudiantes y Docentes
Route::middleware(['auth', 'rol:estudiante,docente'])->group(function () {
    Route::get('/mi-panel', function () {
        return view('usuario.panel', [
            'paciente' => auth()->user()->paciente,
        ]);
    })->name('panel.usuario');
});