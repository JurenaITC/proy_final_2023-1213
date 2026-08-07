<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$estadisticas = null;
$errorCarga = false;

try {
    $estadisticas = obtenerEstadisticas(conectarBaseDatos());
} catch (Throwable) {
    $errorCarga = true;
}

$tituloPagina = 'Inicio';
$paginaActiva = 'inicio';
$descripcionPagina = 'Descubre los libros y autores disponibles en Librería Horizonte.';
require __DIR__ . '/includes/header.php';
?>
<section class="hero-section">
    <div class="container py-5 py-lg-6">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="eyebrow">Tu próxima lectura empieza aquí</span>
                <h1 class="display-3 fw-bold mt-3">Historias e ideas para ampliar tu horizonte</h1>
                <p class="hero-copy lead mt-4">
                    Explora el catálogo de nuestra librería online, conoce a sus autores y encuentra
                    información clara de cada publicación.
                </p>
                <div class="d-flex flex-column flex-sm-row gap-3 mt-4">
                    <a class="btn btn-primary btn-lg" href="libros.php">Explorar libros</a>
                    <a class="btn btn-outline-light btn-lg" href="autores.php">Conocer autores</a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-card" aria-label="Resumen del catálogo">
                    <span class="hero-card-icon" aria-hidden="true">Aa</span>
                    <p class="hero-card-quote">Una colección para aprender, descubrir y volver a leer.</p>
                    <?php if ($estadisticas !== null): ?>
                        <div class="row g-3 mt-2">
                            <div class="col-6">
                                <div class="stat-card">
                                    <strong><?= e($estadisticas['libros']) ?></strong>
                                    <span>libros</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-card">
                                    <strong><?= e($estadisticas['autores']) ?></strong>
                                    <span>autores</span>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <p class="small text-white-50 mb-0 mt-3">Las cifras estarán disponibles al conectar la base de datos.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-space">
    <div class="container">
        <?php if ($errorCarga): ?>
            <div class="alert alert-warning" role="status">
                El portal está disponible, pero no fue posible consultar las estadísticas en este momento.
            </div>
        <?php endif; ?>
        <div class="section-heading text-center mx-auto">
            <span class="eyebrow text-primary">Explora la librería</span>
            <h2 class="display-6 fw-bold mt-2">Todo lo esencial, a pocos clics</h2>
            <p class="text-secondary">Consulta el catálogo completo o descubre quién escribió cada obra.</p>
        </div>
        <div class="row g-4 mt-3">
            <div class="col-md-6 col-lg-4">
                <a class="feature-card h-100" href="libros.php">
                    <span class="feature-number">01</span>
                    <h3>Catálogo de libros</h3>
                    <p>Revisa títulos, categorías, precios, fechas, editoriales y autores.</p>
                    <span class="feature-link">Ver catálogo <span aria-hidden="true">→</span></span>
                </a>
            </div>
            <div class="col-md-6 col-lg-4">
                <a class="feature-card h-100" href="autores.php">
                    <span class="feature-number">02</span>
                    <h3>Directorio de autores</h3>
                    <p>Encuentra rápidamente la información disponible de cada autor.</p>
                    <span class="feature-link">Ver autores <span aria-hidden="true">→</span></span>
                </a>
            </div>
            <div class="col-md-6 col-lg-4">
                <a class="feature-card h-100" href="contacto.php">
                    <span class="feature-number">03</span>
                    <h3>Canal de contacto</h3>
                    <p>Envíanos una consulta mediante un formulario breve y seguro.</p>
                    <span class="feature-link">Escribir mensaje <span aria-hidden="true">→</span></span>
                </a>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
