<?php

declare(strict_types=1);

$functionsFile = dirname(__DIR__) . '/includes/functions.php';

if (!is_file($functionsFile)) {
    throw new RuntimeException('No existe includes/functions.php.');
}

require_once $functionsFile;

set_error_handler(
    static function (int $severity, string $message, string $file, int $line): never {
        throw new ErrorException($message, 0, $severity, $file, $line);
    }
);

function assertTrue(bool $condition, string $message = 'La condición no se cumplió.'): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function assertSameValue(mixed $expected, mixed $actual, string $message = ''): void
{
    if ($expected !== $actual) {
        $detail = $message !== '' ? $message : 'Los valores no son idénticos.';
        throw new RuntimeException(
            $detail . ' Esperado: ' . var_export($expected, true) .
            '. Obtenido: ' . var_export($actual, true)
        );
    }
}

function assertContainsValue(string $needle, string $haystack, string $message = ''): void
{
    if (!str_contains($haystack, $needle)) {
        throw new RuntimeException($message !== '' ? $message : "No se encontró '{$needle}'.");
    }
}

function assertArrayHasKeyValue(string $key, array $array, string $message = ''): void
{
    if (!array_key_exists($key, $array)) {
        throw new RuntimeException($message !== '' ? $message : "No existe la clave '{$key}'.");
    }
}
