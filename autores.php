<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$autores = [];
$errorCarga = false;

try {
    $autores = obtenerAutores(conectarBaseDatos());
} catch (Throwable) {
    $errorCarga = true;
}

$tituloPagina = 'Autores';
$paginaActiva = 'autores';
$descripcionPagina = 'Consulta todos los autores registrados en Librería Horizonte.';
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner page-banner-alt">
    <div class="container py-5">
        <span class="eyebrow">Voces del catálogo</span>
        <div class="row align-items-end g-3">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold mb-2">Directorio de autores</h1>
                <p class="lead mb-0">Conoce a las personas detrás de nuestras publicaciones.</p>
            </div>
            <?php if (!$errorCarga): ?>
                <div class="col-lg-4 text-lg-end">
                    <span class="result-badge" role="status" aria-live="polite">
                        <strong data-result-count><?= count($autores) ?></strong>
                        <span data-result-label>resultados</span>
                    </span>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section-space">
    <div class="container">
        <?php if ($errorCarga): ?>
            <div class="alert alert-danger" role="alert">
                No fue posible cargar los autores. Verifica la configuración de la base de datos e inténtalo de nuevo.
            </div>
        <?php elseif ($autores === []): ?>
            <div class="empty-state">
                <h2>No hay autores disponibles</h2>
                <p class="mb-0">El directorio aún no contiene autores.</p>
            </div>
        <?php else: ?>
            <div class="search-panel mb-4">
                <label class="form-label fw-semibold" for="filtroAutores">Buscar en el directorio</label>
                <div class="search-input-wrap">
                    <span aria-hidden="true">⌕</span>
                    <input
                        class="form-control form-control-lg"
                        id="filtroAutores"
                        type="search"
                        placeholder="Busca por nombre, ciudad, estado o país"
                        autocomplete="off"
                        data-live-filter
                        data-filter-target="#tablaAutores tbody"
                    >
                </div>
            </div>
            <p class="table-scroll-hint d-lg-none">Desliza horizontalmente para consultar todas las columnas.</p>
            <div class="table-shell">
                <div class="table-responsive" tabindex="0" aria-label="Tabla de autores con desplazamiento horizontal">
                    <table class="table catalog-table align-middle mb-0" id="tablaAutores">
                        <caption class="visually-hidden">Listado completo de autores</caption>
                        <thead>
                            <tr>
                                <th scope="col">Autor</th>
                                <th scope="col">Teléfono</th>
                                <th scope="col">Ciudad</th>
                                <th scope="col">Estado</th>
                                <th scope="col">País</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($autores as $autor): ?>
                                <tr data-filter-item>
                                    <td>
                                        <div class="author-cell">
                                            <span class="author-initials" aria-hidden="true">
                                                <?= e(inicialesAutor($autor['nombre'], $autor['apellido'])) ?>
                                            </span>
                                            <strong><?= e($autor['nombre'] . ' ' . $autor['apellido']) ?></strong>
                                        </div>
                                    </td>
                                    <td><a class="subtle-link" href="tel:<?= e(str_replace(' ', '-', $autor['telefono'])) ?>"><?= e($autor['telefono']) ?></a></td>
                                    <td><?= e($autor['ciudad']) ?></td>
                                    <td><?= e($autor['estado']) ?></td>
                                    <td><?= e($autor['pais']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="empty-state d-none" data-filter-empty>
                    <h2>Sin coincidencias</h2>
                    <p class="mb-0">Prueba con otro nombre o lugar.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
