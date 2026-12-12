<?php

namespace App\Http\Controllers;

use App\Models\Produccion;
use App\Models\Receta;
use App\Services\ProduccionService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProduccionController extends Controller
{
    public function index()
    {
        $producciones = Produccion::with([
            'producto',
            'receta',
            'usuario',
        ])
            ->orderByDesc('id')
            ->paginate(12);

        return view('producciones.index', compact('producciones'));
    }

    public function create()
    {
        $recetas = Receta::with([
            'producto.unidadMedida',
            'detalles.insumo.unidadMedida',
        ])
            ->where('activo', true)
            ->whereHas('detalles')
            ->whereHas('producto', function ($query) {
                $query->where('activo', true);
            })
            ->orderBy('nombre')
            ->get();

        return view('producciones.create', compact('recetas'));
    }

    public function store(Request $request, ProduccionService $service)
    {
        $datos = $request->validate([
            'receta_id' => [
                'required',
                Rule::exists('recetas', 'id')->where('activo', true),
            ],
            'cantidad_producir' => [
                'required',
                'numeric',
                'gt:0',
                'max:9999999999.9999',
            ],
            'observaciones' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'receta_id.required' => 'Debes seleccionar una receta.',
            'receta_id.exists' => 'La receta seleccionada no existe o esta inactiva.',
            'cantidad_producir.required' => 'Debes indicar la cantidad que deseas producir.',
            'cantidad_producir.numeric' => 'La cantidad debe ser numerica.',
            'cantidad_producir.gt' => 'La cantidad debe ser mayor que cero.',
        ]);

        $service->registrar(
            $datos,
            (int) $request->user()->id
        );

        return redirect()
            ->route('producciones.index')
            ->with('success', 'Produccion registrada como pendiente. Los inventarios todavia no fueron modificados.');
    }


    /**
     * Mostrar el formulario para editar una produccion pendiente.
     */
    public function edit(Produccion $produccion)
    {
        if ($produccion->estado !== 'pendiente') {
            return redirect()
                ->route('producciones.show', $produccion)
                ->with('info', 'Solo se pueden editar producciones pendientes.');
        }

        $recetas = Receta::with([
            'producto.unidadMedida',
            'detalles.insumo.unidadMedida',
        ])
            ->where('activo', true)
            ->whereHas('detalles')
            ->whereHas('producto', function ($query) {
                $query->where('activo', true);
            })
            ->orderBy('nombre')
            ->get();

        $produccion->load([
            'detalles.insumo',
        ]);

        return view('producciones.edit', compact('produccion', 'recetas'));
    }

    /**
     * Actualizar una produccion pendiente sin modificar inventarios.
     */
    public function update(
        Request $request,
        Produccion $produccion,
        ProduccionService $service
    ) {
        $datos = $request->validate([
            'receta_id' => [
                'required',
                Rule::exists('recetas', 'id')->where('activo', true),
            ],
            'cantidad_producir' => [
                'required',
                'numeric',
                'gt:0',
                'max:9999999999.9999',
            ],
            'observaciones' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'receta_id.required' => 'Debes seleccionar una receta.',
            'receta_id.exists' => 'La receta seleccionada no existe o esta inactiva.',
            'cantidad_producir.required' => 'Debes indicar la cantidad que deseas producir.',
            'cantidad_producir.numeric' => 'La cantidad debe ser numerica.',
            'cantidad_producir.gt' => 'La cantidad debe ser mayor que cero.',
        ]);

        $service->actualizar($produccion->id, $datos);

        return redirect()
            ->route('producciones.index', $produccion)
            ->with('success', 'La produccion pendiente fue actualizada. Los inventarios no fueron modificados.');
    }
    public function show(Produccion $produccion)
    {
        $produccion->load([
            'producto.unidadMedida',
            'receta',
            'detalles.insumo.unidadMedida',
            'usuario',
            'movimientosInventario.insumo',
            'movimientosInventario.producto',
        ]);

        return view('producciones.show', compact('produccion'));
    }

    /**
     * Mostrar el formulario independiente para cerrar una produccion.
     */
    public function cerrar(Produccion $produccion)
    {
        if ($produccion->estado !== 'pendiente') {
            return redirect()
                ->route('producciones.show', $produccion)
                ->with('info', 'Esta produccion ya fue procesada.');
        }

        $produccion->load([
            'producto.unidadMedida',
            'receta',
            'detalles.insumo.unidadMedida',
            'usuario',
        ]);

        return view('producciones.cerrar', compact('produccion'));
    }

    public function finalizar(
        Request $request,
        Produccion $produccion,
        ProduccionService $service
    ) {
        $datos = $request->validate([
            'cantidad_elaborada' => [
                'required',
                'numeric',
                'min:0.0001',
                'max:9999999999.9999',
            ],

        ], [
            'cantidad_elaborada.required' => 'Debes indicar cuantas unidades se elaboraron realmente.',
            'cantidad_elaborada.numeric' => 'La cantidad elaborada debe ser numerica.',
            'cantidad_elaborada.min' => 'La cantidad elaborada debe ser mayor que cero.',

        ]);

        $service->finalizar(
            $produccion->id,
            (int) $request->user()->id,
            $datos
        );

        return redirect()
            ->route('producciones.show', $produccion)
            ->with('success', 'Produccion finalizada. Se descontaron los ingredientes y solo las unidades buenas ingresaron al inventario.');
    }

    /**
     * Eliminar una produccion cuando sea seguro hacerlo.
     */
    public function destroy(
        Produccion $produccion,
        ProduccionService $service
    ) {
        try {
            $service->eliminar($produccion->id);
        } catch (ValidationException $e) {
            $mensaje = collect($e->errors())->flatten()->first()
                ?? 'No se pudo eliminar la produccion.';

            return redirect()
                ->route('producciones.index')
                ->with('error', $mensaje);
        }

        return redirect()
            ->route('producciones.index')
            ->with('success', 'La produccion fue eliminada correctamente.');
    }
}