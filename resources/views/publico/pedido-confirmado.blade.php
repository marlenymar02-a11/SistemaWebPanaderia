<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pedido registrado | Panadería Marisol</title>
    <style>
        body { margin:0; min-height:100vh; display:grid; place-items:center; padding:20px; font-family:Arial,sans-serif; color:#493426; background:#f8f1e7; }
        .panel { width:100%; max-width:560px; padding:35px; text-align:center; background:#fffefa; border:1px solid #eadfce; border-radius:20px; box-shadow:0 10px 35px #51351a15; }
        .marca { font-size:22px; font-weight:800; color:#70452f; margin-bottom:25px; }
        h1 { color:#68432f; font-size:27px; }
        .codigo { padding:15px; margin:20px 0; border-radius:12px; background:#f8f0e5; font-size:22px; font-weight:800; letter-spacing:1px; }
        .texto { color:#806e5e; line-height:1.6; }
        .total { font-size:22px; font-weight:800; margin:20px 0; }
        a { display:block; padding:14px; border-radius:11px; background:#765039; color:white; text-decoration:none; font-weight:800; margin-top:22px; }
    </style>
</head>
<body>
    <main class="panel">
        <div class="marca">Panadería Marisol</div>
        <h1>¡Tu pedido fue registrado!</h1>
        <p class="texto">Gracias, {{ $pedido->cliente_nombre }}. Guarda este código para consultar tu pedido.</p>
        <div class="codigo">{{ $pedido->codigo }}</div>
        <div class="total">S/ {{ number_format($pedido->total, 2) }}</div>
        @if($pedido->modalidad_pago === 'Yape')
            <p class="texto">Tu comprobante quedó pendiente de revisión por la administración. El pedido todavía no figura como pagado.</p>
        @else
            <p class="texto">Tu pedido quedó registrado con pago en efectivo pendiente. Pagarás al recoger o recibirlo.</p>
        @endif
        <a href="{{ route('catalogo') }}">Volver al catálogo</a>
    </main>
</body>
</html>