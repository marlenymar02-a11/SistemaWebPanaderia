<?php

namespace App\Http\Controllers;

use App\Models\HistorialCostoInsumo;
use App\Models\Insumo;
use App\Models\MovimientoInventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventarioInicialController extends Controller
{
    private const INVENTARIO_INICIAL = [
        'Harina' => ['cantidad' => 500, 'costo' => 4.0000],
        'Levadura' => ['cantidad' => 25000, 'costo' => 0.0140],
        'Azucar' => ['cantidad' => 100, 'costo' => 3.0000],
        'Sal' => ['cantidad' => 24000, 'costo' => 0.0010],
        'Mantequilla' => ['cantidad' => 200, 'costo' => 0.2500],
    ];

    public function create()
    {
        $insumos = Insumo::whereIn('nombre', array_keys(self::INVENTARIO_INICIAL))
            ->with('unidadMedida')
            ->orderBy('nombre')
            ->get()
            ->map(function ($insumo) {
                $datos = self::INVENTARIO_INICIAL[$insumo->nombre];

                $insumo->cantidad_inicial_sugerida = $datos['cantidad'];
                $insumo->costo_inicial_sugerido = $datos['costo'];

                return $insumo;
            });

        $faltantes = array_diff(
            array_keys(self::INVENTARIO_INICIAL),
            $insumos->pluck('nombre')->all()
        );

        $yaRegistrado = MovimientoInventario::where('origen', 'inventario_inicial')->exists();

        return view('inventario.inicial', compact(
            'insumos',
            'faltantes',
            'yaRegistrado'
        ));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'cantidades' => ['required', 'array'],
            'cantidades.*' => ['required', 'numeric', 'gt:0', 'max:999999999'],
            'costos' => ['required', 'array'],
            'costos.*' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'observacion' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($datos) {
            if (MovimientoInventario::where('origen', 'inventario_inicial')->exists()) {
                throw ValidationException::withMessages([
                    'inventario' => 'El inventario inicial ya fue registrado. No se puede registrar nuevamente.',
                ]);
            }

            foreach (self::INVENTARIO_INICIAL as $nombre => $sugerencia) {
                $insumo = Insumo::where('nombre', $nombre)
                    ->lockForUpdate()
                    ->first();

                if (!$insumo) {
                    throw ValidationException::withMessages([
                        'inventario' => "No se encontró el insumo {$nombre}.",
                    ]);
                }

                if ((float) $insumo->stock_actual > 0) {
                    throw ValidationException::withMessages([
                        'inventario' => "El insumo {$nombre} ya tiene existencias. No se modificó el inventario.",
                    ]);
                }

                $id = (string) $insumo->id;

                if (!isset($datos['cantidades'][$id], $datos['costos'][$id])) {
                    throw ValidationException::withMessages([
                        'inventario' => "Faltan datos para el insumo {$nombre}.",
                    ]);
                }

                $cantidad = (float) $datos['cantidades'][$id];
                $costoNuevo = (float) $datos['costos'][$id];
                $costoAnterior = (float) $insumo->costo_unitario;

                if ($cantidad <= 0) {
                    throw ValidationException::withMessages([
                        'inventario' => "La cantidad de {$nombre} debe ser mayor que cero.",
                    ]);
                }

                if (round($costoAnterior, 4) !== round($costoNuevo, 4)) {
                    HistorialCostoInsumo::create([
                        'insumo_id' => $insumo->id,
                        'usuario_id' => Auth::id(),
                        'costo_anterior' => $costoAnterior,
                        'costo_nuevo' => $costoNuevo,
                        'observacion' => 'Costo registrado durante el inventario inicial.',
                    ]);
                }

                $stockAnterior = (float) $insumo->stock_actual;

                $insumo->costo_unitario = $costoNuevo;
                $insumo->stock_actual = $cantidad;
                $insumo->save();

                MovimientoInventario::create([
                    'insumo_id' => $insumo->id,
                    'usuario_id' => Auth::id(),
                    'tipo' => 'entrada',
                    'origen' => 'inventario_inicial',
                    'cantidad' => $cantidad,
                    'stock_anterior' => $stockAnterior,
                    'stock_nuevo' => $cantidad,
                    'observacion' => $datos['observacion']
                        ?? 'Registro de inventario inicial.',
                ]);
            }
        });

        return redirect()
            ->route('inventario.index')
            ->with('success', 'El inventario inicial se registró correctamente.');
    }

    public function costos()
    {
        $insumos = Insumo::with(['unidadMedida', 'costos.usuario'])
            ->orderBy('nombre')
            ->get();

        return view('inventario.costos', compact('insumos'));
    }

    public function actualizarCosto(Request $request, Insumo $insumo)
    {
        $datos = $request->validate([
            'costo_unitario' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'observacion' => ['required', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($datos, $insumo) {
            $insumo = Insumo::whereKey($insumo->id)
                ->lockForUpdate()
                ->firstOrFail();

            $anterior = (float) $insumo->costo_unitario;
            $nuevo = (float) $datos['costo_unitario'];

            if (round($anterior, 4) === round($nuevo, 4)) {
                return;
            }

            HistorialCostoInsumo::create([
                'insumo_id' => $insumo->id,
                'usuario_id' => Auth::id(),
                'costo_anterior' => $anterior,
                'costo_nuevo' => $nuevo,
                'observacion' => $datos['observacion'],
            ]);

            $insumo->costo_unitario = $nuevo;
            $insumo->save();
        });

        return redirect()
            ->route('inventario.costos')
            ->with('success', 'El costo del insumo se actualizó correctamente.');
    }
}