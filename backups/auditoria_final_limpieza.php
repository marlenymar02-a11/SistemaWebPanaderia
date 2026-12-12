<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

$tablas = [
    "pedidos",
    "pago_pedidos",
    "pedido_detalles",
    "movimientos_inventario",
    "movimientos_caja",
    "cajas",
    "productos"
];

foreach ($tablas as $tabla) {
    echo "\n========== ESTRUCTURA: " . $tabla . " ==========\n";
    dump(DB::select("SHOW COLUMNS FROM `" . $tabla . "`"));
}

echo "\n========== PEDIDOS 11 A 14 ==========\n";
dump(DB::table("pedidos")->whereIn("id", [11, 12, 13, 14])->get());

echo "\n========== PAGOS 12 A 16 ==========\n";
dump(DB::table("pago_pedidos")->whereIn("id", [12, 13, 14, 15, 16])->get());

echo "\n========== MOVIMIENTOS DE INVENTARIO 39 Y 40 ==========\n";
dump(DB::table("movimientos_inventario")->whereIn("id", [39, 40])->get());

echo "\n========== MOVIMIENTOS DE CAJA 4 ==========\n";
dump(DB::table("movimientos_caja")->where("caja_id", 4)->get());

echo "\n========== CAJA 4 ==========\n";
dump(DB::table("cajas")->where("id", 4)->first());

echo "\n========== ARCHIVOS DE PRUEBA ==========\n";

$archivos = [
    "entregas/jR6oRhmTGuNhC9ss9oq5qyTubKfEJji1UhbyzptE.png",
    "entregas/oStfvgJyJZ9LTbhBfJZ925ANe9C0yzXqESWHlAdr.png",
    "comprobantes-pedidos/DnZ99RW5QeVMN0l3A2wASNp1ed3u6YIDPZ8XLeRz.png",
    "comprobantes-pedidos/bBo0qJPnRQ2VxHN2P0RWMgVh2dOUz738r6OlTDOG.png",
];

foreach ($archivos as $archivo) {
    echo (Storage::disk("public")->exists($archivo) ? "EXISTE: " : "NO EXISTE: ") . $archivo . "\n";
}

echo "\n========== NOTIFICACIONES DE LOS PEDIDOS ==========\n";

$codigos = [
    "PED-20261211-I22LWX",
    "PED-20261211-EVBALD",
    "PED-20261211-9FIF0Y",
    "PED-20261211-Y0KUM3",
];

$query = DB::table("notifications");

$query->where(function ($q) use ($codigos) {
    foreach ($codigos as $codigo) {
        $q->orWhere("data", "like", "%" . $codigo . "%");
    }
});

dump($query->get(["id", "data"]));