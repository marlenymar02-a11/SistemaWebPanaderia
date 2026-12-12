<?php

namespace App\Http\Controllers;

use App\Models\Insumo;
use App\Models\Producto;
use App\Models\Receta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RecetaController extends Controller
{
    public function index()
    {
        $recetas = Receta::with([
            'producto.unidadMedida',
            'detalles.insumo.unidadMedida',
        ])
            ->orderByDesc('id')
            ->paginate(10);

        return view('recetas.index', compact('recetas'));
    }

    public function create()
    {
        $productos = Producto::where('activo', true)
            ->orderBy('nombre')
            ->get();

        $insumos = Insumo::with('unidadMedida')
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('recetas.create', compact('productos', 'insumos'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'producto_id' => [
                'required',
                Rule::exists('productos', 'id')->where('activo', true),
                Rule::unique('recetas', 'producto_id'),
            ],
            'nombre' => ['required', 'string', 'max:150'],
            'rendimiento' => ['required', 'numeric', 'gt:0'],
            'descripcion' => ['nullable', 'string'],
            'preparacion' => ['nullable', 'string', 'max:20000'],
            'insumos' => ['required', 'array', 'min:1'],
            'insumos.*.insumo_id' => [
                'required',
                'distinct',
                Rule::exists('insumos', 'id')->where('activo', true),
            ],
            'insumos.*.cantidad' => ['required', 'numeric', 'gt:0'],
        ], [
            'producto_id.exists' => 'El producto seleccionado no existe o está inactivo.',
            'producto_id.unique' => 'Este producto ya tiene una receta registrada.',
            'preparacion.max' => 'La preparación no puede superar los 20000 caracteres.',
            'insumos.*.insumo_id.exists' => 'Uno de los insumos no existe o está inactivo.',
            'insumos.*.insumo_id.distinct' => 'No puedes agregar el mismo insumo más de una vez.',
        ]);

        DB::transaction(function () use ($datos) {
            $receta = Receta::create([
                'producto_id' => $datos['producto_id'],
                'nombre' => $datos['nombre'],
                'rendimiento' => $datos['rendimiento'],
                'descripcion' => $datos['descripcion'] ?? null,
                'preparacion' => $datos['preparacion'] ?? null,
                'activo' => true,
            ]);

            foreach ($datos['insumos'] as $detalle) {
                $receta->detalles()->create([
                    'insumo_id' => $detalle['insumo_id'],
                    'cantidad' => $detalle['cantidad'],
                ]);
            }
        });

        return redirect()
            ->route('recetas.index')
            ->with('success', 'Receta registrada correctamente.');
    }
    public function show(Receta $receta)
    {
        $receta->load([
            'producto.unidadMedida',
            'detalles.insumo.unidadMedida',
            'producciones',
        ]);

        return view('recetas.show', compact('receta'));
    }

    public function edit(Receta $receta)
    {
        $receta->load('detalles');

        $productos = Producto::where('activo', true)
            ->orWhere('id', $receta->producto_id)
            ->orderBy('nombre')
            ->get();

        // Se incluyen los insumos activos y los que ya pertenecen
        // a esta receta, aunque alguno haya sido desactivado.
        $idsInsumosActuales = $receta->detalles
            ->pluck('insumo_id')
            ->all();

        $insumos = Insumo::with('unidadMedida')
            ->where(function ($query) use ($idsInsumosActuales) {
                $query->where('activo', true)
                    ->orWhereIn('id', $idsInsumosActuales);
            })
            ->orderBy('nombre')
            ->get();

        return view('recetas.edit', compact('receta', 'productos', 'insumos'));
    }
    public function update(Request $request, Receta $receta)
    {
        $datos = $request->validate([
            'producto_id' => [
                'required',
                'exists:productos,id',
                Rule::unique('recetas', 'producto_id')->ignore($receta->id),
            ],
            'nombre' => ['required', 'string', 'max:150'],
            'rendimiento' => ['required', 'numeric', 'gt:0'],
            'descripcion' => ['nullable', 'string'],
            'preparacion' => ['nullable', 'string', 'max:20000'],
            'insumos' => ['required', 'array', 'min:1'],
            'insumos.*.insumo_id' => [
                'required',
                'distinct',
                'exists:insumos,id',
            ],
            'insumos.*.cantidad' => ['required', 'numeric', 'gt:0'],
        ], [
            'producto_id.exists' => 'El producto seleccionado no existe.',
            'producto_id.unique' => 'Este producto ya tiene otra receta registrada.',
            'preparacion.max' => 'La preparación no puede superar los 20000 caracteres.',
            'insumos.*.insumo_id.exists' => 'Uno de los insumos no existe.',
            'insumos.*.insumo_id.distinct' => 'No puedes agregar el mismo insumo más de una vez.',
        ]);

        $productoSeleccionado = Producto::findOrFail($datos['producto_id']);

        if (
            !$productoSeleccionado->activo
            && (int) $productoSeleccionado->id !== (int) $receta->producto_id
        ) {
            throw ValidationException::withMessages([
                'producto_id' => 'No puedes asignar una receta a un producto inactivo.',
            ]);
        }

        DB::transaction(function () use ($datos, $receta) {
            $recetaBloqueada = Receta::whereKey($receta->id)
                ->lockForUpdate()
                ->firstOrFail();

            $detallesActuales = $recetaBloqueada->detalles()
                ->lockForUpdate()
                ->get()
                ->keyBy('insumo_id');

            $idsEnviados = collect($datos['insumos'])
                ->pluck('insumo_id')
                ->map(fn ($id) => (int) $id)
                ->all();

            // Bloqueamos los insumos y comprobamos que existan.
            $insumosSeleccionados = Insumo::whereIn('id', $idsEnviados)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($insumosSeleccionados->count() !== count($idsEnviados)) {
                throw ValidationException::withMessages([
                    'insumos' => 'Uno de los insumos seleccionados ya no existe.',
                ]);
            }

            // Un insumo inactivo solo puede conservarse si ya estaba
            // asociado a esta receta antes de la actualización.
            foreach ($idsEnviados as $insumoId) {
                $insumo = $insumosSeleccionados->get($insumoId);

                if (
                    !$insumo->activo
                    && !$detallesActuales->has($insumoId)
                ) {
                    throw ValidationException::withMessages([
                        'insumos' => 'No puedes agregar un insumo nuevo que esté inactivo.',
                    ]);
                }
            }

            $recetaBloqueada->update([
                'producto_id' => $datos['producto_id'],
                'nombre' => $datos['nombre'],
                'rendimiento' => $datos['rendimiento'],
                'descripcion' => $datos['descripcion'] ?? null,
                'preparacion' => $datos['preparacion'] ?? null,
            ]);

            // Eliminamos únicamente los ingredientes que se retiraron.
            foreach ($detallesActuales as $insumoId => $detalleActual) {
                if (!in_array((int) $insumoId, $idsEnviados, true)) {
                    $detalleActual->delete();
                }
            }

            // Conservamos el ID de los ingredientes que permanecen.
            // Solo creamos registros para los ingredientes nuevos.
            foreach ($datos['insumos'] as $detalle) {
                $insumoId = (int) $detalle['insumo_id'];

                if ($detallesActuales->has($insumoId)) {
                    $detallesActuales->get($insumoId)->update([
                        'cantidad' => $detalle['cantidad'],
                    ]);
                } else {
                    $recetaBloqueada->detalles()->create([
                        'insumo_id' => $insumoId,
                        'cantidad' => $detalle['cantidad'],
                    ]);
                }
            }
        });

        return redirect()
            ->route('recetas.index')
            ->with('success', 'Receta actualizada correctamente.');
    }
    public function cambiarEstado(Receta $receta)
    {
        $activada = DB::transaction(function () use ($receta) {
            $recetaBloqueada = Receta::whereKey($receta->id)
                ->lockForUpdate()
                ->firstOrFail();

            // No permitir activar una receta cuyo producto esté inactivo.
            if (
                !$recetaBloqueada->activo &&
                !$recetaBloqueada->producto()->where('activo', true)->exists()
            ) {
                return false;
            }

            $recetaBloqueada->update([
                'activo' => !$recetaBloqueada->activo,
            ]);

            return true;
        });

        if (!$activada) {
            return redirect()
                ->route('recetas.index')
                ->with('error', 'No se puede activar la receta porque su producto está inactivo. Activa primero el producto.');
        }

        return redirect()
            ->route('recetas.index')
            ->with('success', 'Estado de la receta actualizado.');
    }

    /**
     * Eliminar una receta únicamente cuando no tenga producciones vinculadas.
     */
    public function destroy(Receta $receta)
    {
        try {
            DB::transaction(function () use ($receta) {
                $recetaBloqueada = Receta::whereKey($receta->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $producciones = $recetaBloqueada->producciones()
                    ->with('producto')
                    ->orderByDesc('id')
                    ->get();

                if ($producciones->isNotEmpty()) {
                    $referencias = $producciones->map(function ($produccion) {
                        return $produccion->codigo
                            . ' ('
                            . ($produccion->producto->nombre ?? 'Producto no disponible')
                            . ', estado: '
                            . $produccion->estado
                            . ')';
                    })->take(5)->implode('; ');

                    $mensaje = 'No se puede eliminar la receta "'
                        . $recetaBloqueada->nombre
                        . '" porque está vinculada a '
                        . $producciones->count()
                        . ' producción(es).';

                    if ($referencias !== '') {
                        $mensaje .= ' Producciones: ' . $referencias . '.';
                    }

                    if ($producciones->count() > 5) {
                        $mensaje .= ' Se muestran solo las primeras 5.';
                    }

                    $mensaje .= ' Conserva la receta para proteger el historial de producción.';

                    throw ValidationException::withMessages([
                        'receta' => $mensaje,
                    ]);
                }

                // Los detalles se eliminan mediante cascadeOnDelete().
                $recetaBloqueada->delete();
            });
        } catch (ValidationException $e) {
            $mensaje = collect($e->errors())->flatten()->first()
                ?? 'No se pudo eliminar la receta.';

            return redirect()
                ->route('recetas.index')
                ->with('error', $mensaje);
        }

        return redirect()
            ->route('recetas.index')
            ->with('success', 'La receta fue eliminada correctamente.');
    }
}