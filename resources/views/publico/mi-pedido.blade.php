<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detalle del pedido | Panadería Marisol</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; color: #493426; background: #f8f1e7; }
        .contenedor { max-width: 850px; margin: 35px auto; padding: 0 18px; }
        .panel { background: #fffefa; border: 1px solid #eadfce; border-radius: 17px; padding: 25px; margin-bottom: 18px; }
        .marca { font-size: 22px; font-weight: 800; color: #70452f; margin-bottom: 20px; }
        h1, h2 { color: #68432f; }
        .dato { color: #806e5e; line-height: 1.7; }
        .estado { display: inline-block; padding: 7px 12px; border-radius: 20px; background: #f3e8d8; color: #765039; font-weight: 700; }
        .estado-entrega { display: inline-flex; align-items: center; gap: 8px; padding: 9px 15px; border-radius: 22px; font-size: 14px; font-weight: 800; margin: 5px 0 12px; }
        .estado-entrega.completado { background: #e5f4e9; color: #287344; }
        .estado-entrega.pendiente { background: #fff3dc; color: #986b20; }
        .estado-entrega .simbolo { font-size: 18px; }
        .seguimiento {
            margin-top: 20px;
            padding: 20px;
            background: #fbf8f3;
            border: 1px solid #eee2d1;
            border-radius: 14px;
        }
        .seguimiento h2 {
            margin: 0 0 7px;
            font-size: 20px;
        }
        .seguimiento-intro {
            margin: 0 0 20px;
            color: #806e5e;
            line-height: 1.5;
        }
        .etapa {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            position: relative;
            min-height: 65px;
        }
        .etapa:not(:last-child)::before {
            content: "";
            position: absolute;
            left: 15px;
            top: 32px;
            width: 2px;
            height: 34px;
            background: #ded8ce;
        }
        .etapa.completada:not(:last-child)::before {
            background: #65a77a;
        }
        .etapa-icono {
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 32px;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #e9e5df;
            color: #8b8175;
            font-weight: 800;
            font-size: 15px;
        }
        .etapa.completada .etapa-icono {
            background: #e1f1e5;
            color: #287344;
        }
        .etapa.actual .etapa-icono {
            background: #f3e2bd;
            color: #8b6120;
            border: 2px solid #c49a61;
        }
        .etapa-texto {
            padding: 5px 0 18px;
        }
        .etapa-texto strong {
            display: block;
            color: #8b8175;
            font-size: 14px;
        }
        .etapa.completada .etapa-texto strong {
            color: #287344;
        }
        .etapa.actual .etapa-texto strong {
            color: #8b6120;
        }
        .etapa-texto small {
            display: block;
            margin-top: 3px;
            color: #938779;
            font-size: 12px;
            line-height: 1.4;
        }
        .etapa.actual .etapa-texto small {
            color: #806e5e;
        }
        @media (max-width: 600px) {
            .seguimiento { padding: 16px; }
        }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 8px; border-bottom: 1px solid #eadfce; text-align: left; }
        th { color: #765039; }
        .derecha { text-align: right; }
        .total { font-size: 22px; font-weight: 800; color: #68432f; }
        .boton { display: inline-block; padding: 12px 17px; border-radius: 10px; background: #765039; color: white; text-decoration: none; font-weight: 700; }
        @media (max-width: 600px) { .contenedor { margin: 20px auto; } .panel { padding: 17px; } th, td { padding: 9px 5px; font-size: 13px; } }
        .pago-historial { margin-top: 10px; }
        .pago-estado { display: inline-block; padding: 5px 9px; border-radius: 20px; font-size: 12px; font-weight: 700; }
        .pago-estado.confirmado { background: #e1f1e5; color: #287344; }
        .pago-estado.pendiente { background: #fff3dc; color: #986b20; }
        .pago-estado.rechazado { background: #fbe5e3; color: #a33b32; }
        .form-reintento { margin-top: 18px; padding: 20px; border: 1px solid #eadfce; border-radius: 13px; background: #fbf8f3; }
        .form-reintento label { display: block; margin: 12px 0 6px; font-weight: 700; color: #68432f; }
        .form-reintento input { width: 100%; padding: 11px; border: 1px solid #d9cbb9; border-radius: 8px; }
        .form-reintento .ayuda { color: #806e5e; font-size: 13px; line-height: 1.5; }
        .boton-enviar { margin-top: 15px; border: 0; cursor: pointer; }
        .alerta-error { padding: 12px; border-radius: 9px; background: #fbe5e3; color: #963d34; margin: 12px 0; }
        .alerta-exito { padding: 12px; border-radius: 9px; background: #e1f1e5; color: #287344; margin: 12px 0; }
    </style>
</head>
<body>
<main class="contenedor">
    <div style="display:flex; justify-content:flex-end; margin-bottom:15px;">
        @include('notificaciones.partials.cliente')
    </div>
    <section class="panel">
        <div class="marca">Panadería Marisol</div>
        <h1>Pedido {{ $pedido->codigo }}</h1>
        @php
    $estadoEntregaCliente = $pedido->estado_entrega ?? 'pendiente_preparacion';
$esDeliveryCliente = $pedido->tipo_entrega === 'delivery';

if ($esDeliveryCliente) {
    $etapasCliente = [
        'Pedido recibido',
        'Preparando pedido',
        'Pedido preparado',
        'En camino',
        'Entregado',
    ];

    if ($pedido->estado_pedido === 'pendiente') {
        $pasoActualCliente = 0;
    } elseif ($estadoEntregaCliente === 'entregado') {
        $pasoActualCliente = 4;
    } elseif ($estadoEntregaCliente === 'en_camino') {
        $pasoActualCliente = 3;
    } elseif ($estadoEntregaCliente === 'listo_despacho') {
        $pasoActualCliente = 2;
    } else {
        $pasoActualCliente = 1;
    }
} else {
    $etapasCliente = [
        'Pedido recibido',
        'Preparando pedido',
        'Listo para recoger',
        'Entregado',
    ];

    if ($pedido->estado_pedido === 'pendiente') {
        $pasoActualCliente = 0;
    } elseif ($estadoEntregaCliente === 'entregado') {
        $pasoActualCliente = 3;
    } elseif ($estadoEntregaCliente === 'listo_despacho') {
        $pasoActualCliente = 2;
    } else {
        $pasoActualCliente = 1;
    }
}
@endphp

<section class="seguimiento">
    <h2>Seguimiento de tu pedido</h2>
    <p class="seguimiento-intro">
        @if($pedido->estado_pedido === 'pendiente')
            Hemos recibido tu pedido y estamos esperando su confirmación.
        @elseif($estadoEntregaCliente === 'entregado')
            ¡Tu pedido fue entregado correctamente!
        @elseif($estadoEntregaCliente === 'en_camino')
            Tu pedido está en camino. Pronto llegará a su destino.
        @elseif($estadoEntregaCliente === 'listo_despacho')
            {{ $esDeliveryCliente ? 'Tu pedido está preparado y listo para salir a reparto.' : 'Tu pedido está listo para recoger en nuestra tienda.' }}
        @else
            Estamos avanzando con tu pedido. Aquí puedes consultar su progreso.
        @endif
    </p>

    <div class="etapas">
        @foreach($etapasCliente as $indiceEtapa => $nombreEtapa)
            @php
                $claseEtapa = $indiceEtapa < $pasoActualCliente
                    ? 'completada'
                    : ($indiceEtapa === $pasoActualCliente ? 'actual' : 'pendiente');
            @endphp

            <div class="etapa {{ $claseEtapa }}">
                <div class="etapa-icono">
                    @if($indiceEtapa < $pasoActualCliente)
                        ✓
                    @elseif($indiceEtapa === $pasoActualCliente)
                        ●
                    @else
                        {{ $indiceEtapa + 1 }}
                    @endif
                </div>
                <div class="etapa-texto">
                    <strong>{{ $nombreEtapa }}</strong>
                    <small>
                        @if($indiceEtapa < $pasoActualCliente)
                            Etapa completada
                        @elseif($indiceEtapa === $pasoActualCliente)
                            @if($pedido->estado_pedido === 'pendiente')
                                Pendiente de confirmación
                            @else
                                Estado actual de tu pedido
                            @endif
                        @else
                            Pendiente
                        @endif
                    </small>
                </div>
            </div>
        @endforeach
    </div>
</section>

        <p class="dato">
            Fecha de registro: {{ $pedido->created_at?->format('d/m/Y H:i') ?? '—' }}<br>
            Fecha de entrega: {{ $pedido->fecha_entrega?->format('d/m/Y') ?? 'Por coordinar' }}<br>
            Tipo de entrega: {{ $pedido->tipo_entrega === 'delivery' ? 'Delivery' : 'Recojo en tienda' }}<br>
            Medio de pago: {{ $pedido->modalidad_pago }}<br>
            Estado del pago: {{ ucfirst($pedido->estado_pago ?? 'pendiente') }}
        </p>

        @if($pedido->tipo_entrega === 'delivery' && $pedido->direccion_entrega)
            <h2>Dirección de entrega</h2>
            <p class="dato">{{ $pedido->direccion_entrega }}</p>
        @endif
    </section>

    <section class="panel">
        <h2>Productos de tu pedido</h2>
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th class="derecha">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pedido->detalles as $detalle)
                    <tr>
                        <td>{{ $detalle->producto_nombre }}</td>
                        <td>{{ $detalle->cantidad }} {{ $detalle->unidad_medida }}</td>
                        <td class="derecha">S/ {{ number_format($detalle->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p class="dato">Observaciones: {{ $pedido->observaciones ?: 'Sin observaciones' }}</p>
        <p class="total derecha">Total: S/ {{ number_format($pedido->total, 2) }}</p>
    </section>

    @if(session('success'))
        <div class="alerta-exito">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alerta-error">{{ session('error') }}</div>
    @endif

    <section class="panel pago-historial">
        <h2>Historial de pagos</h2>

        @if($pedido->pagos->isEmpty())
            <p class="dato">Todavía no hay pagos registrados para este pedido.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Medio</th>
                        <th>Importe</th>
                        <th>Estado</th>
                        <th>Comprobante</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pedido->pagos->sortBy('id') as $pago)
                        <tr>
                            <td>
                                {{ $pago->created_at?->format('d/m/Y H:i') ?? '—' }}
                            </td>
                            <td>{{ $pago->medioPago?->nombre ?? $pago->tipo_pago }}</td>
                            <td>S/ {{ number_format((float) $pago->monto, 2) }}</td>
                            <td>
                                <span class="pago-estado {{ $pago->estado }}">
                                    {{ ucfirst($pago->estado) }}
                                </span>
                            </td>
                            <td>
                                @if($pago->comprobante_archivo)
                                    <a href="{{ route('mis-pedidos.pagos.comprobante', [$pedido, $pago]) }}">
                                        Ver / descargar
                                    </a>
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                        @if($pago->estado === 'rechazado' && $pago->observacion)
                            <tr>
                                <td colspan="5">
                                    <span class="dato">
                                        <strong>Motivo del rechazo:</strong>
                                        {{ $pago->observacion }}
                                    </span>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        @endif

        <p class="dato">
            Pagado y confirmado:
            <strong>S/ {{ number_format($totalPagadoConfirmado, 2) }}</strong>
            <br>
            Saldo pendiente:
            <strong>S/ {{ number_format($saldoPendiente, 2) }}</strong>
        </p>

        @if($puedeReintentarPago)
            <div class="form-reintento">
                <h2>Enviar nuevo pago por Yape</h2>

                <p class="dato">
                    Tu comprobante anterior fue rechazado.
                    Puedes realizar un nuevo pago y adjuntar otro comprobante.
                    El intento anterior permanecerá en tu historial.
                </p>

                @if($ultimoPagoYapeRechazado?->observacion)
                    <p class="alerta-error">
                        <strong>Motivo del rechazo:</strong>
                        {{ $ultimoPagoYapeRechazado->observacion }}
                    </p>
                @endif

                @if($configuracionYape?->numero_yape)
                    <p class="dato">
                        <strong>Número de Yape:</strong>
                        {{ $configuracionYape->numero_yape }}
                    </p>
                @endif

                @if($configuracionYape?->qr_path)
                    <div style="text-align:center;margin:15px 0;">
                        <img
                            src="{{ asset($configuracionYape->qr_path) }}"
                            alt="Código QR de Yape"
                            style="max-width:220px;width:100%;height:auto;border-radius:10px;"
                        >
                    </div>
                @endif

                <form
                    action="{{ route('mis-pedidos.pagos.reintentar', $pedido) }}"
                    method="POST"
                    enctype="multipart/form-data"
                >
                    @csrf

                    <label for="monto">Importe del nuevo pago (S/)</label>
                    <input
                        type="number"
                        name="monto"
                        id="monto"
                        min="0.01"
                        max="{{ number_format($saldoPendiente, 2, '.', '') }}"
                        step="0.01"
                        value="{{ old('monto', number_format($saldoPendiente, 2, '.', '')) }}"
                        required
                    >

                    <p class="ayuda">
                        Puedes realizar un pago parcial o cancelar todo el saldo pendiente.
                        El importe no debe superar S/ {{ number_format($saldoPendiente, 2) }}.
                    </p>

                    @error('monto')
                        <p class="alerta-error">{{ $message }}</p>
                    @enderror

                    <label for="referencia">Número de operación (opcional)</label>
                    <input
                        type="text"
                        name="referencia"
                        id="referencia"
                        maxlength="100"
                        value="{{ old('referencia') }}"
                    >

                    @error('referencia')
                        <p class="alerta-error">{{ $message }}</p>
                    @enderror

                    <label for="comprobante">Nuevo comprobante de Yape</label>
                    <input
                        type="file"
                        name="comprobante"
                        id="comprobante"
                        accept=".jpg,.jpeg,.png,.webp,.pdf"
                        required
                    >

                    <p class="ayuda">
                        Formatos permitidos: JPG, PNG, WEBP o PDF.
                        Tamaño máximo: 5 MB.
                    </p>

                    @error('comprobante')
                        <p class="alerta-error">{{ $message }}</p>
                    @enderror

                    <button type="submit" class="boton boton-enviar">
                        Enviar nuevo comprobante
                    </button>
                </form>
            </div>
        @elseif($pagoYapePendiente ?? false)
            <p class="dato">
                Tienes un comprobante pendiente de revisión.
                Espera la respuesta de la panadería antes de enviar otro.
            </p>
        @endif
    </section>

    <a class="boton" href="{{ route('mis-pedidos.comprobante', $pedido) }}">
        Descargar comprobante PDF
    </a>
    <a class="boton" href="{{ route('mis-pedidos.index') }}">Volver a mis pedidos</a>
</main>
</body>
</html>