<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ConfiguracionPedido;
use Illuminate\Http\Request;

class ConfiguracionPedidosController extends Controller
{
    public function index()
    {
        $configuracion = ConfiguracionPedido::first()
            ?? new ConfiguracionPedido([
                'maximo_sin_adelanto' => 20,
                'porcentaje_adelanto' => 50,
                'pedidos_activos' => true,
                'costo_delivery' => 3.00,
                'delivery_activo' => true,
            ]);

        // El formulario utiliza limite_sin_adelanto,
        // pero en la base de datos el campo se llama maximo_sin_adelanto.
        $configuracion->setAttribute(
            'limite_sin_adelanto',
            $configuracion->maximo_sin_adelanto ?? 20
        );

        return view('configuracion-pedidos.index', compact('configuracion'));
    }

    public function update(Request $request)
    {
        $datos = $request->validate([
            'limite_sin_adelanto' => [
                'required',
                'numeric',
                'min:0',
                'max:100000',
            ],
            'porcentaje_adelanto' => [
                'required',
                'numeric',
                'gt:0',
                'max:100',
            ],
            'costo_delivery' => [
                'required',
                'numeric',
                'min:0',
                'max:1000',
            ],
        ]);

        $configuracion = ConfiguracionPedido::firstOrCreate([]);

        $configuracion->fill([
            'maximo_sin_adelanto' => $datos['limite_sin_adelanto'],
            'porcentaje_adelanto' => $datos['porcentaje_adelanto'],
            'pedidos_activos' => $request->boolean('pedidos_activos'),
            'delivery_activo' => $request->boolean('delivery_activo'),
            'costo_delivery' => $datos['costo_delivery'],
        ]);

        $configuracion->save();

        return redirect()
            ->route('admin.configuracion-pedidos.index')
            ->with('success', 'La configuración de pedidos y adelantos se guardó correctamente.');
    }
}