<?php

namespace App\Http\Controllers;

use App\Models\AuditoriaEvento;
use App\Models\Psicologo;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UsuarioAdminController extends Controller
{
    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->input('buscar', ''));
        $rol = trim((string) $request->input('rol', ''));
        $estado = $request->input('activo', '');

        $usuarios = User::with(['paciente', 'psicologo'])
            ->when($busqueda !== '', function ($query) use ($busqueda) {
                $query->where(function ($q) use ($busqueda) {
                    $q->where('name', 'ilike', "%{$busqueda}%")
                        ->orWhere('email', 'ilike', "%{$busqueda}%");
                });
            })
            ->when($rol !== '', fn($q) => $q->where('rol', $rol))
            ->when($estado !== '', fn($q) => $q->where('activo', $estado === '1'))
            ->orderBy('rol')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('psicologo.usuarios.index', compact('usuarios', 'busqueda', 'rol', 'estado'));
    }

    public function toggleActivo(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'No puedes desactivar tu propia cuenta mientras estás conectado.');
        }

        $user->update(['activo' => !$user->activo]);
        $nuevoEstado = $user->activo ? 'activada' : 'desactivada';

        AuditoriaEvento::create([
            'user_id' => $request->user()->id,
            'accion' => $user->activo ? 'USUARIO_ACTIVADO' : 'USUARIO_DESACTIVADO',
            'entidad' => 'User',
            'entidad_id' => $user->id,
            'detalle' => "Cuenta de {$user->email} {$nuevoEstado} mediante borrado lógico (HU-02).",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('exito', "La cuenta de {$user->name} fue {$nuevoEstado} correctamente.");
    }

    public function cambiarRol(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'No puedes cambiar tu propio rol.');
        }

        $datos = $request->validate([
            'rol' => ['required', 'in:psicologo,docente,estudiante'],
        ]);

        DB::transaction(function () use ($user, $datos, $request) {
            $rolAnterior = $user->rol;
            $user->update(['rol' => $datos['rol']]);

            // Si es promovido a psicólogo, aseguramos que tenga perfil en tabla psicologos
            if ($datos['rol'] === 'psicologo' && !$user->psicologo) {
                $pac = $user->paciente;
                Psicologo::create([
                    'user_id' => $user->id,
                    'dni' => $pac?->dni ?? str_pad((string) $user->id, 8, '9', STR_PAD_LEFT),
                    'nombres' => $pac?->nombres ?? $user->name,
                    'apellidos' => $pac?->apellidos ?? 'Área Psicología',
                    'especialidad' => 'Psicología Educativa',
                    'celular' => $pac?->celular,
                    'activo' => true,
                ]);
            }

            AuditoriaEvento::create([
                'user_id' => $request->user()->id,
                'accion' => 'USUARIO_ROL_ACTUALIZADO',
                'entidad' => 'User',
                'entidad_id' => $user->id,
                'detalle' => "Cambio de rol para {$user->email}: {$rolAnterior} -> {$datos['rol']}.",
                'ip_address' => $request->ip(),
            ]);
        });

        return back()->with('exito', "Rol actualizado a '{$datos['rol']}' para {$user->name}.");
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $datos = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.min' => 'La nueva contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $user->update(['password' => Hash::make($datos['password'])]);

        AuditoriaEvento::create([
            'user_id' => $request->user()->id,
            'accion' => 'USUARIO_CLAVE_RESTABLECIDA',
            'entidad' => 'User',
            'entidad_id' => $user->id,
            'detalle' => "Contraseña restablecida por el administrador para {$user->email}.",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('exito', "Contraseña actualizada para {$user->name}.");
    }
}