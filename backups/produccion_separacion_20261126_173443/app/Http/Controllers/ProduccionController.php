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
            'receta_id.exists' => 'La receta seleccionada no existe o está inactiva.',
            'cantidad_producir.required' => 'Debes indicar la cantidad que deseas producir.',
            'cantidad_producir.numeric' => 'La cantidad debe ser numérica.',
            'cantidad_producir.gt' => 'La cantidad que deseas producir debe ser mayor que cero.',
        ]);

        $service->registrar(
            $datos,
            (int) $request->user()->id
        );

        return redirect()
            ->route('producciones.index')
            ->with('success', 'Producción registrada como pendiente. Los inventarios todavía no fueron modificados.');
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
        Request $request,
        Produccion $produccion,
        ProduccionService $service
    ) {
        $datos = $request->validate([
            'cantidad_elaborada' => [
                'required',
                'numeric',
                'min:0',
                'max:9999999999.9999',
            ],
            'cantidad_defectuosa' => [
                'required',
                'numeric',
                'min:0',
                'lte:cantidad_elaborada',
                'max:9999999999.9999',
            ],
        ], [
            'cantidad_elaborada.required' => 'Debes indicar cuántas unidades se elaboraron realmente.',
            'cantidad_elaborada.numeric' => 'La cantidad elaborada debe ser numérica.',
            'cantidad_elaborada.min' => 'La cantidad elaborada no puede ser negativa.',
            'cantidad_defectuosa.required' => 'Debes indicar cuántas unidades resultaron defectuosas.',
            'cantidad_defectuosa.numeric' => 'La cantidad defectuosa debe ser numérica.',
            'cantidad_defectuosa.min' => 'La cantidad defectuosa no puede ser negativa.',
            'cantidad_defectuosa.lte' => 'Las unidades defectuosas no pueden superar las unidades elaboradas.',
        ]);

        $service->finalizar(
            $produccion->id,
            (int) $request->user()->id,
            $datos
        );

        return redirect()
            ->route('producciones.show', $produccion)
            ->with('success', 'Producción finalizada. Se descontaron los ingredientes y se agregó al inventario únicamente el producto en buen estado.');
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