<?php

declare(strict_types=1);

function obtenerConfiguracionBaseDatos(): array
{
    $configuracion = [
        'host' => '127.0.0.1',
        'puerto' => '3306',
        'base_datos' => 'dblibreria',
        'charset' => 'utf8mb4',
        'usuario' => '',
        'contrasena' => '',
    ];

    $archivoLocal = __DIR__ . '/database.local.php';
    if (is_file($archivoLocal)) {
        $configuracionLocal = require $archivoLocal;
        if (!is_array($configuracionLocal)) {
            throw new RuntimeException('La configuración local de base de datos no es válida.');
        }
        $configuracion = array_replace($configuracion, $configuracionLocal);
    }

    $variables = [
        'DB_HOST' => 'host',
        'DB_PORT' => 'puerto',
        'DB_NAME' => 'base_datos',
        'DB_CHARSET' => 'charset',
        'DB_USER' => 'usuario',
        'DB_PASSWORD' => 'contrasena',
    ];

    foreach ($variables as $variable => $clave) {
        $valor = getenv($variable);
        if ($valor !== false && $valor !== '') {
            $configuracion[$clave] = $valor;
        }
    }

    if ($configuracion['usuario'] === '') {
        throw new RuntimeException('Falta configurar el usuario de la base de datos.');
    }

    return $configuracion;
}

function conectarBaseDatos(): PDO
{
    if (!extension_loaded('pdo_mysql')) {
        throw new RuntimeException('La extensión pdo_mysql no está disponible.');
    }

    $configuracion = obtenerConfiguracionBaseDatos();
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        $configuracion['host'],
        $configuracion['puerto'],
        $configuracion['base_datos'],
        $configuracion['charset']
    );

    return new PDO(
        $dsn,
        $configuracion['usuario'],
        $configuracion['contrasena'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
}

