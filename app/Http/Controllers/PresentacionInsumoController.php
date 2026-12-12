<?php

namespace App\Http\Controllers;

use App\Models\Insumo;
use App\Models\PresentacionInsumo;
use App\Models\UnidadMedida;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PresentacionInsumoController extends Controller
{
    public function index(Insumo $insumo)
    {
        $presentaciones = $insumo->presentaciones()
            ->with('unidadMedida')
            ->orderBy('nombre')
            ->paginate(10);

        return view('presentaciones.index', compact('insumo', 'presentaciones'));
    }

    public function indexGeneral()
    {
        $presentaciones = PresentacionInsumo::with([
            'insumo.unidadMedida',
            'unidadMedida',
        ])
            ->orderBy('insumo_id')
            ->orderBy('nombre')
            ->paginate(15);

        return view('presentaciones.general', compact('presentaciones'));
    }    
    public function create(Insumo $insumo)
    {
        $unidades = UnidadMedida::where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('presentaciones.create', compact('insumo', 'unidades'));
    }

    public function store(Request $request, Insumo $insumo)
    {
        $datos = $this->validarDatos($request, $insumo);

        $insumo->presentaciones()->create($datos);

        return redirect()
            ->route('presentaciones.index', $insumo)
            ->with('success', 'Presentación registrada correctamente.');
    }

    public function edit(Insumo $insumo, PresentacionInsumo $presentacion)
    {
        $this->verificarRelacion($insumo, $presentacion);

        $unidades = UnidadMedida::where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('presentaciones.edit', compact(
            'insumo',
            'presentacion',
            'unidades'
        ));
    }

    public function update(
        Request $request,
        Insumo $insumo,
        PresentacionInsumo $presentacion
    ) {
        $this->verificarRelacion($insumo, $presentacion);

        $datos = $this->validarDatos($request, $insumo, $presentacion);

        $presentacion->update($datos);

        return redirect()
            ->route('presentaciones.index', $insumo)
            ->with('success', 'Presentación actualizada correctamente.');
    }

    public function estado(
        Insumo $insumo,
        PresentacionInsumo $presentacion
    ) {
        $this->verificarRelacion($insumo, $presentacion);

        $presentacion->update([
            'activo' => !$presentacion->activo,
        ]);

        return back()->with(
            'success',
            $presentacion->activo
                ? 'Presentación activada correctamente.'
                : 'Presentación desactivada correctamente.'
        );
    }

    public function destroy(
        Insumo $insumo,
        PresentacionInsumo $presentacion
    ) {
        $this->verificarRelacion($insumo, $presentacion);

        // Proteger el historial de compras.
        $utilizadaEnCompras = \App\Models\CompraDetalle::where(
            'presentacion_id',
            $presentacion->id
        )->exists();

        if ($utilizadaEnCompras) {
            return back()->with(
                'error',
                'No se puede eliminar esta presentación porque está registrada en el historial de compras. Puedes desactivarla.'
            );
        }

        $nombre = $presentacion->nombre;

        $presentacion->delete();

        return redirect()
            ->route('presentaciones.index', $insumo)
            ->with(
                'success',
                "La presentación {$nombre} fue eliminada correctamente."
            );
    }
    private function verificarRelacion(
        Insumo $insumo,
        PresentacionInsumo $presentacion
    ): void {
        abort_unless(
            (int) $presentacion->insumo_id === (int) $insumo->id,
            404
        );
    }

    private function validarDatos(
        Request $request,
        Insumo $insumo,
        ?PresentacionInsumo $presentacion = null
    ): array {
        $datos = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('presentaciones_insumo', 'nombre')
                    ->where('insumo_id', $insumo->id)
                    ->ignore($presentacion?->id),
            ],
            'tipo_contenido' => [
                'required',
                Rule::in(['medida', 'unidades', 'compuesta']),
            ],
            'cantidad_contenido' => [
                'nullable',
                'numeric',
                'gt:0',
            ],
            'unidad_medida_id' => [
                'nullable',
                'exists:unidades_medida,id',
            ],
            'unidades_por_presentacion' => [
                'nullable',
                'numeric',
                'gt:0',
            ],
            'gramos_por_unidad' => [
                'nullable',
                'numeric',
                'gt:0',
            ],
        ]);

        $tipo = $datos['tipo_contenido'];
        $unidadBase = $insumo->unidadMedida;

        if (!$unidadBase) {
            throw ValidationException::withMessages([
                'unidad_medida_id' => 'El insumo no tiene una unidad base configurada.',
            ]);
        }

        if ($tipo === 'medida' || $tipo === 'compuesta') {
            if (
                empty($datos['cantidad_contenido']) ||
                empty($datos['unidad_medida_id'])
            ) {
                throw ValidationException::withMessages([
                    'cantidad_contenido' => 'Indica la cantidad y unidad de medida del contenido.',
                ]);
            }

            $unidad = UnidadMedida::where('activo', true)
                ->find($datos['unidad_medida_id']);

            if (!$unidad) {
                throw ValidationException::withMessages([
                    'unidad_medida_id' => 'La unidad seleccionada no está disponible.',
                ]);
            }

            if (
                $unidad->tipo !== $unidadBase->tipo ||
                $this->unidadRaiz($unidad) !== $this->unidadRaiz($unidadBase)
            ) {
                throw ValidationException::withMessages([
                    'unidad_medida_id' => 'La unidad seleccionada no es compatible con la unidad base del insumo.',
                ]);
            }

            if ($tipo === 'medida') {
                $datos['unidades_por_presentacion'] = null;
            } else {
                if ($unidadBase->tipo === 'unidad') {
                    throw ValidationException::withMessages([
                        'tipo_contenido' => 'Para insumos controlados por unidades, utiliza el tipo de presentación Unidades individuales.',
                    ]);
                }

                if (empty($datos['unidades_por_presentacion'])) {
                    throw ValidationException::withMessages([
                        'unidades_por_presentacion' => 'Indica cuántas unidades contiene cada presentación.',
                    ]);
                }
            }

            // El campo antiguo se conserva en la tabla, pero ya no se utiliza
            // para registrar nuevas presentaciones.
            $datos['gramos_por_unidad'] = null;
        }

        if ($tipo === 'unidades') {
            if ($unidadBase->tipo !== 'unidad') {
                throw ValidationException::withMessages([
                    'tipo_contenido' => 'Las unidades individuales requieren un insumo cuya unidad base sea de tipo unidad.',
                ]);
            }

            if (empty($datos['unidades_por_presentacion'])) {
                throw ValidationException::withMessages([
                    'unidades_por_presentacion' => 'Indica cuántas unidades contiene cada presentación.',
                ]);
            }

            $datos['cantidad_contenido'] = null;
            $datos['unidad_medida_id'] = null;
            $datos['gramos_por_unidad'] = null;
        }

        return $datos;
    }

    private function unidadRaiz(UnidadMedida $unidad): int
    {
        return $unidad->unidad_base_id
            ? (int) $unidad->unidad_base_id
            : (int) $unidad->id;
    }
}
