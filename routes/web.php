<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DisponibilidadController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\PadronController;
use App\Http\Controllers\UsuarioCitaController;
use App\Models\Cita;
use App\Models\Paciente;
use App\Models\PadronInstitucional;
use App\Models\ReporteCaso;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'mostrarLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/registro', [AuthController::class, 'mostrarRegistro'])->name('registro');
    Route::post('/registro', [AuthController::class, 'registrar'])->name('registro.post');
    Route::get('/registro/buscar-dni/{dni}', [AuthController::class, 'buscarDniPadron'])->name('registro.buscar_dni');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'rol:psicologo'])->prefix('psicologo')->name('psicologo.')->group(function () {
    Route::get('/panel', function () {
        return view('psicologo.panel', [
            'totalPadron' => PadronInstitucional::count(),
            'totalPacientes' => Paciente::count(),
            'citasHoy' => Cita::whereDate('fecha', today())->whereNotIn('estado', ['cancelada', 'reprogramada'])->count(),
            'casosPendientes' => ReporteCaso::where('estado', 'pendiente')->count(),
        ]);
    })->name('panel');

    Route::get('/padron', [PadronController::class, 'index'])->name('padron.index');
    Route::post('/padron/importar', [PadronController::class, 'importarCsv'])->name('padron.importar');
    Route::get('/padron/plantilla', [PadronController::class, 'descargarPlantilla'])->name('padron.plantilla');
    Route::get('/padron/buscar-dni/{dni}', [PadronController::class, 'buscarPorDni'])->name('padron.buscar_dni');

    Route::resource('pacientes', PacienteController::class)->except(['show']);

    Route::get('/disponibilidad', [DisponibilidadController::class, 'index'])->name('disponibilidad.index');
    Route::post('/disponibilidad', [DisponibilidadController::class, 'actualizar'])->name('disponibilidad.actualizar');
    Route::post('/disponibilidad/excepciones', [DisponibilidadController::class, 'guardarExcepcion'])->name('disponibilidad.excepciones.store');
    Route::delete('/disponibilidad/excepciones/{excepcion}', [DisponibilidadController::class, 'eliminarExcepcion'])->name('disponibilidad.excepciones.destroy');
});

Route::middleware(['auth', 'rol:estudiante,docente'])->group(function () {
    Route::get('/mi-panel', function () {
        $paciente = auth()->user()->paciente;
        $proximaCita = $paciente
            ? Cita::where('paciente_id', $paciente->id)
                ->whereDate('fecha', '>=', today())
                ->whereIn('estado', ['reservada', 'confirmada'])
                ->orderBy('fecha')
                ->orderBy('hora_inicio')
                ->first()
            : null;

        return view('usuario.panel', compact('paciente', 'proximaCita'));
    })->name('panel.usuario');

    Route::get('/citas/reservar', [UsuarioCitaController::class, 'reservar'])->name('citas.reservar');
    Route::get('/citas/bloques-disponibles', [UsuarioCitaController::class, 'bloquesDisponibles'])->name('citas.bloques');
    Route::post('/citas/reservar', [UsuarioCitaController::class, 'store'])->name('citas.store');

    Route::get('/mis-citas', [UsuarioCitaController::class, 'index'])->name('citas.mias');
    Route::put('/mis-citas/{cita}/cancelar', [UsuarioCitaController::class, 'cancelar'])->name('citas.cancelar');
    Route::put('/mis-citas/{cita}/reprogramar', [UsuarioCitaController::class, 'reprogramar'])->name('citas.reprogramar');
});