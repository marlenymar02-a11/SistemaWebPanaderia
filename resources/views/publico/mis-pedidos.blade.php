<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mis pedidos | Panadería Marisol</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            color: #493426;
            background: #f7f2e9;
        }

        .contenedor {
            width: min(1080px, calc(100% - 36px));
            margin: 38px auto;
        }

        .cabecera {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            flex-wrap: wrap;
            margin-bottom: 28px;
        }

        .marca {
            color: #805334;
            font-size: 15px;
            font-weight: 800;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        h1 {
            margin: 5px 0;
            color: #503522;
            font-size: 30px;
            letter-spacing: -.8px;
        }

        .subtitulo {
            margin: 0;
            color: #8a7868;
            font-size: 14px;
        }

        .acciones-cabecera {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .boton {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 41px;
            padding: 10px 16px;
            border: 1px solid transparent;
            border-radius: 10px;
            background: #805334;
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: background .2s, transform .2s;
        }

        .boton:hover {
            background: #654128;
            transform: translateY(-1px);
        }

        .boton-secundario {
            background: #fffdf9;
            color: #765039;
            border-color: #e8dccb;
        }

        .boton-secundario:hover {
            background: #f5ecdf;
            color: #654128;
        }

        .pedido {
            margin-bottom: 18px;
            padding: 23px;
            background: #fffefa;
            border: 1px solid #eadfce;
            border-radius: 17px;
            box-shadow: 0 5px 20px rgba(75, 48, 26, .045);
        }

        .pedido-cabecera {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            flex-wrap: wrap;
            padding-bottom: 17px;
            border-bottom: 1px solid #f0e8dc;
        }

        .etiqueta {
            display: block;
            margin-bottom: 5px;
            color: #9a8876;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .codigo {
            color: #67432d;
            font-size: 19px;
            font-weight: 800;
        }

        .estado-entrega {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 13px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 800;
        }

        .estado-entrega.completado {
            background: #e8f4e9;
            color: #327344;
        }

        .estado-entrega.pendiente {
            background: #fff2dc;
            color: #94651e;
        }

        .estado-entrega .simbolo {
            font-size: 15px;
        }

        .seguimiento {
            margin: 20px 0;
            padding: 18px 17px 15px;
            background: #fbf8f2;
            border: 1px solid #f0e7d9;
            border-radius: 13px;
        }

        .seguimiento-titulo {
            margin: 0 0 18px;
            color: #68452f;
            font-size: 13px;
            font-weight: 800;
        }

        .pasos {
            display: flex;
            align-items: flex-start;
            width: 100%;
        }

        .paso {
            position: relative;
            display: flex;
            flex: 1;
            flex-direction: column;
            align-items: center;
            min-width: 0;
            text-align: center;
        }

        .paso:not(:last-child)::after {
            position: absolute;
            top: 12px;
            left: calc(50% + 14px);
            z-index: 0;
            width: calc(100% - 28px);
            height: 2px;
            background: #e7ddce;
            content: "";
        }

        .paso.completado:not(:last-child)::after {
            background: #a8c7a5;
        }

        .paso-circulo {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 25px;
            height: 25px;
            border: 2px solid #e4d9c9;
            border-radius: 50%;
            background: #fffefa;
            color: #a18c75;
            font-size: 11px;
            font-weight: 800;
        }

        .paso.completado .paso-circulo {
            border-color: #7fa77c;
            background: #7fa77c;
            color: #fff;
        }

        .paso.actual .paso-circulo {
            border: 2px solid #956b42;
            background: #fff4e4;
            color: #805334;
            box-shadow: 0 0 0 4px rgba(149, 107, 66, .10);
        }

        .paso-texto {
            max-width: 100px;
            margin-top: 8px;
            color: #9a8b7b;
            font-size: 10px;
            font-weight: 600;
            line-height: 1.35;
        }

        .paso.completado .paso-texto,
        .paso.actual .paso-texto {
            color: #67452f;
        }

        .seguimiento-mensaje {
            margin: 17px 0 0;
            padding-top: 13px;
            border-top: 1px solid #eee4d7;
            color: #806e5e;
            font-size: 12px;
            line-height: 1.6;
        }

        .datos-pedido {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin: 18px 0;
        }

        .dato {
            min-width: 0;
        }

        .dato strong {
            display: block;
            margin-top: 5px;
            color: #63452f;
            font-size: 13px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .pedido-pie {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            padding-top: 17px;
            border-top: 1px solid #f0e8dc;
        }

        .total-etiqueta {
            display: block;
            margin-bottom: 3px;
            color: #998674;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .total {
            color: #573a27;
            font-size: 23px;
            font-weight: 850;
        }

        .botones-pedido {
            display: flex;
            gap: 9px;
            flex-wrap: wrap;
        }

        .vacio {
            padding: 55px 22px;
            background: #fffefa;
            border: 1px solid #eadfce;
            border-radius: 17px;
            text-align: center;
        }

        .vacio-icono {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 65px;
            height: 65px;
            margin: 0 auto 17px;
            border-radius: 50%;
            background: #f5ecdf;
            color: #805334;
            font-size: 28px;
        }

        .vacio h2 {
            margin: 0 0 9px;
            color: #573a27;
            font-size: 21px;
        }

        .vacio p {
            margin: 0 0 21px;
            color: #8a7868;
            font-size: 14px;
        }

        .paginacion {
            margin: 25px 0;
        }

        @media (max-width: 700px) {
            .contenedor {
                width: min(100% - 24px, 540px);
                margin: 24px auto;
            }

            .cabecera {
                align-items: flex-start;
            }

            h1 {
                font-size: 25px;
            }

            .pedido {
                padding: 17px;
            }

            .datos-pedido {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 17px 12px;
            }

            .pedido-pie {
                align-items: flex-start;
            }

            .botones-pedido {
                width: 100%;
            }

            .botones-pedido .boton {
                flex: 1;
            }
        }

        @media (max-width: 430px) {
            .acciones-cabecera {
                width: 100%;
            }

            .acciones-cabecera > .boton {
                flex: 1;
            }

            .seguimiento {
                padding: 15px 9px 12px;
            }

            .paso-texto {
                max-width: 68px;
                font-size: 9px;
            }

            .paso:not(:last-child)::after {
                left: calc(50% + 12px);
                width: calc(100% - 24px);
            }

            .pedido-pie {
                flex-direction: column;
            }

            .botones-pedido {
                flex-direction: column;
            }

            .botones-pedido .boton {
                width: 100%;
            }
        }
    </style>
</head>

<body>
<main class="contenedor">

    <header class="cabecera">
        <div>
            <div class="marca">Panadería Marisol</div>
            <h1>Mis pedidos</h1>
            <p class="subtitulo">Consulta tus compras y sigue el progreso de cada pedido.</p>
        </div>

        <div class="acciones-cabecera">
            @include('notificaciones.partials.cliente')
            <a class="boton" href="{{ route('catalogo') }}">
                ← Volver al catálogo
            </a>
        </div>
    </header>

    @forelse($pedidos as $pedido)
        @php
            $estadoEntregaCliente = $pedido->estado_entrega ?? 'pendiente_preparacion';

            if ($pedido->estado_pedido === 'pendiente') {
                $textoEntregaCliente = 'Esperando confirmación';
                $claseEntregaCliente = 'pendiente';
                $simboloEntregaCliente = '◷';
            } elseif ($estadoEntregaCliente === 'entregado') {
                $textoEntregaCliente = 'Entregado';
                $claseEntregaCliente = 'completado';
                $simboloEntregaCliente = '✓';
            } elseif ($estadoEntregaCliente === 'en_camino') {
                $textoEntregaCliente = 'En camino';
                $claseEntregaCliente = 'pendiente';
                $simboloEntregaCliente = '➜';
            } elseif ($estadoEntregaCliente === 'listo_despacho') {
                $textoEntregaCliente = $pedido->tipo_entrega === 'delivery'
                    ? 'Pedido preparado'
                    : 'Listo para recoger';
                $claseEntregaCliente = 'completado';
                $simboloEntregaCliente = '✓';
            } else {
                $textoEntregaCliente = 'Preparando pedido';
                $claseEntregaCliente = 'pendiente';
                $simboloEntregaCliente = '◷';
            }

            if ($pedido->tipo_entrega === 'delivery') {
                $pasosCliente = [
                    'Pedido recibido',
                    'Preparando',
                    'Preparado',
                    'En camino',
                    'Entregado',
                ];

                if ($pedido->estado_pedido === 'pendiente') {
                    $pasoActualCliente = 0;
                } elseif ($estadoEntregaCliente === 'listo_despacho') {
                    $pasoActualCliente = 2;
                } elseif ($estadoEntregaCliente === 'en_camino') {
                    $pasoActualCliente = 3;
                } elseif ($estadoEntregaCliente === 'entregado') {
                    $pasoActualCliente = 4;
                } else {
                    $pasoActualCliente = 1;
                }
            } else {
                $pasosCliente = [
                    'Pedido recibido',
                    'Preparando',
                    'Listo para recoger',
                    'Entregado',
                ];

                if ($pedido->estado_pedido === 'pendiente') {
                    $pasoActualCliente = 0;
                } elseif ($estadoEntregaCliente === 'listo_despacho') {
                    $pasoActualCliente = 2;
                } elseif ($estadoEntregaCliente === 'entregado') {
                    $pasoActualCliente = 3;
                } else {
                    $pasoActualCliente = 1;
                }
            }

            if ($pedido->estado_pedido === 'pendiente') {
                $mensajeSeguimiento = 'Hemos recibido tu pedido. Estamos esperando su confirmación por parte de la panadería.';
            } elseif ($estadoEntregaCliente === 'entregado') {
                $mensajeSeguimiento = 'Tu pedido ha sido entregado. ¡Muchas gracias por comprar en Panadería Marisol!';
            } elseif ($estadoEntregaCliente === 'en_camino') {
                $mensajeSeguimiento = 'Tu pedido está en camino hacia la dirección indicada.';
            } elseif ($estadoEntregaCliente === 'listo_despacho') {
                $mensajeSeguimiento = $pedido->tipo_entrega === 'delivery'
                    ? 'Tu pedido está preparado y listo para salir a reparto.'
                    : 'Tu pedido está listo para recoger en nuestra tienda.';
            } else {
                $mensajeSeguimiento = 'Tu pedido fue confirmado y se encuentra en proceso de preparación.';
            }
        @endphp

        <article class="pedido">
            <div class="pedido-cabecera">
                <div>
                    <span class="etiqueta">Número de pedido</span>
                    <div class="codigo">{{ $pedido->codigo }}</div>
                </div>

                <span class="estado-entrega {{ $claseEntregaCliente }}">
                    <span class="simbolo">{{ $simboloEntregaCliente }}</span>
                    {{ $textoEntregaCliente }}
                </span>
            </div>

            <section class="seguimiento">
                <h2 class="seguimiento-titulo">Seguimiento de tu pedido</h2>

                <div class="pasos">
                    @foreach($pasosCliente as $indice => $paso)
                        @php
                            $pedidoEntregado = $estadoEntregaCliente === 'entregado';
                            $pasoCompletado = $indice < $pasoActualCliente || ($pedidoEntregado && $indice === $pasoActualCliente);
                        @endphp
                        <div class="paso {{ $pasoCompletado ? 'completado' : '' }} {{ (!$pedidoEntregado && $indice === $pasoActualCliente) ? 'actual' : '' }}">
                            <div class="paso-circulo">
                                @if($pasoCompletado)
                                    ✓
                                @else
                                    {{ $indice + 1 }}
                                @endif
                            </div>
                            <span class="paso-texto">{{ $paso }}</span>
                        </div>
                    @endforeach
                </div>

                <p class="seguimiento-mensaje">{{ $mensajeSeguimiento }}</p>
            </section>

            <div class="datos-pedido">
                <div class="dato">
                    <span class="etiqueta">Fecha de registro</span>
                    <strong>{{ $pedido->created_at?->format('d/m/Y H:i') ?? '—' }}</strong>
                </div>

                <div class="dato">
                    <span class="etiqueta">Fecha de entrega</span>
                    <strong>{{ $pedido->fecha_entrega?->format('d/m/Y') ?? 'Por coordinar' }}</strong>
                </div>

                <div class="dato">
                    <span class="etiqueta">Modalidad</span>
                    <strong>{{ $pedido->tipo_entrega === 'delivery' ? 'Delivery' : 'Recojo en tienda' }}</strong>
                </div>

                <div class="dato">
                    <span class="etiqueta">Estado del pago</span>
                    <strong>{{ ucfirst($pedido->estado_pago ?? 'pendiente') }}</strong>
                </div>
            </div>

            <div class="pedido-pie">
                <div>
                    <span class="total-etiqueta">Total del pedido</span>
                    <div class="total">S/ {{ number_format($pedido->total, 2) }}</div>
                </div>

                <div class="botones-pedido">
                    <a class="boton" href="{{ route('mis-pedidos.show', $pedido) }}">
                        Ver detalle
                    </a>

                    <a class="boton boton-secundario" href="{{ route('mis-pedidos.comprobante', $pedido) }}">
                        Descargar PDF
                    </a>
                </div>
            </div>
        </article>
    @empty
        <div class="vacio">
            <div class="vacio-icono">▤</div>
            <h2>Aún no tienes pedidos</h2>
            <p>Cuando realices una compra, aparecerá aquí para que puedas seguirla.</p>
            <a class="boton" href="{{ route('catalogo') }}">Explorar productos</a>
        </div>
    @endforelse

    <div class="paginacion">
        {{ $pedidos->links() }}
    </div>

</main>
</body>
</html>