<?php

namespace App\Notifications;

use App\Models\Pedido;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PedidoAsignadoNotification extends Notification
{
    use Queueable;

    protected Pedido $pedido;

    public function __construct(Pedido $pedido)
    {
        $this->pedido = $pedido;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $horaEntrega = $this->pedido->hora_entrega_acordada
            ?: $this->pedido->hora_entrega_solicitada;

        return [
            'titulo' => 'Nuevo pedido asignado',
            'mensaje' => 'Se te ha asignado el pedido ' . $this->pedido->codigo . '.',
            'pedido_id' => $this->pedido->id,
            'codigo' => $this->pedido->codigo,
            'cliente_nombre' => $this->pedido->cliente_nombre,
            'cliente_celular' => $this->pedido->cliente_celular,
            'direccion_entrega' => $this->pedido->direccion_entrega,
            'fecha_entrega' => $this->pedido->fecha_entrega?->format('Y-m-d'),
            'hora_entrega' => $horaEntrega,
        ];
    }

    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}