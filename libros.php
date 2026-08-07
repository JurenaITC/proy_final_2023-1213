<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$libros = [];
$errorCarga = false;

try {
    $libros = obtenerLibros(conectarBaseDatos());
} catch (Throwable) {
    $errorCarga = true;
}

$tituloPagina = 'Libros';
$paginaActiva = 'libros';
$descripcionPagina = 'Consulta todos los libros disponibles en Librería Horizonte.';
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner">
    <div class="container py-5">
        <span class="eyebrow">Catálogo completo</span>
        <div class="row align-items-end g-3">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold mb-2">Libros disponibles</h1>
                <p class="lead mb-0">Consulta las publicaciones registradas en nuestra librería.</p>
            </div>
            <?php if (!$errorCarga): ?>
                <div class="col-lg-4 text-lg-end">
                    <span class="result-badge" role="status" aria-live="polite">
                        <strong data-result-count><?= count($libros) ?></strong>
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
                No fue posible cargar los libros. Verifica la configuración de la base de datos e inténtalo de nuevo.
            </div>
        <?php elseif ($libros === []): ?>
            <div class="empty-state">
                <h2>No hay libros disponibles</h2>
                <p class="mb-0">El catálogo aún no contiene publicaciones.</p>
            </div>
        <?php else: ?>
            <div class="search-panel mb-4">
                <label class="form-label fw-semibold" for="filtroLibros">Buscar en el catálogo</label>
                <div class="search-input-wrap">
                    <span aria-hidden="true">⌕</span>
                    <input
                        class="form-control form-control-lg"
                        id="filtroLibros"
                        type="search"
                        placeholder="Busca por título, autor, categoría o editorial"
                        autocomplete="off"
                        data-live-filter
                        data-filter-target="#tablaLibros tbody"
                    >
                </div>
            </div>
            <p class="table-scroll-hint d-lg-none">Desliza horizontalmente para consultar todas las columnas.</p>
            <div class="table-shell">
                <div class="table-responsive" tabindex="0" aria-label="Tabla de libros con desplazamiento horizontal">
                    <table class="table catalog-table align-middle mb-0" id="tablaLibros">
                        <caption class="visually-hidden">Listado completo de libros</caption>
                        <thead>
                            <tr>
                                <th scope="col">Título y autoría</th>
                                <th scope="col">Categoría</th>
                                <th scope="col">Editorial</th>
                                <th scope="col">Publicación</th>
                                <th scope="col" class="text-lg-end">Precio</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($libros as $libro): ?>
                                <tr data-filter-item>
                                    <td>
                                        <strong class="book-title"><?= e($libro['titulo']) ?></strong>
                                        <span class="cell-secondary"><?= e($libro['autores'] ?: 'Sin autor asociado') ?></span>
                                    </td>
                                    <td><span class="type-pill"><?= e(etiquetaTipoLibro($libro['tipo'])) ?></span></td>
                                    <td><?= e($libro['editorial'] ?: 'No disponible') ?></td>
                                    <td><time datetime="<?= e(substr($libro['fecha_pub'], 0, 10)) ?>"><?= e(formatearFecha($libro['fecha_pub'])) ?></time></td>
                                    <td class="price-cell text-lg-end <?= $libro['precio'] === null ? 'text-secondary' : '' ?>">
                                        <?= e(formatearPrecio($libro['precio'])) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="empty-state d-none" data-filter-empty>
                    <h2>Sin coincidencias</h2>
                    <p class="mb-0">Prueba con otra palabra de búsqueda.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
