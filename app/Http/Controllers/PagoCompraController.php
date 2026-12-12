<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\MedioPago;
use App\Services\PagoCompraService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PagoCompraController extends Controller
{
    public function index(Compra $compra)
    {
        $compra->load([
            'proveedor',
            'pagos.usuario',
        ]);

        $totalPagado = (float) $compra->pagos->sum('monto');

        $saldo = max(
            0,
            round((float) $compra->total - $totalPagado, 2)
        );

        $mediosPago = MedioPago::query()
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('compras.pagos.index', compact(
            'compra',
            'totalPagado',
            'saldo',
            'mediosPago'
        ));
    }

    public function store(
        Request $request,
        Compra $compra,
        PagoCompraService $pagoCompraService
    ) {
        $mediosActivos = MedioPago::query()
            ->where('activo', true)
            ->pluck('nombre')
            ->all();

        $datos = $request->validate([
            'fecha_pago' => [
                'required',
                'date',
            ],
            'monto' => [
                'required',
                'numeric',
                'gt:0',
                'decimal:0,2',
            ],
            'medio_pago' => [
                'required',
                Rule::in($mediosActivos),
            ],
            'referencia' => [
                'nullable',
                'string',
                'max:100',
            ],
            'observacion' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $pagoCompraService->registrar($compra, $datos);

        return redirect()
            ->route('compras.pagos.index', $compra)
            ->with('success', 'El pago se registró correctamente.');
    }
}