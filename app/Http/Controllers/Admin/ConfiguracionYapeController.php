<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ConfiguracionPago;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ConfiguracionYapeController extends Controller
{
    public function index()
    {
        $configuracion = ConfiguracionPago::first();

        if (!$configuracion) {
            $configuracion = new ConfiguracionPago([
                'activo' => false,
            ]);
        }

        return view('configuracion-yape.index', compact('configuracion'));
    }

    public function update(Request $request)
    {
        $datos = $request->validate([
            'numero_yape' => ['nullable', 'string', 'max:30'],
            'qr' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'quitar_qr' => ['nullable', 'boolean'],
        ]);

        $configuracion = ConfiguracionPago::firstOrCreate(
            [],
            ['activo' => false]
        );

        $activo = $request->boolean('activo');

        $qrDisponible = $request->hasFile('qr')
            || (!$request->boolean('quitar_qr') && !empty($configuracion->qr_path));

        $numeroDisponible = !empty(trim($datos['numero_yape'] ?? ''));

        if ($activo && !$qrDisponible && !$numeroDisponible) {
            throw ValidationException::withMessages([
                'activo' => 'Para activar Yape, primero registra un número o sube un código QR.',
            ]);
        }

        $rutaAnterior = $configuracion->qr_path;

        if ($request->hasFile('qr')) {
            $directorio = public_path('configuracion-pagos');

            if (!is_dir($directorio) && !mkdir($directorio, 0755, true) && !is_dir($directorio)) {
                throw new \RuntimeException('No se pudo crear la carpeta para el código QR.');
            }

            $archivo = $request->file('qr');
            $nombreArchivo = $archivo->hashName();

            $archivo->move($directorio, $nombreArchivo);

            $configuracion->qr_path = 'configuracion-pagos/' . $nombreArchivo;
        } elseif ($request->boolean('quitar_qr')) {
            $configuracion->qr_path = null;
        }

        $configuracion->numero_yape = $datos['numero_yape'] ?? null;
        $configuracion->activo = $activo;
        $configuracion->save();

        if (
            $rutaAnterior &&
            $rutaAnterior !== $configuracion->qr_path &&
            str_starts_with($rutaAnterior, 'configuracion-pagos/')
        ) {
            $archivoAnterior = public_path(
                'configuracion-pagos/' . basename($rutaAnterior)
            );

            if (is_file($archivoAnterior)) {
                unlink($archivoAnterior);
            }
        }

        return redirect()
            ->route('admin.configuracion-yape.index')
            ->with('success', 'La configuración de Yape se guardó correctamente.');
    }
}