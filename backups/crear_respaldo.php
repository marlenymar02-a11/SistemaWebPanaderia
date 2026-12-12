<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$pdo = Illuminate\Support\Facades\DB::connection()->getPdo();
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$archivo = $argv[1] ?? null;

if (!$archivo) {
    throw new RuntimeException('No se indicó el archivo de respaldo.');
}

$salida = fopen($archivo, 'wb');

if (!$salida) {
    throw new RuntimeException('No se pudo crear el archivo de respaldo.');
}

try {
    fwrite($salida, "-- RESPALDO COMPLETO DE LA BASE DE DATOS\n");
    fwrite($salida, "-- Fecha: " . date('Y-m-d H:i:s') . "\n\n");
    fwrite($salida, "SET NAMES utf8mb4;\n");
    fwrite($salida, "SET FOREIGN_KEY_CHECKS=0;\n\n");

    $tablas = $pdo->query("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'")->fetchAll(PDO::FETCH_NUM);

    foreach ($tablas as $fila) {
        $tabla = $fila[0];
        $tablaSQL = '`' . str_replace('`', '``', $tabla) . '`';

        $crear = $pdo->query("SHOW CREATE TABLE " . $tablaSQL)->fetch(PDO::FETCH_ASSOC);
        $sentenciaCrear = $crear['Create Table'] ?? array_values($crear)[1];

        fwrite($salida, "\n-- ESTRUCTURA: " . $tabla . "\n");
        fwrite($salida, "DROP TABLE IF EXISTS " . $tablaSQL . ";\n");
        fwrite($salida, $sentenciaCrear . ";\n\n");

        $columnas = $pdo->query("SHOW FULL COLUMNS FROM " . $tablaSQL)->fetchAll(PDO::FETCH_ASSOC);

        $columnasInsertables = array_values(array_filter(
            $columnas,
            fn ($columna) => stripos($columna['Extra'] ?? '', 'GENERATED') === false
        ));

        if (!$columnasInsertables) {
            continue;
        }

        $nombres = array_map(
            fn ($columna) => '`' . str_replace('`', '``', $columna['Field']) . '`',
            $columnasInsertables
        );

        $consulta = $pdo->query("SELECT * FROM " . $tablaSQL);

        while ($registro = $consulta->fetch(PDO::FETCH_ASSOC)) {
            $valores = [];

            foreach ($columnasInsertables as $columna) {
                $valor = $registro[$columna['Field']];

                if ($valor === null) {
                    $valores[] = 'NULL';
                } elseif (is_string($valor) && !mb_check_encoding($valor, 'UTF-8')) {
                    $valores[] = '0x' . bin2hex($valor);
                } else {
                    $valores[] = $pdo->quote((string) $valor);
                }
            }

            fwrite(
                $salida,
                "INSERT INTO " . $tablaSQL .
                " (" . implode(', ', $nombres) . ") VALUES (" .
                implode(', ', $valores) . ");\n"
            );
        }

        fwrite($salida, "\n");
    }

    fwrite($salida, "\nSET FOREIGN_KEY_CHECKS=1;\n");
    fclose($salida);

    echo "RESPALDO GENERADO CORRECTAMENTE\n";
    echo "Archivo: " . $archivo . "\n";
    echo "Tablas exportadas: " . count($tablas) . "\n";
    echo "Tamaño: " . number_format(filesize($archivo)) . " bytes\n";

} catch (Throwable $e) {
    fclose($salida);
    if (file_exists($archivo)) {
        unlink($archivo);
    }
    throw $e;
}