<style>
    .campana-cliente {
        position: relative;
        display: inline-flex;
        align-items: center;
        font-family: Arial, sans-serif;
        z-index: 200;
    }

    .campana-cliente summary {
        list-style: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        min-width: 42px;
        min-height: 42px;
        padding: 8px 11px;
        border: 1px solid #eee5da;
        border-radius: 30px;
        background: #fff;
        color: #68432f;
        font-size: 19px;
        position: relative;
    }

    .campana-cliente summary::-webkit-details-marker {
        display: none;
    }

    .campana-cliente summary:hover {
        border-color: #c49a61;
        background: #faf7f1;
    }

    .campana-cliente .contador {
        position: absolute;
        top: -6px;
        right: -6px;
        min-width: 19px;
        height: 19px;
        padding: 2px 5px;
        border-radius: 20px;
        background: #c0392b;
        color: #fff;
        font-size: 10px;
        font-weight: 800;
        text-align: center;
        line-height: 15px;
    }

    .campana-cliente .panel-notificaciones {
        position: absolute;
        top: calc(100% + 12px);
        right: 0;
        width: 350px;
        max-width: calc(100vw - 30px);
        background: #fff;
        border: 1px solid #eee5da;
        border-radius: 15px;
        box-shadow: 0 12px 35px rgba(56, 41, 31, .16);
        overflow: hidden;
        color: #493a30;
    }

    .campana-cliente .panel-titulo {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 15px;
        border-bottom: 1px solid #eee5da;
        color: #68432f;
        font-weight: 800;
        font-size: 14px;
    }

    .campana-cliente .nuevas {
        padding: 4px 8px;
        border-radius: 20px;
        background: #f8e8e5;
        color: #b33b2e;
        font-size: 10px;
    }

    .campana-cliente .lista-notificaciones {
        max-height: 350px;
        overflow-y: auto;
    }

    .campana-cliente .notificacion-item {
        display: block;
        padding: 13px 15px;
        border-bottom: 1px solid #f1ece5;
        text-decoration: none;
        color: #493a30;
        transition: background .2s;
    }

    .campana-cliente .notificacion-item:hover {
        background: #faf7f1;
    }

    .campana-cliente .notificacion-item.no-leida {
        background: #fbf5eb;
        border-left: 3px solid #c49a61;
    }

    .campana-cliente .notificacion-item strong {
        display: block;
        margin-bottom: 5px;
        color: #68432f;
        font-size: 13px;
    }

    .campana-cliente .notificacion-item p {
        margin: 0 0 6px;
        color: #766b60;
        font-size: 12px;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .campana-cliente .notificacion-item small {
        color: #a09283;
        font-size: 10px;
    }

    .campana-cliente .sin-notificaciones {
        padding: 27px 15px;
        text-align: center;
        color: #938779;
        font-size: 13px;
    }

    .campana-cliente .acciones-notificaciones {
        padding: 12px;
        border-top: 1px solid #eee5da;
    }

    .campana-cliente .marcar-todas {
        width: 100%;
        padding: 10px;
        border: 1px solid #c49a61;
        border-radius: 9px;
        background: #fff;
        color: #68432f;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .campana-cliente .marcar-todas:hover {
        background: #faf7f1;
    }

    @media (max-width: 600px) {
        .campana-cliente .panel-notificaciones {
            position: fixed;
            top: 145px;
            right: 12px;
            width: 350px;
        }
    }
</style>

@auth
    @if(auth()->user()->hasRole('cliente'))
        @php
            $usuarioNotificacionesCliente = auth()->user();

            $notificacionesNoLeidasCliente = $usuarioNotificacionesCliente
                ->unreadNotifications()
                ->count();

            $notificacionesRecientesCliente = $usuarioNotificacionesCliente
                ->notifications()
                ->latest()
                ->take(7)
                ->get();
        @endphp

        <details class="campana-cliente">
            <summary aria-label="Ver notificaciones" title="Notificaciones">
                <span aria-hidden="true">🔔</span>

                @if($notificacionesNoLeidasCliente > 0)
                    <span class="contador">
                        {{ $notificacionesNoLeidasCliente > 99 ? '99+' : $notificacionesNoLeidasCliente }}
                    </span>
                @endif
            </summary>

            <div class="panel-notificaciones">
                <div class="panel-titulo">
                    <span>Mis notificaciones</span>

                    @if($notificacionesNoLeidasCliente > 0)
                        <span class="nuevas">
                            {{ $notificacionesNoLeidasCliente }} nuevas
                        </span>
                    @endif
                </div>

                <div class="lista-notificaciones">
                    @forelse($notificacionesRecientesCliente as $notificacion)
                        <a href="{{ route('notificaciones.abrir', $notificacion->id) }}"
                           class="notificacion-item {{ is_null($notificacion->read_at) ? 'no-leida' : '' }}">

                            <strong>
                                {{ data_get($notificacion->data, 'titulo', 'Notificación') }}
                            </strong>

                            <p>
                                {{ data_get($notificacion->data, 'mensaje', '') }}
                            </p>

                            <small>
                                {{ $notificacion->created_at->diffForHumans() }}

                                @if(is_null($notificacion->read_at))
                                    · Nueva
                                @endif
                            </small>
                        </a>
                    @empty
                        <div class="sin-notificaciones">
                            🔕<br><br>
                            No tienes notificaciones todavía.
                        </div>
                    @endforelse
                </div>

                @if($notificacionesNoLeidasCliente > 0)
                    <div class="acciones-notificaciones">
                        <form action="{{ route('notificaciones.marcar-todas') }}"
                              method="POST">
                            @csrf

                            <button type="submit" class="marcar-todas">
                                Marcar todas como leídas
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </details>
    @endif
@endauth