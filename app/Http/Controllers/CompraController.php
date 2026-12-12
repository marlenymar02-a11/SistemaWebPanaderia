<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\Insumo;
use App\Models\PresentacionInsumo;
use App\Models\Proveedor;
use App\Services\CompraService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;

class CompraController extends Controller
{
    public function __construct(
        private CompraService $compraService
    ) {}

    public function index(Request $request)
    {
        $compras = Compra::with(['proveedor', 'usuario'])
            ->withCount(['pagos', 'movimientos'])        
            ->when($request->filled('buscar'), function ($query) use ($request) {
                $buscar = trim($request->buscar);

                $query->where(function ($subquery) use ($buscar) {
                    $subquery->where('codigo', 'like', "%{$buscar}%")
                        ->orWhere('numero_documento', 'like', "%{$buscar}%")
                        ->orWhereHas('proveedor', function ($proveedor) use ($buscar) {
                            $proveedor->where('razon_social', 'like', "%{$buscar}%")
                                ->orWhere('nombre_comercial', 'like', "%{$buscar}%");
                        });
                });
            })
            ->when($request->filled('estado'), function ($query) use ($request) {
                $query->where('estado', $request->estado);
            })
            ->when($request->filled('desde'), function ($query) use ($request) {
                $query->whereDate('fecha_compra', '>=', $request->desde);
            })
            ->when($request->filled('hasta'), function ($query) use ($request) {
                $query->whereDate('fecha_compra', '<=', $request->hasta);
            })
            ->orderByDesc('fecha_compra')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('compras.index', compact('compras'));
    }

    public function create()
    {
        $proveedores = Proveedor::where('activo', true)
            ->orderBy('razon_social')
            ->get();

        $insumos = Insumo::with([
            'unidadMedida',
            'presentaciones' => fn ($query) => $query
                ->with('unidadMedida')
                ->where('activo', true)
                ->orderBy('nombre'),
        ])
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('compras.create', compact(
            'proveedores',
            'insumos'
        ));
    }

    public function store(Request $request)
    {
        $datos = $this->validarCompra($request);

        $compra = $this->compraService->crear(
            $datos,
            (int) $request->user()->id
        );

        return redirect()
            ->route('compras.index')
            ->with('success', 'Compra registrada como pendiente.');
    }

    public function show(Compra $compra)
    {
        $compra->load([
            'proveedor',
            'usuario',
            'detalles.insumo.unidadMedida',
            'detalles.presentacion',
            'movimientos.usuario',
        ]);
        $compra->loadCount(['pagos', 'movimientos']);
        return view('compras.show', compact('compra'));
    }

    public function edit(Compra $compra)
    {
        abort_unless(
            $compra->estado === 'pendiente',
            403,
            'Solo se pueden editar compras pendientes.'
        );

        $compra->load('detalles');

        $proveedores = Proveedor::where('activo', true)
            ->orderBy('razon_social')
            ->get();

        $insumos = Insumo::with([
            'unidadMedida',
            'presentaciones' => fn ($query) => $query
                ->with('unidadMedida')
                ->where('activo', true)
                ->orderBy('nombre'),
        ])
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('compras.edit', compact(
            'compra',
            'proveedores',
            'insumos'
        ));
    }

    public function update(Request $request, Compra $compra)
    {
        $datos = $this->validarCompra($request);

        $this->compraService->actualizar($compra, $datos);

        return redirect()
            ->route('compras.show', $compra)
            ->with('success', 'Compra actualizada correctamente.');
    }

    public function confirmar(Compra $compra)
    {
        $this->compraService->confirmar($compra);

        return redirect()
            ->route('compras.show', $compra)
            ->with('success', 'Compra confirmada. El inventario fue actualizado.');
    }

    public function anular(Request $request, Compra $compra)
    {
        $datos = $request->validate([
            'motivo_anulacion' => [
                'required',
                'string',
                'min:5',
                'max:1000',
            ],
        ]);

        $this->compraService->anular(
            $compra,
            $datos['motivo_anulacion']
        );

        return redirect()
            ->route('compras.show', $compra)
            ->with('success', 'Compra anulada correctamente.');
    }
    public function destroy(Compra $compra)
    {
        try {
            DB::transaction(function () use ($compra) {
                $compra = Compra::whereKey($compra->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($compra->estado === 'confirmada') {
                    throw ValidationException::withMessages([
                        'compra' => 'No se puede eliminar una compra confirmada. Primero debe conservarse su historial de inventario.',
                    ]);
                }

                if (!in_array($compra->estado, ['pendiente', 'anulada'], true)) {
                    throw ValidationException::withMessages([
                        'compra' => 'El estado de esta compra no permite eliminarla.',
                    ]);
                }

                if ($compra->pagos()->exists()) {
                    throw ValidationException::withMessages([
                        'compra' => 'No se puede eliminar esta compra porque tiene pagos registrados. Debe resolverse primero su situación financiera.',
                    ]);
                }

                if ($compra->movimientos()->exists()) {
                    throw ValidationException::withMessages([
                        'compra' => 'No se puede eliminar esta compra porque tiene movimientos de inventario asociados.',
                    ]);
                }

                $compra->delete();
            });
        } catch (ValidationException $e) {
            return redirect()
                ->route('compras.index')
                ->with('error', collect($e->errors())->flatten()->first());
        }

        return redirect()
            ->route('compras.index')
            ->with('success', 'Compra eliminada correctamente.');
    }
    private function validarCompra(Request $request): array
    {
        $datos = $request->validate([
            'proveedor_id' => [
                'required',
                'integer',
                Rule::exists('proveedores', 'id')->where('activo', 1),
            ],
            'fecha_compra' => [
                'required',
                'date',
            ],
            'tipo_documento' => [
                'nullable',
                'string',
                'max:30',
            ],
            'numero_documento' => [
                'nullable',
                'string',
                'max:50',
            ],
            'observaciones' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'detalles' => [
                'required',
                'array',
                'min:1',
            ],
            'detalles.*.insumo_id' => [
                'required',
                'integer',
                Rule::exists('insumos', 'id')->where('activo', 1),
            ],
            'detalles.*.presentacion_id' => [
                'required',
                'integer',
                Rule::exists('presentaciones_insumo', 'id')
                    ->where('activo', 1),
            ],
            'detalles.*.cantidad_presentaciones' => [
                'required',
                'numeric',
                'gt:0',
            ],
            'detalles.*.costo_presentacion' => [
                'required',
                'numeric',
                'gt:0',
            ],
        ], [
            'proveedor_id.exists' => 'Selecciona un proveedor activo.',
            'detalles.*.insumo_id.exists' => 'Uno de los insumos seleccionados no está activo.',
            'detalles.*.presentacion_id.exists' => 'Una de las presentaciones seleccionadas no está activa.',
        ]);

        foreach ($datos['detalles'] as $indice => $detalle) {
            $presentacionValida = PresentacionInsumo::query()
                ->where('id', $detalle['presentacion_id'])
                ->where('insumo_id', $detalle['insumo_id'])
                ->where('activo', true)
                ->exists();

            if (!$presentacionValida) {
                throw ValidationException::withMessages([
                    "detalles.{$indice}.presentacion_id" =>
                        'La presentación seleccionada no corresponde al insumo indicado o está inactiva.',
                ]);
            }
        }

        return $datos;
    }
}
