<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Notifications\NotificacionSistema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RepartidorController extends Controller
{
    /**
     * Mostrar únicamente los pedidos asignados al repartidor autenticado.
     */
    public function index(Request $request)
    {
        $pedidos = Pedido::with('detalles')
            ->where('repartidor_id', $request->user()->id)
            ->where('tipo_entrega', 'delivery')
            ->where('estado_pedido', 'confirmado')
            ->orderBy('fecha_entrega')
            ->orderBy('hora_entrega_acordada')
            ->orderBy('hora_entrega_solicitada')
            ->get();

        return view('repartidor.pedidos.index', compact('pedidos'));
    }

    /**
     * Mostrar el detalle de un pedido propio.
     */
    public function show(Request $request, Pedido $pedido)
    {
        abort_unless(
            (int) $pedido->repartidor_id === (int) $request->user()->id
            && $pedido->tipo_entrega === 'delivery'
            && $pedido->estado_pedido === 'confirmado',
            404
        );

        $pedido->load('detalles');

        return view('repartidor.pedidos.show', compact('pedido'));
    }

    /**
     * Actualizar el estado de entrega.
     * El repartidor solo puede iniciar y finalizar su entrega.
     */
    public function actualizarEstado(Request $request, Pedido $pedido)
    {
        $reglas = [
            'estado_entrega' => [
                'required',
                'in:en_camino,entregado',
            ],
        ];

        if ($request->input('estado_entrega') === 'entregado') {
            $reglas['foto_entrega'] = [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ];

            $reglas['recibido_por'] = [
                'required',
                'string',
                'max:150',
            ];

            $reglas['observacion_entrega'] = [
                'nullable',
                'string',
                'max:1000',
            ];
        }

        $datos = $request->validate($reglas);

        $estadoAnterior = $pedido->estado_entrega;

        $rutaFoto = null;

        if ($datos['estado_entrega'] === 'entregado') {
            $rutaFoto = $request->file('foto_entrega')
                ->store('entregas', 'entregas');

            if (!$rutaFoto) {
                return back()->with('error', 'No se pudo guardar la fotografía.');
            }
        }

        try {
            $resultado = DB::transaction(function () use (
                $request,
                $pedido,
                $datos,
                $rutaFoto
            ) {
                $pedidoBloqueado = Pedido::whereKey($pedido->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    (int) $pedidoBloqueado->repartidor_id !== (int) $request->user()->id
                    || $pedidoBloqueado->tipo_entrega !== 'delivery'
                    || $pedidoBloqueado->estado_pedido !== 'confirmado'
                ) {
                    return 'No tienes autorización para modificar este pedido.';
                }

                $actual = $pedidoBloqueado->estado_entrega;
                $nuevo = $datos['estado_entrega'];

                $transiciones = [
                    'listo_despacho' => 'en_camino',
                    'en_camino' => 'entregado',
                ];

                if (($transiciones[$actual] ?? null) !== $nuevo) {
                    return 'El cambio de estado solicitado no está permitido.';
                }

                $pedidoBloqueado->estado_entrega = $nuevo;

                if ($nuevo === 'entregado') {
                    $pedidoBloqueado->constancia_entrega_archivo = $rutaFoto;
                    $pedidoBloqueado->recibido_por = $datos['recibido_por'];
                    $pedidoBloqueado->observacion_entrega =
                        $datos['observacion_entrega'] ?? null;
                    $pedidoBloqueado->entregado_en = now();
                    $pedidoBloqueado->entregado_por_id = $request->user()->id;
                }

                $pedidoBloqueado->save();

                return null;
            });
        } catch (\Throwable $e) {
            if ($rutaFoto) {
                Storage::disk('entregas')->delete($rutaFoto);
            }

            throw $e;
        }

        if ($resultado !== null) {
            if ($rutaFoto) {
                Storage::disk('entregas')->delete($rutaFoto);
            }

            return back()->with('error', $resultado);
        }

        if ($estadoAnterior !== $datos['estado_entrega']) {
            $pedidoNotificacion = $pedido->fresh(['cliente.user']);

            $tituloEntrega = $datos['estado_entrega'] === 'entregado'
                ? 'Pedido entregado'
                : 'Pedido en camino';

            $mensajeEntrega = $datos['estado_entrega'] === 'entregado'
                ? 'Tu pedido ' . $pedido->codigo . ' fue entregado. El repartidor registró la constancia.'
                : 'Tu pedido ' . $pedido->codigo . ' está en camino hacia tu dirección.';

            $pedidoNotificacion?->cliente?->user?->notify(
                new NotificacionSistema(
                    $tituloEntrega,
                    $mensajeEntrega,
                    (int) $pedido->id,
                    $pedido->codigo,
                    'entrega'
                )
            );
        }

        return redirect()
            ->route('repartidor.pedidos.show', $pedido)
            ->with(
                'success',
                $datos['estado_entrega'] === 'en_camino'
                    ? 'La entrega se marcó como en camino.'
                    : 'La entrega se confirmó con su constancia fotográfica.'
            );
    }
}