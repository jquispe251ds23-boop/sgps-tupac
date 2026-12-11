<?php

namespace App\Http\Controllers;

use App\Models\AuditoriaEvento;
use App\Models\PadronInstitucional;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PadronController extends Controller
{
    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->input('buscar', ''));
        $tipo = trim((string) $request->input('tipo_perfil', ''));

        $registros = PadronInstitucional::query()
            ->when($busqueda !== '', function ($query) use ($busqueda) {
                $query->where(function ($q) use ($busqueda) {
                    $q->where('dni', 'like', "%{$busqueda}%")
                        ->orWhere('apellidos', 'ilike', "%{$busqueda}%")
                        ->orWhere('nombres', 'ilike', "%{$busqueda}%")
                        ->orWhere('carrera', 'ilike', "%{$busqueda}%");
                });
            })
            ->when($tipo !== '', fn($query) => $query->where('tipo_perfil', $tipo))
            ->orderBy('apellidos')
            ->orderBy('nombres')
            ->paginate(15)
            ->withQueryString();

        return view('psicologo.padron.index', compact('registros', 'busqueda', 'tipo'));
    }

    public function descargarPlantilla(): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="plantilla_padron_tupac.csv"',
        ];

        return response()->streamDownload(function () {
            $salida = fopen('php://output', 'w');
            // BOM UTF-8 para que Excel abra tildes y ñ correctamente
            fwrite($salida, "\xEF\xBB\xBF");
            fputcsv($salida, ['dni', 'nombres', 'apellidos', 'tipo_perfil', 'carrera', 'ciclo', 'celular', 'correo_institucional'], ';');
            fputcsv($salida, ['71223344', 'Juan Carlos', 'Quispe Mamani', 'estudiante_carrera', 'Desarrollo de Sistemas de Información', 'IV Ciclo', '984112233', '71223344@istta.edu.pe'], ';');
            fputcsv($salida, ['72334455', 'Ana Lucía', 'Condori Flores', 'estudiante_cbt', 'CBT - Ciclo Básico Tecnológico', 'CBT', '984223344', '72334455@istta.edu.pe'], ';');
            fputcsv($salida, ['23445566', 'Luis Alberto', 'Paredes Vargas', 'docente', 'Contabilidad', 'Docente', '984334455', 'l.paredes@istta.edu.pe'], ';');
            fclose($salida);
        }, 'plantilla_padron_tupac.csv', $headers);
    }

    public function importarCsv(Request $request): RedirectResponse
    {
        $request->validate([
            'archivo_csv' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ], [
            'archivo_csv.required' => 'Debes seleccionar un archivo CSV.',
            'archivo_csv.mimes' => 'El archivo debe ser formato CSV (.csv o .txt).',
        ]);

        $ruta = $request->file('archivo_csv')->getRealPath();
        $handle = fopen($ruta, 'r');

        if (!$handle) {
            return back()->with('error', 'No se pudo abrir el archivo CSV.');
        }

        // Detectar automáticamente si usa coma (,) o punto y coma (;)
        $primeraLinea = fgets($handle);
        if ($primeraLinea === false) {
            fclose($handle);
            return back()->with('error', 'El archivo CSV está vacío.');
        }

        $delimitador = substr_count($primeraLinea, ';') > substr_count($primeraLinea, ',') ? ';' : ',';
        rewind($handle);

        $procesados = 0;
        $omitidos = 0;
        $numeroFila = 0;

        DB::transaction(function () use ($handle, $delimitador, &$procesados, &$omitidos, &$numeroFila) {
            while (($fila = fgetcsv($handle, 2000, $delimitador)) !== false) {
                $numeroFila++;

                if (count($fila) < 4) {
                    $omitidos++;
                    continue;
                }

                // Limpiar BOM UTF-8 y convertir codificación Windows-1252 si viene de Excel
                $fila = array_map(function ($celda) {
                    $limpia = preg_replace('/^\xEF\xBB\xBF/', '', trim((string) $celda));
                    return mb_check_encoding($limpia, 'UTF-8')
                        ? $limpia
                        : mb_convert_encoding($limpia, 'UTF-8', 'Windows-1252');
                }, $fila);

                // Saltar fila de encabezados
                if ($numeroFila === 1 && strtolower($fila[0]) === 'dni') {
                    continue;
                }

                $dni = preg_replace('/\D/', '', $fila[0]);
                $nombres = $fila[1] ?? '';
                $apellidos = $fila[2] ?? '';
                $tipoPerfil = strtolower($fila[3] ?? '');

                if (
                    !preg_match('/^\d{8}$/', $dni) || $nombres === '' || $apellidos === ''
                    || !in_array($tipoPerfil, ['estudiante_carrera', 'estudiante_cbt', 'docente'], true)
                ) {
                    $omitidos++;
                    continue;
                }

                $celular = isset($fila[6]) ? (preg_replace('/\D/', '', $fila[6]) ?: null) : null;

                PadronInstitucional::updateOrCreate(
                    ['dni' => $dni],
                    [
                        'nombres' => mb_substr($nombres, 0, 80),
                        'apellidos' => mb_substr($apellidos, 0, 80),
                        'tipo_perfil' => $tipoPerfil,
                        'carrera' => isset($fila[4]) && $fila[4] !== '' ? mb_substr($fila[4], 0, 120) : null,
                        'ciclo' => isset($fila[5]) && $fila[5] !== '' ? mb_substr($fila[5], 0, 20) : null,
                        'celular' => $celular ? mb_substr($celular, 0, 15) : null,
                        'correo_institucional' => isset($fila[7]) && $fila[7] !== '' ? mb_substr(strtolower($fila[7]), 0, 120) : null,
                    ]
                );

                $procesados++;
            }
        });

        fclose($handle);

        AuditoriaEvento::create([
            'user_id' => $request->user()->id,
            'accion' => 'PADRON_CSV_IMPORTADO',
            'entidad' => 'PadronInstitucional',
            'entidad_id' => null,
            'detalle' => "Importación CSV: {$procesados} registros guardados/actualizados, {$omitidos} filas omitidas.",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('exito', "Importación completada: {$procesados} registros procesados y {$omitidos} filas omitidas.");
    }

    public function buscarPorDni(string $dni): JsonResponse
    {
        if (!preg_match('/^\d{8}$/', $dni)) {
            return response()->json(['encontrado' => false, 'mensaje' => 'El DNI debe tener 8 dígitos.'], 422);
        }

        $registro = PadronInstitucional::where('dni', $dni)->first();

        if (!$registro) {
            return response()->json(['encontrado' => false, 'mensaje' => 'No figura en el padrón. Puede ingresar los datos manualmente.'], 404);
        }

        return response()->json([
            'encontrado' => true,
            'nombres' => $registro->nombres,
            'apellidos' => $registro->apellidos,
            'tipo_perfil' => $registro->tipo_perfil,
            'carrera' => $registro->carrera,
            'ciclo' => $registro->ciclo,
            'celular' => $registro->celular,
            'correo_institucional' => $registro->correo_institucional,
        ]);
    }
}