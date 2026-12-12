<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #493426;
            font-size: 12px;
        }

        .cabecera {
            text-align: center;
            border-bottom: 2px solid #765039;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .logo {
            display: block;
            width: 85px;
            height: 85px;
            margin: 0 auto 5px auto;
            object-fit: contain;
        }

        .marca {
            font-size: 23px;
            font-weight: bold;
            color: #70452f;
        }

        .subtitulo {
            color: #806e5e;
            margin-top: 5px;
        }

        .codigo {
            font-size: 17px;
            font-weight: bold;
            margin-top: 15px;
        }

        h3 {
            color: #70452f;
            border-bottom: 1px solid #eadfce;
            padding-bottom: 7px;
            margin-top: 22px;
        }

        .datos {
            width: 100%;
            line-height: 1.8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        th {
            background: #f3e8d8;
            color: #68432f;
        }

        th, td {
            border-bottom: 1px solid #eadfce;
            padding: 10px 7px;
            text-align: left;
        }

        .derecha {
            text-align: right;
        }

        .totales {
            width: 55%;
            margin-left: auto;
            margin-top: 15px;
        }

        .totales td {
            padding: 7px;
        }

        .total {
            font-size: 16px;
            font-weight: bold;
            color: #68432f;
        }

        .estado {
            font-weight: bold;
            color: #70452f;
        }

        .nota {
            margin-top: 30px;
            border-top: 1px solid #eadfce;
            padding-top: 12px;
            text-align: center;
            color: #806e5e;
            font-size: 10px;
        }
    
        /* Ajustes para conservar el comprobante en una hoja */
        @page {
            margin: 25px 30px;
        }

        .cabecera {
            position: relative;
        }
        .logo {
            display: block;
            width: 85px;
            height: 85px;
            margin: 0 auto 5px auto;
            object-fit: contain;
        }

        h3 {
            margin-top: 11px;
            margin-bottom: 5px;
            padding-bottom: 4px;
        }

        table {
            margin-top: 5px;
        }

        th, td {
            padding: 5px 6px;
        }

        p {
            margin: 4px 0;
        }

        .nota {
            margin-top: 10px;
            padding-top: 6px;
        }
    </style>
</head>
<body>

<div class="cabecera">
    <img class="logo" src="{{ public_path('images/logo-panaderia.png') }}" alt="Logo Panadería Marisol">
    <div class="marca">Panadería Marisol</div>
    <div class="subtitulo">Comprobante de pedido</div>
    <div class="codigo">{{ $pedido->codigo }}</div>
</div>

<h3>Datos del cliente</h3>

<table class="datos">
    <tr>
        <td><strong>Cliente:</strong> {{ $pedido->cliente_nombre }}</td>
        <td><strong>Celular:</strong> {{ $pedido->cliente_celular }}</td>
    </tr>
    <tr>
        <td><strong>Fecha del pedido:</strong> {{ $pedido->created_at?->format('d/m/Y H:i') ?? '—' }}</td>
        <td><strong>Fecha de entrega:</strong> {{ $pedido->fecha_entrega?->format('d/m/Y') ?? 'Por coordinar' }}</td>
    </tr>
    <tr>
        <td><strong>Entrega:</strong> {{ $pedido->tipo_entrega === 'delivery' ? 'Delivery' : 'Recojo en tienda' }}</td>
        <td><strong>Medio de pago:</strong> {{ $pedido->modalidad_pago }}</td>
    </tr>
</table>

@if($pedido->tipo_entrega === 'delivery' && $pedido->direccion_entrega)
    <p><strong>Dirección:</strong> {{ $pedido->direccion_entrega }}</p>
@endif

<h3>Detalle de productos</h3>

<table>
    <thead>
        <tr>
            <th>Producto</th>
            <th>Cantidad</th>
            <th class="derecha">Precio unitario</th>
            <th class="derecha">Subtotal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($pedido->detalles as $detalle)
            <tr>
                <td>{{ $detalle->producto_nombre }}</td>
                <td>{{ $detalle->cantidad }} {{ $detalle->unidad_medida }}</td>
                <td class="derecha">S/ {{ number_format((float) $detalle->precio_unitario, 2) }}</td>
                <td class="derecha">S/ {{ number_format((float) $detalle->subtotal, 2) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<table class="totales">
    <tr>
        <td>Subtotal</td>
        <td class="derecha">S/ {{ number_format((float) $pedido->subtotal, 2) }}</td>
    </tr>
    <tr>
        <td>Costo de entrega</td>
        <td class="derecha">S/ {{ number_format((float) $pedido->costo_entrega, 2) }}</td>
    </tr>
    <tr>
        <td class="total">TOTAL</td>
        <td class="derecha total">S/ {{ number_format((float) $pedido->total, 2) }}</td>
    </tr>
    <tr>
        <td>Monto pagado</td>
        <td class="derecha">S/ {{ number_format((float) $pedido->monto_pagado, 2) }}</td>
    </tr>
    <tr>
        <td>Saldo pendiente</td>
        <td class="derecha">S/ {{ number_format((float) $pedido->saldo_pendiente, 2) }}</td>
    </tr>
</table>

<h3>Estado del pedido y pago</h3>

<p>
    <strong>Estado del pedido:</strong>
    <span class="estado">{{ ucfirst($pedido->estado_pedido) }}</span>
</p>

<p>
    <strong>Estado del pago:</strong>
    <span class="estado">{{ ucfirst($pedido->estado_pago) }}</span>
</p>
@php
    $estadoEntrega = $pedido->estado_entrega ?? 'pendiente_preparacion';

    if ($estadoEntrega === 'entregado') {
        $textoEntrega = '✓ ENTREGADO';
    } elseif ($estadoEntrega === 'en_camino') {
        $textoEntrega = 'EN CAMINO';
    } elseif ($estadoEntrega === 'listo_despacho') {
        $textoEntrega = $pedido->tipo_entrega === 'delivery'
            ? 'PEDIDO PREPARADO'
            : 'LISTO PARA RECOGER';
    } elseif (($pedido->estado_pedido ?? '') === 'pendiente') {
        $textoEntrega = 'ESPERANDO CONFIRMACIÓN';
    } else {
        $textoEntrega = 'EN PREPARACIÓN';
    }
@endphp

<p>
    <strong>Estado de entrega:</strong>
    <span class="estado">{{ $textoEntrega }}</span>
</p>

@if($pedido->observaciones)
    <h3>Observaciones</h3>
    <p>{{ $pedido->observaciones }}</p>
@endif

<h3>Registro de pagos</h3>

<table>
    <thead>
        <tr>
            <th>Medio</th>
            <th>Fecha</th>
            <th>Estado</th>
            <th class="derecha">Monto</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pedido->pagos as $pago)
            <tr>
                <td>{{ $pago->medioPago?->nombre ?? $pago->tipo_pago }}</td>
                <td>{{ $pago->pagado_en?->format('d/m/Y H:i') ?? '—' }}</td>
                <td>{{ ucfirst($pago->estado) }}</td>
                <td class="derecha">S/ {{ number_format((float) $pago->monto, 2) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4">No hay pagos registrados.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="nota">
    Panadería Marisol - Comprobante informativo de pedido y pagos.<br>
    No constituye una boleta ni factura electrónica de SUNAT.
</div>

</body>
</html>