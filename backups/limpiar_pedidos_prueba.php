<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    DB::transaction(function () {

        $idsPedidos = [11, 12, 13, 14];
        $idsPagos = [12, 13, 14, 15, 16];
        $codigos = [
            "PED-20261211-I22LWX",
            "PED-20261211-EVBALD",
            "PED-20261211-9FIF0Y",
            "PED-20261211-Y0KUM3",
        ];

        echo "\n========== VALIDANDO DATOS ==========\n";

        $pedidos = DB::table("pedidos")
            ->whereIn("id", $idsPedidos)
            ->lockForUpdate()
            ->get();

        if ($pedidos->count() !== 4 ||
            $pedidos->pluck("codigo")->sort()->values()->all() !==
            collect($codigos)->sort()->values()->all()) {
            throw new RuntimeException("Los pedidos no coinciden con los cuatro registros autorizados.");
        }

        if ($pedidos->contains(fn ($p) => $p->venta_id !== null)) {
            throw new RuntimeException("Hay un pedido vinculado a una venta. Limpieza cancelada.");
        }

        $pagos = DB::table("pago_pedidos")
            ->whereIn("pedido_id", $idsPedidos)
            ->lockForUpdate()
            ->get();

        if ($pagos->count() !== 5 ||
            $pagos->pluck("id")->sort()->values()->all() !==
            collect($idsPagos)->sort()->values()->all()) {
            throw new RuntimeException("Los pagos no coinciden con los registros auditados.");
        }

        $movimientos = DB::table("movimientos_inventario")
            ->whereIn("pedido_id", $idsPedidos)
            ->lockForUpdate()
            ->get();

        if ($movimientos->count() !== 2 ||
            $movimientos->pluck("id")->sort()->values()->all() !== [39, 40]) {
            throw new RuntimeException("Los movimientos de inventario cambiaron. Limpieza cancelada.");
        }

        $movimientoCaja = DB::table("movimientos_caja")
            ->whereIn("pago_pedido_id", $idsPagos)
            ->count();

        if ($movimientoCaja !== 0) {
            throw new RuntimeException("Hay pagos vinculados a movimientos de caja. Limpieza cancelada.");
        }

        $notificaciones = DB::table("notifications")
            ->where(function ($q) use ($codigos) {
                foreach ($codigos as $codigo) {
                    $q->orWhere("data", "like", "%" . $codigo . "%");
                }
            })
            ->lockForUpdate()
            ->get();

        if ($notificaciones->count() !== 9) {
            throw new RuntimeException("La cantidad de notificaciones cambió. Limpieza cancelada.");
        }

        $caja = DB::table("cajas")
            ->where("id", 4)
            ->lockForUpdate()
            ->first();

        if (!$caja ||
            $caja->estado !== "abierta" ||
            (float) $caja->monto_apertura !== 100.00 ||
            (float) $caja->monto_esperado !== 101.00) {
            throw new RuntimeException("La caja 4 cambió. Limpieza cancelada.");
        }

        $movimientosCaja4 = DB::table("movimientos_caja")
            ->where("caja_id", 4)
            ->orderBy("id")
            ->get();

        if ($movimientosCaja4->pluck("id")->all() !== [13, 14]) {
            throw new RuntimeException("Los movimientos de caja 4 cambiaron. Limpieza cancelada.");
        }

        $producto1 = DB::table("productos")
            ->where("id", 1)
            ->lockForUpdate()
            ->first();

        $producto7 = DB::table("productos")
            ->where("id", 7)
            ->lockForUpdate()
            ->first();

        if (!$producto1 || !$producto7 ||
            (float) $producto1->stock_actual !== 509.0 ||
            (float) $producto7->stock_actual !== 112.0) {
            throw new RuntimeException("El stock cambió. Limpieza cancelada.");
        }

        if ((int) $movimientos->firstWhere("id", 39)->pedido_id !== 13 ||
            (int) $movimientos->firstWhere("id", 39)->producto_id !== 1 ||
            (float) $movimientos->firstWhere("id", 39)->cantidad !== 2.0 ||
            $movimientos->firstWhere("id", 39)->tipo !== "salida" ||
            $movimientos->firstWhere("id", 39)->origen !== "pedido") {
            throw new RuntimeException("El movimiento 39 no coincide con la auditoría.");
        }

        if ((int) $movimientos->firstWhere("id", 40)->pedido_id !== 14 ||
            (int) $movimientos->firstWhere("id", 40)->producto_id !== 7 ||
            (float) $movimientos->firstWhere("id", 40)->cantidad !== 8.0 ||
            $movimientos->firstWhere("id", 40)->tipo !== "salida" ||
            $movimientos->firstWhere("id", 40)->origen !== "pedido") {
            throw new RuntimeException("El movimiento 40 no coincide con la auditoría.");
        }

        echo "Validaciones correctas.\n";

        echo "\n========== RESTAURANDO STOCK ==========\n";

        DB::table("productos")->where("id", 1)->increment("stock_actual", 2);
        DB::table("productos")->where("id", 7)->increment("stock_actual", 8);

        echo "Pan normal: 509 -> 511\n";
        echo "Pan esquinado: 112 -> 120\n";

        echo "\n========== ELIMINANDO REGISTROS DE PRUEBA ==========\n";

        $eliminadasNotificaciones = DB::table("notifications")
            ->whereIn("id", $notificaciones->pluck("id"))
            ->delete();

        $eliminadosInventario = DB::table("movimientos_inventario")
            ->whereIn("id", [39, 40])
            ->delete();

        $eliminadosDetalles = DB::table("pedido_detalles")
            ->whereIn("pedido_id", $idsPedidos)
            ->delete();

        $eliminadosPagos = DB::table("pago_pedidos")
            ->whereIn("pedido_id", $idsPedidos)
            ->delete();

        $eliminadosPedidos = DB::table("pedidos")
            ->whereIn("id", $idsPedidos)
            ->delete();

        if ($eliminadasNotificaciones !== 9 ||
            $eliminadosInventario !== 2 ||
            $eliminadosPagos !== 5 ||
            $eliminadosPedidos !== 4) {
            throw new RuntimeException("El número de registros eliminados no coincide. Se revertirá la transacción.");
        }

        echo "Notificaciones eliminadas: " . $eliminadasNotificaciones . "\n";
        echo "Movimientos de inventario eliminados: " . $eliminadosInventario . "\n";
        echo "Detalles de pedidos eliminados: " . $eliminadosDetalles . "\n";
        echo "Pagos eliminados: " . $eliminadosPagos . "\n";
        echo "Pedidos eliminados: " . $eliminadosPedidos . "\n";

        echo "\n========== TRANSACCIÓN COMPLETADA ==========\n";
    });

    echo "\nLIMPIEZA CONFIRMADA.\n";

} catch (Throwable $e) {
    echo "\nERROR: " . $e->getMessage() . "\n";
    echo "La transacción fue cancelada o revertida.\n";
    exit(1);
}