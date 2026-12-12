<?php

namespace App\Http\Controllers;

use App\Models\Caja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        [$desde, $hasta] = $this->obtenerFechas($request);

        $datos = $this->construirReporte($desde, $hasta);

        return view('reportes.index', array_merge(
            $datos,
            compact('desde', 'hasta')
        ));
    }

    public function exportar(Request $request)
    {
        [$desde, $hasta] = $this->obtenerFechas($request);

        $datos = $this->construirReporte($desde, $hasta);

        $nombre = "reporte_panaderia_{$desde}_{$hasta}.csv";

        return response()->streamDownload(function () use ($datos, $desde, $hasta) {
            $salida = fopen('php://output', 'w');

            // BOM para facilitar la apertura correcta en Excel.
            fwrite($salida, "\xEF\xBB\xBF");

            fputcsv($salida, ['REPORTE GENERAL - PANADERIA'], ';');
            fputcsv($salida, ['Desde', $desde], ';');
            fputcsv($salida, ['Hasta', $hasta], ';');
            fputcsv($salida, [], ';');

            fputcsv($salida, ['RESUMEN FINANCIERO'], ';');
            fputcsv($salida, ['Indicador', 'Valor'], ';');
            fputcsv($salida, ['Ventas completadas', $datos['totalVentas']], ';');
            fputcsv($salida, ['Cantidad de ventas', $datos['cantidadVentas']], ';');
            fputcsv($salida, ['Ventas anuladas', $datos['ventasAnuladas']], ';');
            fputcsv($salida, ['Descuentos', $datos['descuentos']], ';');
            fputcsv($salida, ['Compras confirmadas', $datos['totalCompras']], ';');
            fputcsv($salida, ['Produccion finalizada', $datos['cantidadProducida']], ';');
            fputcsv($salida, ['Costo de insumos consumidos', $datos['costoProduccion']], ';');
            fputcsv($salida, [], ';');

            fputcsv($salida, ['VENTAS POR MEDIO DE PAGO'], ';');
            fputcsv($salida, ['Medio de pago', 'Operaciones', 'Total'], ';');

            foreach ($datos['ventasPorMedio'] as $fila) {
                fputcsv($salida, [
                    $fila->medio,
                    $fila->operaciones,
                    $fila->total,
                ], ';');
            }

            fputcsv($salida, [], ';');
            fputcsv($salida, ['PRODUCTOS MAS VENDIDOS'], ';');
            fputcsv($salida, ['Producto', 'Cantidad', 'Importe'], ';');

            foreach ($datos['productosVendidos'] as $fila) {
                fputcsv($salida, [
                    $fila->producto,
                    $fila->cantidad,
                    $fila->importe,
                ], ';');
            }

            fputcsv($salida, [], ';');
            fputcsv($salida, ['COMPRAS POR PROVEEDOR'], ';');
            fputcsv($salida, ['Proveedor', 'Compras', 'Total'], ';');

            foreach ($datos['comprasPorProveedor'] as $fila) {
                fputcsv($salida, [
                    $fila->proveedor,
                    $fila->operaciones,
                    $fila->total,
                ], ';');
            }

            fputcsv($salida, [], ';');
            fputcsv($salida, ['INSUMOS CONSUMIDOS EN PRODUCCION'], ';');
            fputcsv($salida, ['Insumo', 'Unidad', 'Cantidad', 'Costo'], ';');

            foreach ($datos['insumosConsumidos'] as $fila) {
                fputcsv($salida, [
                    $fila->insumo,
                    $fila->unidad,
                    $fila->cantidad,
                    $fila->costo,
                ], ';');
            }

            fputcsv($salida, [], ';');
            fputcsv($salida, ['RESUMEN DE CAJA'], ';');
            fputcsv($salida, ['Indicador', 'Valor'], ';');
            fputcsv($salida, ['Ingresos', $datos['ingresosCaja']], ';');
            fputcsv($salida, ['Egresos', $datos['egresosCaja']], ';');
            fputcsv($salida, ['Cajas registradas', $datos['cantidadCajas']], ';');
            fputcsv($salida, ['Cajas cerradas', $datos['cajasCerradas']], ';');
            fputcsv($salida, ['Diferencias acumuladas', $datos['diferenciasCaja']], ';');

            fclose($salida);
        }, $nombre, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function obtenerFechas(Request $request): array
    {
        $datos = $request->validate([
            'desde' => ['nullable', 'date'],
            'hasta' => ['nullable', 'date', 'after_or_equal:desde'],
        ]);

        $desde = $datos['desde'] ?? now()->startOfMonth()->toDateString();
        $hasta = $datos['hasta'] ?? now()->toDateString();

        return [$desde, $hasta];
    }

    private function construirReporte(string $desde, string $hasta): array
    {
        // --------------------------------------------------
        // VENTAS
        // --------------------------------------------------

        $ventasBase = DB::table('ventas')
            ->whereDate('created_at', '>=', $desde)
            ->whereDate('created_at', '<=', $hasta);

        $ventasCompletadas = (clone $ventasBase)
            ->where('estado', 'completada');

        $cantidadVentas = (clone $ventasCompletadas)->count();

        $totalVentas = (float) (clone $ventasCompletadas)->sum('total');

        $descuentos = (float) (clone $ventasCompletadas)->sum('descuento');

        $ventasAnuladas = (clone $ventasBase)
            ->where('estado', 'anulada')
            ->count();

        $ventasPorDia = (clone $ventasCompletadas)
            ->selectRaw('DATE(created_at) as fecha, SUM(total) as total')
            ->groupByRaw('DATE(created_at)')
            ->orderBy('fecha')
            ->get();

        $ventasPorMedio = DB::table('ventas')
            ->join('medios_pago', 'ventas.medio_pago_id', '=', 'medios_pago.id')
            ->where('ventas.estado', 'completada')
            ->whereDate('ventas.created_at', '>=', $desde)
            ->whereDate('ventas.created_at', '<=', $hasta)
            ->selectRaw('medios_pago.nombre as medio, COUNT(*) as operaciones, SUM(ventas.total) as total')
            ->groupBy('medios_pago.id', 'medios_pago.nombre')
            ->orderByDesc('total')
            ->get();

        $productosVendidos = DB::table('venta_detalles')
            ->join('ventas', 'venta_detalles.venta_id', '=', 'ventas.id')
            ->where('ventas.estado', 'completada')
            ->whereDate('ventas.created_at', '>=', $desde)
            ->whereDate('ventas.created_at', '<=', $hasta)
            ->selectRaw('venta_detalles.producto_nombre as producto, SUM(venta_detalles.cantidad) as cantidad, SUM(venta_detalles.subtotal) as importe')
            ->groupBy('venta_detalles.producto_nombre')
            ->orderByDesc('cantidad')
            ->limit(10)
            ->get();

        // --------------------------------------------------
        // COMPRAS
        // --------------------------------------------------

        $comprasBase = DB::table('compras')
            ->where('estado', 'confirmada')
            ->whereDate('fecha_compra', '>=', $desde)
            ->whereDate('fecha_compra', '<=', $hasta);

        $cantidadCompras = (clone $comprasBase)->count();

        $totalCompras = (float) (clone $comprasBase)->sum('total');

        $comprasPorProveedor = DB::table('compras')
            ->join('proveedores', 'compras.proveedor_id', '=', 'proveedores.id')
            ->where('compras.estado', 'confirmada')
            ->whereDate('compras.fecha_compra', '>=', $desde)
            ->whereDate('compras.fecha_compra', '<=', $hasta)
            ->selectRaw("
                COALESCE(
                    NULLIF(proveedores.nombre_comercial, ''),
                    proveedores.razon_social
                ) as proveedor,
                COUNT(compras.id) as operaciones,
                SUM(compras.total) as total
            ")
            ->groupBy('proveedores.id', 'proveedores.nombre_comercial', 'proveedores.razon_social')
            ->orderByDesc('total')
            ->get();

        // --------------------------------------------------
        // PRODUCCION
        // --------------------------------------------------

        $produccionesBase = DB::table('producciones')
            ->where('estado', 'finalizada')
            ->whereDate('fecha_produccion', '>=', $desde)
            ->whereDate('fecha_produccion', '<=', $hasta);

        $cantidadProducciones = (clone $produccionesBase)->count();

        $cantidadProducida = (float) (clone $produccionesBase)
            ->sum('cantidad_producir');

        $produccionPorProducto = DB::table('producciones')
            ->join('productos', 'producciones.producto_id', '=', 'productos.id')
            ->where('producciones.estado', 'finalizada')
            ->whereDate('producciones.fecha_produccion', '>=', $desde)
            ->whereDate('producciones.fecha_produccion', '<=', $hasta)
            ->selectRaw('productos.nombre as producto, SUM(producciones.cantidad_producir) as cantidad')
            ->groupBy('productos.id', 'productos.nombre')
            ->orderByDesc('cantidad')
            ->get();

        $costoProduccion = (float) DB::table('produccion_detalles')
            ->join('producciones', 'produccion_detalles.produccion_id', '=', 'producciones.id')
            ->where('producciones.estado', 'finalizada')
            ->whereDate('producciones.fecha_produccion', '>=', $desde)
            ->whereDate('producciones.fecha_produccion', '<=', $hasta)
            ->sum('produccion_detalles.costo_total');

        $insumosConsumidos = DB::table('produccion_detalles')
            ->join('producciones', 'produccion_detalles.produccion_id', '=', 'producciones.id')
            ->join('insumos', 'produccion_detalles.insumo_id', '=', 'insumos.id')
            ->where('producciones.estado', 'finalizada')
            ->whereDate('producciones.fecha_produccion', '>=', $desde)
            ->whereDate('producciones.fecha_produccion', '<=', $hasta)
            ->whereNotNull('produccion_detalles.cantidad_consumida')
            ->selectRaw("
                insumos.nombre as insumo,
                produccion_detalles.unidad_medida as unidad,
                SUM(produccion_detalles.cantidad_consumida) as cantidad,
                SUM(produccion_detalles.costo_total) as costo
            ")
            ->groupBy('insumos.id', 'insumos.nombre', 'produccion_detalles.unidad_medida')
            ->orderByDesc('cantidad')
            ->get();

        // --------------------------------------------------
        // CAJA
        // --------------------------------------------------

        $cajas = Caja::with(['usuarioApertura', 'usuarioCierre'])
            ->whereDate('fecha', '>=', $desde)
            ->whereDate('fecha', '<=', $hasta)
            ->orderBy('fecha')
            ->get();

        $cantidadCajas = $cajas->count();

        $cajasCerradas = $cajas->where('estado', 'cerrada')->count();

        $diferenciasCaja = (float) $cajas
            ->where('estado', 'cerrada')
            ->sum('diferencia');

        $movimientosCaja = DB::table('movimientos_caja')
            ->join('cajas', 'movimientos_caja.caja_id', '=', 'cajas.id')
            ->whereDate('cajas.fecha', '>=', $desde)
            ->whereDate('cajas.fecha', '<=', $hasta);

        $ingresosCaja = (float) (clone $movimientosCaja)
            ->where('movimientos_caja.tipo', 'ingreso')
            ->sum('movimientos_caja.monto');

        $egresosCaja = (float) (clone $movimientosCaja)
            ->where('movimientos_caja.tipo', 'egreso')
            ->sum('movimientos_caja.monto');

        $movimientosPorTipo = (clone $movimientosCaja)
            ->selectRaw('movimientos_caja.tipo, SUM(movimientos_caja.monto) as total, COUNT(*) as operaciones')
            ->groupBy('movimientos_caja.tipo')
            ->get();

        // --------------------------------------------------
        // ANALISIS DE RECETAS
        // Solo se consideran producciones finalizadas.
        // --------------------------------------------------

        $costosPorProduccion = DB::table('produccion_detalles')
            ->select('produccion_id')
            ->selectRaw('SUM(COALESCE(costo_total, 0)) as costo_total')
            ->groupBy('produccion_id');

        $produccionesPorReceta = DB::table('producciones')
            ->join('recetas', 'producciones.receta_id', '=', 'recetas.id')
            ->join('productos', 'producciones.producto_id', '=', 'productos.id')
            ->leftJoinSub(
                $costosPorProduccion,
                'costos_produccion',
                'producciones.id',
                '=',
                'costos_produccion.produccion_id'
            )
            ->where('producciones.estado', 'finalizada')
            ->whereDate('producciones.fecha_produccion', '>=', $desde)
            ->whereDate('producciones.fecha_produccion', '<=', $hasta)
            ->select(
                'recetas.id as receta_id',
                'recetas.nombre as receta',
                'productos.nombre as producto'
            )
            ->selectRaw('COUNT(producciones.id) as operaciones')
            ->selectRaw('SUM(producciones.cantidad_producir) as cantidad_producida')
            ->selectRaw('SUM(COALESCE(costos_produccion.costo_total, 0)) as costo_total')
            ->groupBy(
                'recetas.id',
                'recetas.nombre',
                'productos.nombre'
            )
            ->orderByDesc('cantidad_producida')
            ->get()
            ->map(function ($fila) {
                $cantidad = (float) $fila->cantidad_producida;
                $costo = (float) $fila->costo_total;

                $fila->costo_unitario = $cantidad > 0
                    ? $costo / $cantidad
                    : 0;

                return $fila;
            });

        $insumosPorReceta = DB::table('produccion_detalles')
            ->join(
                'producciones',
                'produccion_detalles.produccion_id',
                '=',
                'producciones.id'
            )
            ->join(
                'recetas',
                'producciones.receta_id',
                '=',
                'recetas.id'
            )
            ->join(
                'insumos',
                'produccion_detalles.insumo_id',
                '=',
                'insumos.id'
            )
            ->where('producciones.estado', 'finalizada')
            ->whereDate('producciones.fecha_produccion', '>=', $desde)
            ->whereDate('producciones.fecha_produccion', '<=', $hasta)
            ->whereNotNull('produccion_detalles.cantidad_consumida')
            ->select(
                'recetas.nombre as receta',
                'insumos.nombre as insumo',
                'produccion_detalles.unidad_medida as unidad'
            )
            ->selectRaw('SUM(produccion_detalles.cantidad_consumida) as cantidad_consumida')
            ->selectRaw('SUM(COALESCE(produccion_detalles.costo_total, 0)) as costo_total')
            ->groupBy(
                'recetas.id',
                'recetas.nombre',
                'insumos.id',
                'insumos.nombre',
                'produccion_detalles.unidad_medida'
            )
            ->orderBy('recetas.nombre')
            ->orderByDesc('cantidad_consumida')
            ->get();

        $cantidadRecetasUtilizadas = $produccionesPorReceta->count();

        $costoTotalRecetas = (float) $produccionesPorReceta
            ->sum('costo_total');

        return compact(
            'cantidadVentas',
            'totalVentas',
            'descuentos',
            'ventasAnuladas',
            'ventasPorDia',
            'ventasPorMedio',
            'productosVendidos',
            'cantidadCompras',
            'totalCompras',
            'comprasPorProveedor',
            'cantidadProducciones',
            'cantidadProducida',
            'produccionPorProducto',
            'costoProduccion',
            'insumosConsumidos',
            'cajas',
            'cantidadCajas',
            'cajasCerradas',
            'diferenciasCaja',
            'ingresosCaja',
            'egresosCaja',
            'movimientosPorTipo',
            'produccionesPorReceta',
            'insumosPorReceta',
            'cantidadRecetasUtilizadas',
            'costoTotalRecetas'
        );
    }
}