<?php

declare(strict_types=1);

function e(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function longitudTexto(string $valor): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($valor, 'UTF-8');
    }

    $cantidad = preg_match_all('/./us', $valor, $coincidencias);
    return $cantidad === false ? strlen($valor) : $cantidad;
}

function recortarTexto(string $valor): string
{
    $resultado = preg_replace(
        '/^[\s\p{Z}\x{FEFF}]+|[\s\p{Z}\x{FEFF}]+$/u',
        '',
        $valor
    );

    return $resultado ?? trim($valor);
}

function contieneTextoVisible(string $valor): bool
{
    return preg_match('/[^\s\p{Z}\x{FEFF}]/u', $valor) === 1;
}

function limiteComentario(): int
{
    return 16000;
}

function validarContacto(array $entrada): array
{
    $datos = [];
    foreach (['nombre', 'correo', 'asunto', 'comentario'] as $campo) {
        $datos[$campo] = isset($entrada[$campo]) && is_string($entrada[$campo])
            ? recortarTexto($entrada[$campo])
            : '';
    }

    $errores = [];

    if (!contieneTextoVisible($datos['nombre'])) {
        $errores['nombre'] = 'Escribe tu nombre.';
    } elseif (longitudTexto($datos['nombre']) > 100) {
        $errores['nombre'] = 'El nombre no puede superar los 100 caracteres.';
    }

    if (!contieneTextoVisible($datos['correo'])) {
        $errores['correo'] = 'Escribe tu correo electrónico.';
    } elseif (longitudTexto($datos['correo']) > 150) {
        $errores['correo'] = 'El correo no puede superar los 150 caracteres.';
    } elseif (filter_var($datos['correo'], FILTER_VALIDATE_EMAIL) === false) {
        $errores['correo'] = 'Escribe un correo electrónico válido.';
    }

    if (!contieneTextoVisible($datos['asunto'])) {
        $errores['asunto'] = 'Escribe el asunto del mensaje.';
    } elseif (longitudTexto($datos['asunto']) > 150) {
        $errores['asunto'] = 'El asunto no puede superar los 150 caracteres.';
    }

    if (!contieneTextoVisible($datos['comentario'])) {
        $errores['comentario'] = 'Escribe tu comentario.';
    } elseif (longitudTexto($datos['comentario']) > limiteComentario()) {
        $errores['comentario'] = 'El comentario no puede superar los 16.000 caracteres.';
    }

    return ['datos' => $datos, 'errores' => $errores];
}

function obtenerLibros(PDO $pdo): array
{
    $consulta = <<<'SQL'
        SELECT
            t.id_titulo,
            t.titulo,
            t.tipo,
            t.precio,
            t.fecha_pub,
            p.nombre_pub AS editorial,
            GROUP_CONCAT(
                CONCAT(TRIM(a.nombre), ' ', TRIM(a.apellido))
                ORDER BY CAST(ta.ord_au AS UNSIGNED)
                SEPARATOR ', '
            ) AS autores
        FROM titulos t
        LEFT JOIN publicadores p
            ON p.id_pub = t.id_pub
        LEFT JOIN titulo_autor ta
            ON ta.id_titulo = t.id_titulo
        LEFT JOIN autores a
            ON a.id_autor = ta.id_autor
        GROUP BY
            t.id_titulo,
            t.titulo,
            t.tipo,
            t.precio,
            t.fecha_pub,
            p.nombre_pub
        ORDER BY t.titulo ASC
        SQL;

    return $pdo->query($consulta)->fetchAll();
}

function obtenerAutores(PDO $pdo): array
{
    $consulta = <<<'SQL'
        SELECT
            id_autor,
            TRIM(nombre) AS nombre,
            TRIM(apellido) AS apellido,
            TRIM(telefono) AS telefono,
            TRIM(ciudad) AS ciudad,
            TRIM(estado) AS estado,
            TRIM(pais) AS pais
        FROM autores
        ORDER BY apellido ASC, nombre ASC
        SQL;

    return $pdo->query($consulta)->fetchAll();
}

function obtenerEstadisticas(PDO $pdo): array
{
    return [
        'libros' => (int) $pdo->query('SELECT COUNT(*) FROM titulos')->fetchColumn(),
        'autores' => (int) $pdo->query('SELECT COUNT(*) FROM autores')->fetchColumn(),
    ];
}

function guardarContacto(PDO $pdo, array $datos): int
{
    $consulta = <<<'SQL'
        INSERT INTO contacto (correo, nombre, asunto, comentario)
        VALUES (:correo, :nombre, :asunto, :comentario)
        SQL;
    $statement = $pdo->prepare($consulta);
    $statement->execute([
        'correo' => $datos['correo'],
        'nombre' => $datos['nombre'],
        'asunto' => $datos['asunto'],
        'comentario' => $datos['comentario'],
    ]);

    return (int) $pdo->lastInsertId();
}

function etiquetaTipoLibro(string $tipo): string
{
    return match (strtolower(trim($tipo))) {
        'business' => 'Negocios',
        'mod_cook' => 'Cocina moderna',
        'popular_comp' => 'Informática popular',
        'psychology' => 'Psicología',
        'trad_cook' => 'Cocina tradicional',
        'undecided' => 'Sin clasificar',
        default => trim($tipo) !== '' ? trim($tipo) : 'Sin clasificar',
    };
}

function formatearPrecio(float|int|string|null $precio): string
{
    if ($precio === null) {
        return 'No disponible';
    }

    return 'US$ ' . number_format((float) $precio, 2, ',', '.');
}

function formatearFecha(string $fecha): string
{
    $timestamp = strtotime($fecha);
    return $timestamp === false ? $fecha : date('d/m/Y', $timestamp);
}

function inicialesAutor(string $nombre, string $apellido): string
{
    if (function_exists('mb_substr') && function_exists('mb_strtoupper')) {
        return mb_strtoupper(
            mb_substr($nombre, 0, 1, 'UTF-8') . mb_substr($apellido, 0, 1, 'UTF-8'),
            'UTF-8'
        );
    }

    preg_match('/^./us', $nombre, $inicialNombre);
    preg_match('/^./us', $apellido, $inicialApellido);

    return strtoupper(($inicialNombre[0] ?? '') . ($inicialApellido[0] ?? ''));
}
