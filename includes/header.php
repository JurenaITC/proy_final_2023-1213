<?php

declare(strict_types=1);

$tituloPagina = $tituloPagina ?? 'Librería Horizonte';
$paginaActiva = $paginaActiva ?? '';
$descripcionPagina = $descripcionPagina ?? 'Librería online: consulta nuestro catálogo y sus autores.';

$navegacion = [
    'inicio' => ['url' => 'index.php', 'texto' => 'Inicio'],
    'libros' => ['url' => 'libros.php', 'texto' => 'Libros'],
    'autores' => ['url' => 'autores.php', 'texto' => 'Autores'],
    'contacto' => ['url' => 'contacto.php', 'texto' => 'Contacto'],
];
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e($descripcionPagina) ?>">
    <title><?= e($tituloPagina) ?> | Librería Horizonte</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
    <link href="assets/css/styles.css" rel="stylesheet">
</head>
<body>
<a class="skip-link" href="#contenido-principal">Saltar al contenido principal</a>
<header class="site-header sticky-top">
    <nav class="navbar navbar-expand-lg navbar-dark" aria-label="Navegación principal">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 32 32" role="img">
                        <path d="M5 6.5c4.7-.9 8.2.1 11 2.8v17c-2.8-2.7-6.3-3.7-11-2.8v-17Z"/>
                        <path d="M27 6.5c-4.7-.9-8.2.1-11 2.8v17c2.8-2.7 6.3-3.7 11-2.8v-17Z"/>
                    </svg>
                </span>
                <span>Librería <strong>Horizonte</strong></span>
            </a>
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navegacionPrincipal"
                aria-controls="navegacionPrincipal"
                aria-expanded="false"
                aria-label="Menú de navegación"
            >
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navegacionPrincipal">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <?php foreach ($navegacion as $clave => $enlace): ?>
                        <li class="nav-item">
                            <a
                                class="nav-link <?= $paginaActiva === $clave ? 'active' : '' ?>"
                                href="<?= e($enlace['url']) ?>"
                                <?= $paginaActiva === $clave ? 'aria-current="page"' : '' ?>
                            ><?= e($enlace['texto']) ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </nav>
</header>
<main id="contenido-principal" tabindex="-1">
