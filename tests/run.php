<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$unitTests = require __DIR__ . '/ContactValidationTest.php';
$databaseTests = require __DIR__ . '/DatabaseIntegrationTest.php';
$passed = 0;
$failed = 0;
$skipped = 0;

function runTest(string $name, callable $test, array $arguments = []): void
{
    global $passed, $failed;

    try {
        $test(...$arguments);
        $passed++;
        echo "[OK] {$name}" . PHP_EOL;
    } catch (Throwable $exception) {
        $failed++;
        echo "[FALLO] {$name}: {$exception->getMessage()}" . PHP_EOL;
    }
}

foreach ($unitTests as $name => $test) {
    runTest($name, $test);
}

$testDsn = getenv('TEST_DB_DSN');
if ($testDsn === false || $testDsn === '') {
    $skipped += count($databaseTests);
    echo '[OMITIDO] Integración MySQL: define TEST_DB_DSN, TEST_DB_USER y TEST_DB_PASSWORD.' . PHP_EOL;
} else {
    try {
        $pdo = new PDO(
            $testDsn,
            getenv('TEST_DB_USER') ?: '',
            getenv('TEST_DB_PASSWORD') ?: '',
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );

        $baseActual = (string) $pdo->query('SELECT DATABASE()')->fetchColumn();
        if ($baseActual !== 'dblibreria_test') {
            throw new RuntimeException(
                "La integración solo puede ejecutarse sobre dblibreria_test; conexión actual: {$baseActual}."
            );
        }

        foreach ($databaseTests as $name => $test) {
            runTest($name, $test, [$pdo]);
        }
    } catch (Throwable $exception) {
        $failed += count($databaseTests);
        echo '[FALLO] No fue posible preparar la integración MySQL: ' . $exception->getMessage() . PHP_EOL;
    }
}

echo PHP_EOL . "Resultado: {$passed} correctas, {$failed} fallidas, {$skipped} omitidas." . PHP_EOL;
exit($failed > 0 ? 1 : 0);
