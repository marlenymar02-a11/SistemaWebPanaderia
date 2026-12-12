<?php

namespace App\Http\Controllers;

use App\Models\MedioPago;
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

    public function update(Request $request, MedioPago $medioPago)
    {
        $datos = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:20',
                Rule::unique('medios_pago', 'nombre')->ignore($medioPago->id),
            ],
        ]);

        $medioPago->update([
            'nombre' => trim($datos['nombre']),
        ]);

        return redirect()
            ->route('medios-pago.index')
            ->with('success', 'Medio de pago actualizado correctamente.');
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