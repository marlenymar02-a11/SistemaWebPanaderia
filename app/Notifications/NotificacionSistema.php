<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NotificacionSistema extends Notification
{
    use Queueable;

    public function __construct(
        public string $titulo,
        public string $mensaje,
        public ?int $pedidoId = null,
        public ?string $codigo = null,
        public string $tipo = 'pedido'
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'titulo' => $this->titulo,
            'mensaje' => $this->mensaje,
            'pedido_id' => $this->pedidoId,
            'codigo' => $this->codigo,
            'tipo' => $this->tipo,
        ];
    }
}
