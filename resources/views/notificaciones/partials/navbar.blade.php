
@auth
    @php
        $usuarioNotificaciones = auth()->user();

        $notificacionesNoLeidas = $usuarioNotificaciones
            ->unreadNotifications()
            ->count();

        $notificacionesRecientes = $usuarioNotificaciones
            ->notifications()
            ->latest()
            ->take(7)
            ->get();
    @endphp

    <li class="nav-item dropdown">
        <a class="nav-link position-relative"
           href="#"
           role="button"
           data-bs-toggle="dropdown"
           aria-expanded="false"
           title="Notificaciones">

            <i class="bi bi-bell fs-5"></i>

            @if ($notificacionesNoLeidas > 0)
                <span class="badge rounded-pill bg-danger position-absolute top-0 start-100 translate-middle">
                    {{ $notificacionesNoLeidas > 99 ? '99+' : $notificacionesNoLeidas }}
                </span>
            @endif
        </a>

        <div class="dropdown-menu dropdown-menu-end shadow"
             style="width: 340px; max-width: 90vw;">

            <div class="d-flex justify-content-between align-items-center px-3 py-2">
                <strong>Notificaciones</strong>

                @if ($notificacionesNoLeidas > 0)
                    <span class="badge bg-primary">
                        {{ $notificacionesNoLeidas }} nuevas
                    </span>
                @endif
            </div>

            <div class="dropdown-divider"></div>

            @forelse ($notificacionesRecientes as $notificacion)
                <a href="{{ route('notificaciones.abrir', $notificacion->id) }}"
                   class="dropdown-item text-wrap py-2
                   {{ is_null($notificacion->read_at) ? 'bg-light' : '' }}">

                    <div class="d-flex align-items-start">
                        <i class="bi bi-bell-fill text-primary me-2 mt-1"></i>

                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between">
                                <strong class="small">
                                    {{ data_get($notificacion->data, 'titulo', 'Notificación') }}
                                </strong>

                                @if (is_null($notificacion->read_at))
                                    <span class="badge bg-primary">Nueva</span>
                                @endif
                            </div>

                            <div class="small text-muted">
                                {{ data_get($notificacion->data, 'mensaje', '') }}
                            </div>

                            <small class="text-secondary">
                                {{ $notificacion->created_at->diffForHumans() }}
                            </small>
                        </div>
                    </div>
                </a>
            @empty
                <div class="text-center text-muted py-4">
                    <i class="bi bi-bell-slash fs-3 d-block mb-2"></i>
                    No tienes notificaciones.
                </div>
            @endforelse

            @if ($notificacionesNoLeidas > 0)
                <div class="dropdown-divider"></div>

                <form action="{{ route('notificaciones.marcar-todas') }}"
                      method="POST"
                      class="px-3 py-2">
                    @csrf

                    <button type="submit"
                            class="btn btn-sm btn-outline-primary w-100">
                        Marcar todas como leídas
                    </button>
                </form>
            @endif
        </div>
    </li>
@endauth
