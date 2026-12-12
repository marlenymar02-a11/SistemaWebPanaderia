<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "\n========== PEDIDOS ==========\n";
dump(DB::table("pedidos")->whereIn("id", [11,12,13,14])->count());

echo "\n========== PAGOS ==========\n";
dump(DB::table("pago_pedidos")->whereIn("pedido_id", [11,12,13,14])->count());

echo "\n========== DETALLES ==========\n";
dump(DB::table("pedido_detalles")->whereIn("pedido_id", [11,12,13,14])->count());

echo "\n========== MOVIMIENTOS INVENTARIO ==========\n";
dump(DB::table("movimientos_inventario")->whereIn("pedido_id", [11,12,13,14])->count());

echo "\n========== STOCK ==========\n";
dump(DB::table("productos")->whereIn("id", [1,7])->get(["id","nombre","stock_actual"]));

echo "\n========== NOTIFICACIONES ==========\n";
$codigos = [
    "PED-20261211-I22LWX",
    "PED-20261211-EVBALD",
    "PED-20261211-9FIF0Y",
    "PED-20261211-Y0KUM3"
];

$notificaciones = DB::table("notifications")
    ->where(function ($q) use ($codigos) {
        foreach ($codigos as $codigo) {
            $q->orWhere("data", "like", "%" . $codigo . "%");
        }
    })->count();

dump($notificaciones);

echo "\n========== CAJA 4 ==========\n";
dump(DB::table("cajas")->where("id", 4)->first());

echo "\n========== MOVIMIENTOS CAJA 4 ==========\n";
dump(DB::table("movimientos_caja")->where("caja_id", 4)->orderBy("id")->get());

echo "\n========== VENTAS DIRECTAS ==========\n";
dump(DB::table("movimientos_caja")->whereIn("venta_id", [10,11])->get());

echo "\n========== FIN DE VERIFICACION ==========\n";