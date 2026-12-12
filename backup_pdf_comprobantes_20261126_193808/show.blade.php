@extends('adminlte::page')
@section('title','Detalle de venta')
@section('content_header')<h1>Detalle de venta</h1>@stop
@section('content')
<div class="card card-outline card-primary"><div class="card-header"><h3 class="card-title">{{ $venta->codigo }}</h3><div class="card-tools"><span class="badge badge-{{ $venta->estado==='completada'?'success':'secondary' }}">{{ ucfirst($venta->estado) }}</span></div></div><div class="card-body">
<div class="row"><div class="col-md-3"><strong>Fecha</strong><p>{{ $venta->created_at->format('d/m/Y H:i') }}</p></div><div class="col-md-3"><strong>Cliente</strong><p>{{ $venta->cliente?->user?->name??'Cliente general' }}</p></div><div class="col-md-3"><strong>Atendió</strong><p>{{ $venta->usuario?->name }}</p></div><div class="col-md-3"><strong>Medio de pago</strong><p>{{ $venta->medioPago?->nombre }}</p></div></div>
<div class="table-responsive"><table class="table table-bordered"><thead><tr><th>Producto</th><th>Cantidad</th><th>Precio unitario</th><th>Subtotal</th></tr></thead><tbody>@foreach($venta->detalles as $d)<tr><td>{{ $d->producto_nombre }}</td><td>{{ number_format($d->cantidad,4) }}</td><td>S/ {{ number_format($d->precio_unitario,4) }}</td><td>S/ {{ number_format($d->subtotal,2) }}</td></tr>@endforeach</tbody></table></div>
<div class="text-right"><p>Subtotal: S/ {{ number_format($venta->subtotal,2) }}</p><p>Descuento: S/ {{ number_format($venta->descuento,2) }}</p><h3>Total: S/ {{ number_format($venta->total,2) }}</h3></div>
@if($venta->comprobante)<div class="alert alert-light border"><strong>Comprobante interno:</strong> {{ $venta->comprobante->numero }} — {{ $venta->comprobante->emitido_en->format('d/m/Y H:i') }}<p class="mb-0 small text-muted">No válido como comprobante tributario.</p></div>@endif
@if($venta->estado==='anulada')<div class="alert alert-warning"><strong>Motivo de anulación:</strong> {{ $venta->motivo_anulacion }}<br>Anulada el {{ $venta->anulada_en?->format('d/m/Y H:i') }} por {{ $venta->anulador?->name }}</div>@endif
@if($venta->estado==='completada')
<hr><form method="POST" action="{{ route('ventas.anular',$venta) }}" onsubmit="return confirm('¿Confirmas la anulación? Se devolverá el stock y se registrará un egreso compensatorio en caja.')">@csrf
<div class="form-group"><label>Motivo obligatorio para anular</label><textarea class="form-control" name="motivo_anulacion" minlength="5" maxlength="1000" required></textarea></div><button class="btn btn-danger"><i class="fas fa-ban mr-1"></i> Anular venta</button></form>
@endif
</div></div><a href="{{ route('ventas.index') }}" class="btn btn-secondary">Volver a ventas</a>
@stop