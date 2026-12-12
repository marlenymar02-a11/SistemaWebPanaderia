<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "\n========== ESTRUCTURA DE NOTIFICACIONES ==========\n";

dump(DB::select("SHOW COLUMNS FROM notifications"));

echo "\n========== NOTIFICACIONES DE PEDIDOS DE PRUEBA ==========\n";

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

dump($query->get());