<?php

namespace App\Http\Controllers;

use App\Models\MedioPago;
use App\Models\PagoCompra;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MedioPagoController extends Controller
{
    public function index()
    {
        $mediosPago = MedioPago::query()
            ->orderBy('nombre')
            ->get();

        return view('medios_pago.index', compact('mediosPago'));
    }

    public function show(MedioPago $medioPago)
    {
        $cantidadPagos = PagoCompra::query()
            ->where('medio_pago', $medioPago->nombre)
            ->count();

        return view('medios_pago.show', compact(
            'medioPago',
            'cantidadPagos'
        ));
    }

    public function create()
    {
        return redirect()->route('medios-pago.index');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:20',
                'unique:medios_pago,nombre',
            ],
        ]);

        MedioPago::create([
            'nombre' => trim($datos['nombre']),
            'activo' => true,
        ]);

        return redirect()
            ->route('medios-pago.index')
            ->with('success', 'Medio de pago registrado correctamente.');
    }

    public function edit(MedioPago $medioPago)
    {
        return view('medios_pago.edit', compact('medioPago'));
    }

    public function update(Request $request, MedioPago $medioPago)
    {
        $datos = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:20',
                Rule::unique('medios_pago', 'nombre')->ignore($medioPago->id),
            ],
            'instrucciones' => ['nullable', 'string', 'max:2000'],
            'requiere_comprobante' => ['nullable', 'boolean'],
            'pago_al_recibir' => ['nullable', 'boolean'],
        ]);

        $medioPago->update([
            'nombre' => trim($datos['nombre']),
            'instrucciones' => $datos['instrucciones'] ?? null,
            'requiere_comprobante' => $request->boolean('requiere_comprobante'),
            'pago_al_recibir' => $request->boolean('pago_al_recibir'),
        ]);

        return redirect()
            ->route('medios-pago.show', $medioPago)
            ->with('success', 'Medio de pago actualizado correctamente.');
    }
public function destroy(MedioPago $medioPago)
    {
        $tienePagos = PagoCompra::query()
            ->where('medio_pago', $medioPago->nombre)
            ->exists();

        if ($tienePagos) {
            return redirect()
                ->route('medios-pago.index')
                ->with(
                    'error',
                    'No se puede eliminar este medio de pago porque tiene pagos de compras registrados. Puedes desactivarlo.'
                );
        }

        $nombre = $medioPago->nombre;

        $medioPago->delete();

        return redirect()
            ->route('medios-pago.index')
            ->with(
                'success',
                "El medio de pago {$nombre} se eliminó correctamente."
            );
    }

    public function cambiarEstado(MedioPago $medioPago)
    {
        $medioPago->update([
            'activo' => !$medioPago->activo,
        ]);

        return redirect()
            ->route('medios-pago.index')
            ->with(
                'success',
                $medioPago->activo
                    ? 'Medio de pago activado correctamente.'
                    : 'Medio de pago desactivado correctamente.'
            );
    }
}