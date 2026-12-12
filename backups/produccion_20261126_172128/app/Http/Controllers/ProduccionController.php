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
        $recetas = Receta::with('producto.unidadMedida')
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
            ],
            'observaciones' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'receta_id.exists' => 'La receta seleccionada no existe o está inactiva.',
            'cantidad_producir.gt' => 'La cantidad que deseas producir debe ser mayor que cero.',
        ]);

        $service->registrar(
            $datos,
            (int) $request->user()->id
        );

        return redirect()
            ->route('producciones.index')
            ->with('success', 'Producción registrada como pendiente.');
    }

    public function show(Produccion $produccion)
    {
        $produccion->load([
            'producto.unidadMedida',
            'receta',
            'detalles.insumo.unidadMedida',
            'usuario',
            'movimientosInventario',
        ]);

        return view('producciones.show', compact('produccion'));
    }

    public function finalizar(
        Produccion $produccion,
        ProduccionService $service
    ) {
        $service->finalizar(
            $produccion->id,
            (int) request()->user()->id
        );

        return redirect()
            ->route('producciones.show', $produccion)
            ->with('success', 'Producción finalizada. El inventario fue actualizado.');
    }

    /**
     * Eliminar una producción cuando sea seguro hacerlo.
     */
    public function destroy(
        Produccion $produccion,
        ProduccionService $service
    ) {
        try {
            $service->eliminar($produccion->id);
        } catch (ValidationException $e) {
            $mensaje = collect($e->errors())->flatten()->first()
                ?? 'No se pudo eliminar la producción.';

            return redirect()
                ->route('producciones.index')
                ->with('error', $mensaje);
        }

        return redirect()
            ->route('producciones.index')
            ->with('success', 'La producción fue eliminada correctamente.');
    }
}