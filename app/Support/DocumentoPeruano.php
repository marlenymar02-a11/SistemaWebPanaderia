<?php

namespace App\Support;

class DocumentoPeruano
{
    public static function esValido(string $tipo, string $numero): bool
    {
        $numero = strtoupper(trim($numero));

        if ($tipo === 'DNI') {
            return preg_match('/^\d{8}$/', $numero) === 1;
        }

        if ($tipo === 'RUC') {
            return self::validarRuc($numero);
        }

        if ($tipo === 'OTRO') {
            return preg_match('/^[A-Z0-9][A-Z0-9 .\/-]{0,19}$/', $numero) === 1;
        }

        return false;
    }

    private static function validarRuc(string $ruc): bool
    {
        if (!preg_match('/^(10|15|16|17|20)\d{9}$/', $ruc)) {
            return false;
        }

        $pesos = [5, 4, 3, 2, 7, 6, 5, 4, 3, 2];
        $suma = 0;

        for ($i = 0; $i < 10; $i++) {
            $suma += ((int) $ruc[$i]) * $pesos[$i];
        }

        $digito = 11 - ($suma % 11);

        if ($digito === 10) {
            $digito = 0;
        } elseif ($digito === 11) {
            $digito = 1;
        }

        return $digito === (int) $ruc[10];
    }
}