<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;

class NotificacionController extends Controller
{
    public function abrir(Request $request, string $id)
    {
        // Solo permite acceder a las notificaciones del usuario autenticado.
        $notificacion = $request->user()
            ->notifications()
            ->whereKey($id)
            ->firstOrFail();

        $notificacion->markAsRead();

        $pedidoId = data_get($notificacion->data, 'pedido_id');

        if ($pedidoId) {
            if ($request->user()->hasRole('administrador')) {
                return redirect()->route('admin.pedidos.show', $pedidoId);
            }

            if ($request->user()->hasRole('cliente')) {
                return redirect()->route('mis-pedidos.show', $pedidoId);
            }

            if ($request->user()->hasRole('repartidor')) {
                return redirect()->route('repartidor.pedidos.show', $pedidoId);
            }
        }

        return redirect()->back()
            ->with('success', 'Notificación marcada como leída.');
    }

    public function marcarTodas(Request $request)
    {
        $request->user()
            ->unreadNotifications()
            ->update(['read_at' => now()]);

        return redirect()->back()
            ->with('success', 'Todas las notificaciones fueron marcadas como leídas.');
    }
}
