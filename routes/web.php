<?php

use App\Http\Controllers\ActividadGrupalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DisponibilidadController;
use App\Http\Controllers\FichaClinicaController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\PadronController;
use App\Http\Controllers\PsicologoAgendaController;
use App\Http\Controllers\ReporteCasoController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\UsuarioAdminController;
use App\Http\Controllers\UsuarioCitaController;
use App\Models\Cita;
use App\Models\NotificacionSistema;
use App\Models\Paciente;
use App\Models\PadronInstitucional;
use App\Models\ReporteCaso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::get('/reportar-caso', [ReporteCasoController::class, 'create'])->name('casos.create');
Route::post('/reportar-caso', [ReporteCasoController::class, 'store'])
    ->middleware('throttle:15,1')
    ->name('casos.store');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'mostrarLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/registro', [AuthController::class, 'mostrarRegistro'])->name('registro');
    Route::post('/registro', [AuthController::class, 'registrar'])->name('registro.post');
    Route::get('/registro/buscar-dni/{dni}', [AuthController::class, 'buscarDniPadron'])->name('registro.buscar_dni');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/citas/bloques-disponibles', [UsuarioCitaController::class, 'bloquesDisponibles'])->name('citas.bloques');

    Route::post('/notificaciones/marcar-leidas', function (Request $request) {
        NotificacionSistema::where('user_id', $request->user()->id)
            ->where('leida', false)
            ->update(['leida' => true]);

        return back()->with('exito', 'Notificaciones marcadas como leídas.');
    })->name('notificaciones.leer');
});

Route::middleware(['auth', 'rol:psicologo'])->prefix('psicologo')->name('psicologo.')->group(function () {
    Route::get('/panel', function () {
        $listaCitasHoy = Cita::with('paciente')
            ->whereDate('fecha', today())
            ->whereNotIn('estado', ['cancelada', 'reprogramada'])
            ->orderBy('hora_inicio')
            ->get();

        return view('psicologo.panel', [
            'totalPadron' => PadronInstitucional::count(),
            'totalPacientes' => Paciente::count(),
            'citasHoy' => $listaCitasHoy->count(),
            'casosPendientes' => ReporteCaso::where('estado', 'pendiente')->count(),
            'listaCitasHoy' => $listaCitasHoy,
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

    Route::get('/agenda', [PsicologoAgendaController::class, 'index'])->name('agenda.index');
    Route::post('/agenda', [PsicologoAgendaController::class, 'store'])->name('agenda.store');
    Route::put('/agenda/{cita}/confirmar', [PsicologoAgendaController::class, 'confirmar'])->name('agenda.confirmar');
    Route::put('/agenda/{cita}/no-show', [PsicologoAgendaController::class, 'marcarNoShow'])->name('agenda.noshow');
    Route::put('/agenda/{cita}/cancelar', [PsicologoAgendaController::class, 'cancelar'])->name('agenda.cancelar');

    Route::get('/fichas/{paciente}', [FichaClinicaController::class, 'show'])->name('fichas.show');
    Route::put('/fichas/{paciente}', [FichaClinicaController::class, 'actualizarFicha'])->name('fichas.update');
    Route::post('/fichas/{paciente}/sesiones', [FichaClinicaController::class, 'guardarSesion'])->name('fichas.sesion.store');
    Route::delete('/sesiones/{sesion}', [FichaClinicaController::class, 'eliminarSesion'])->name('fichas.sesion.destroy');

    Route::get('/grupales', [ActividadGrupalController::class, 'index'])->name('grupales.index');
    Route::post('/grupales', [ActividadGrupalController::class, 'store'])->name('grupales.store');
    Route::put('/grupales/{actividad}', [ActividadGrupalController::class, 'update'])->name('grupales.update');
    Route::delete('/grupales/{actividad}', [ActividadGrupalController::class, 'destroy'])->name('grupales.destroy');

    Route::get('/casos', [ReporteCasoController::class, 'indexPsicologo'])->name('casos.index');
    Route::put('/casos/{reporte}', [ReporteCasoController::class, 'actualizarPsicologo'])->name('casos.update');

    Route::get('/usuarios', [UsuarioAdminController::class, 'index'])->name('usuarios.index');
    Route::put('/usuarios/{user}/toggle-activo', [UsuarioAdminController::class, 'toggleActivo'])->name('usuarios.toggle');
    Route::put('/usuarios/{user}/rol', [UsuarioAdminController::class, 'cambiarRol'])->name('usuarios.rol');
    Route::put('/usuarios/{user}/clave', [UsuarioAdminController::class, 'resetPassword'])->name('usuarios.clave');

    // Módulo Reportes PDF/CSV y Auditoría
    Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
    Route::get('/reportes/pdf', [ReporteController::class, 'exportarPdf'])->name('reportes.pdf');
    Route::get('/reportes/csv', [ReporteController::class, 'exportarCsv'])->name('reportes.csv');
    Route::get('/auditoria', [ReporteController::class, 'auditoria'])->name('auditoria');
});

Route::middleware(['auth', 'rol:estudiante,docente'])->group(function () {
    Route::get('/mi-panel', function () {
        $user = auth()->user();
        $paciente = $user->paciente;

        $proximaCita = $paciente
            ? Cita::where('paciente_id', $paciente->id)
                ->whereDate('fecha', '>=', today())
                ->whereIn('estado', ['reservada', 'confirmada'])
                ->orderBy('fecha')
                ->orderBy('hora_inicio')
                ->first()
            : null;

        $notificaciones = NotificacionSistema::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        $noLeidasCount = NotificacionSistema::where('user_id', $user->id)
            ->where('leida', false)
            ->count();

        return view('usuario.panel', compact('paciente', 'proximaCita', 'notificaciones', 'noLeidasCount'));
    })->name('panel.usuario');

    Route::get('/citas/reservar', [UsuarioCitaController::class, 'reservar'])->name('citas.reservar');
    Route::post('/citas/reservar', [UsuarioCitaController::class, 'store'])->name('citas.store');

    Route::get('/mis-citas', [UsuarioCitaController::class, 'index'])->name('citas.mias');
    Route::put('/mis-citas/{cita}/cancelar', [UsuarioCitaController::class, 'cancelar'])->name('citas.cancelar');
    Route::put('/mis-citas/{cita}/reprogramar', [UsuarioCitaController::class, 'reprogramar'])->name('citas.reprogramar');
});