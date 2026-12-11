<?php

namespace App\Http\Controllers;

use App\Models\AuditoriaEvento;
use App\Models\Paciente;
use App\Models\PadronInstitucional;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function mostrarLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credenciales = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credenciales, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Credenciales no válidas, intente nuevamente.');
        }

        $user = Auth::user();

        if (!$user->activo) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Tu cuenta está desactivada. Comunícate con el Área de Psicología.');
        }

        $request->session()->regenerate();

        AuditoriaEvento::create([
            'user_id' => $user->id,
            'accion' => 'LOGIN_EXITOSO',
            'entidad' => 'User',
            'entidad_id' => $user->id,
            'detalle' => "Inicio de sesión con rol {$user->rol}.",
            'ip_address' => $request->ip(),
        ]);

        if ($user->esPsicologo()) {
            return redirect()->intended(route('psicologo.panel'))
                ->with('exito', 'Bienvenido(a) al Panel de Psicología.');
        }

        return redirect()->intended(route('panel.usuario'))
            ->with('exito', 'Sesión iniciada correctamente.');
    }

    public function mostrarRegistro(): View
    {
        return view('auth.registro');
    }

    public function buscarDniPadron(string $dni): JsonResponse
    {
        if (!preg_match('/^\d{8}$/', $dni)) {
            return response()->json([
                'encontrado' => false,
                'mensaje' => 'El DNI debe tener exactamente 8 dígitos numéricos.',
            ], 422);
        }

        $registro = PadronInstitucional::where('dni', $dni)->first();

        if (!$registro) {
            return response()->json([
                'encontrado' => false,
                'mensaje' => 'DNI no encontrado en el padrón actual. Puedes completar tus datos manualmente.',
            ], 404);
        }

        return response()->json([
            'encontrado' => true,
            'nombres' => $registro->nombres,
            'apellidos' => $registro->apellidos,
            'tipo_perfil' => $registro->tipo_perfil,
            'carrera' => $registro->carrera,
            'ciclo' => $registro->ciclo,
        ]);
    }

    public function registrar(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'dni' => ['required', 'digits:8', 'unique:pacientes,dni', 'unique:psicologos,dni'],
            'tipo_paciente' => ['required', 'in:estudiante_carrera,estudiante_cbt,docente'],
            'nombres' => ['required', 'string', 'max:80'],
            'apellidos' => ['required', 'string', 'max:80'],
            'carrera' => ['nullable', 'required_if:tipo_paciente,estudiante_carrera', 'string', 'max:120'],
            'ciclo' => ['nullable', 'required_if:tipo_paciente,estudiante_carrera', 'string', 'max:20'],
            'celular' => ['required', 'digits_between:9,15'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'dni.digits' => 'El DNI debe tener exactamente 8 dígitos.',
            'dni.unique' => 'Este DNI ya se encuentra registrado en el sistema.',
            'carrera.required_if' => 'Debes indicar tu programa de estudios o carrera.',
            'ciclo.required_if' => 'Debes indicar tu ciclo académico actual.',
            'email.unique' => 'Este correo ya está registrado.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $rol = $datos['tipo_paciente'] === 'docente' ? 'docente' : 'estudiante';

        $carreraFinal = match ($datos['tipo_paciente']) {
            'estudiante_cbt' => 'CBT - Ciclo Básico Tecnológico',
            'docente' => $datos['carrera'] ?: 'Plana Docente IESTP Túpac Amaru',
            default => $datos['carrera'],
        };

        $cicloFinal = match ($datos['tipo_paciente']) {
            'estudiante_cbt' => 'CBT',
            'docente' => 'Docente',
            default => $datos['ciclo'],
        };

        $user = DB::transaction(function () use ($datos, $rol, $carreraFinal, $cicloFinal, $request) {
            $nuevoUsuario = User::create([
                'name' => trim("{$datos['nombres']} {$datos['apellidos']}"),
                'email' => strtolower($datos['email']),
                'password' => Hash::make($datos['password']),
                'rol' => $rol,
                'activo' => true,
            ]);

            Paciente::create([
                'user_id' => $nuevoUsuario->id,
                'dni' => $datos['dni'],
                'nombres' => trim($datos['nombres']),
                'apellidos' => trim($datos['apellidos']),
                'tipo_paciente' => $datos['tipo_paciente'],
                'carrera' => $carreraFinal,
                'ciclo' => $cicloFinal,
                'celular' => $datos['celular'],
                'correo' => strtolower($datos['email']),
            ]);

            AuditoriaEvento::create([
                'user_id' => $nuevoUsuario->id,
                'accion' => 'USUARIO_REGISTRADO',
                'entidad' => 'User',
                'entidad_id' => $nuevoUsuario->id,
                'detalle' => "Registro de cuenta ({$datos['tipo_paciente']}) con DNI {$datos['dni']}.",
                'ip_address' => $request->ip(),
            ]);

            return $nuevoUsuario;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('panel.usuario')
            ->with('exito', '¡Cuenta creada exitosamente! Ya puedes agendar citas o reportar casos.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $userId = Auth::id();

        if ($userId) {
            AuditoriaEvento::create([
                'user_id' => $userId,
                'accion' => 'LOGOUT',
                'entidad' => 'User',
                'entidad_id' => $userId,
                'detalle' => 'Cierre de sesión voluntario.',
                'ip_address' => $request->ip(),
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('inicio')
            ->with('exito', 'Has cerrado sesión correctamente.');
    }
}