<?php

namespace App\Support;

use libphonenumber\PhoneNumberFormat;
use libphonenumber\PhoneNumberUtil;
use Throwable;

class TelefonoInternacional
{
    public static function esValido(?string $numero): bool
    {
        if ($numero === null || trim($numero) === '') {
            return true;
        }

        try {
            $util = PhoneNumberUtil::getInstance();
            $numeroParseado = $util->parse(trim($numero), null);

            return $util->isValidNumber($numeroParseado);
        } catch (Throwable $e) {
            return false;
        }
    }

    public static function normalizar(?string $numero): ?string
    {
        if ($numero === null || trim($numero) === '') {
            return null;
        }

        $util = PhoneNumberUtil::getInstance();
        $numeroParseado = $util->parse(trim($numero), null);

        if (!$util->isValidNumber($numeroParseado)) {
            return null;
        }

        return $util->format($numeroParseado, PhoneNumberFormat::E164);
    }
}