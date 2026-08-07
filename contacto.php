<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$valores = [
    'nombre' => '',
    'correo' => '',
    'asunto' => '',
    'comentario' => '',
];
$errores = [];
$errorGeneral = false;
$enviado = isset($_GET['enviado']) && $_GET['enviado'] === '1';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resultado = validarContacto($_POST);
    $valores = $resultado['datos'];
    $errores = $resultado['errores'];

    if ($errores === []) {
        try {
            guardarContacto(conectarBaseDatos(), $valores);
            header('Location: contacto.php?enviado=1', true, 303);
            exit;
        } catch (Throwable) {
            $errorGeneral = true;
        }
    }
}

$tituloPagina = 'Contacto';
$paginaActiva = 'contacto';
$descripcionPagina = 'Envía una consulta a Librería Horizonte mediante nuestro formulario de contacto.';
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner contact-banner">
    <div class="container py-5 text-center">
        <span class="eyebrow">Estamos para ayudarte</span>
        <h1 class="display-5 fw-bold mb-2">Hablemos</h1>
        <p class="lead mb-0 mx-auto contact-intro">Envíanos tu consulta y la almacenaremos para darle seguimiento.</p>
    </div>
</section>

<section class="section-space contact-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-9">
                <?php if ($enviado): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="status">
                        <strong>Mensaje enviado.</strong> Gracias por comunicarte con nosotros.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar mensaje"></button>
                    </div>
                <?php endif; ?>

                <?php if ($errorGeneral): ?>
                    <div class="alert alert-danger" role="alert">
                        No fue posible guardar tu mensaje en este momento. Inténtalo de nuevo más tarde.
                    </div>
                <?php endif; ?>

                <?php if ($errores !== []): ?>
                    <div class="alert alert-danger" role="alert">
                        Revisa los campos señalados antes de enviar el formulario.
                    </div>
                <?php endif; ?>

                <div class="contact-card">
                    <div class="row g-0">
                        <div class="col-lg-4 contact-aside">
                            <span class="contact-aside-label">Contacto</span>
                            <h2>Cuéntanos cómo podemos ayudarte</h2>
                            <p>Completa los cuatro campos. Todos son obligatorios.</p>
                            <div class="contact-promise">
                                <span aria-hidden="true">✓</span>
                                <p class="mb-0">Tu información se procesa de forma segura y solo se usa para atender tu consulta.</p>
                            </div>
                        </div>
                        <div class="col-lg-8 p-4 p-md-5">
                            <form method="post" action="contacto.php" data-contact-form novalidate>
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-label" for="nombre">Nombre</label>
                                        <input
                                            class="form-control <?= isset($errores['nombre']) ? 'is-invalid' : '' ?>"
                                            id="nombre"
                                            name="nombre"
                                            type="text"
                                            value="<?= e($valores['nombre']) ?>"
                                            maxlength="100"
                                            autocomplete="name"
                                            placeholder="Tu nombre completo"
                                            required
                                            aria-describedby="errorNombre"
                                            aria-invalid="<?= isset($errores['nombre']) ? 'true' : 'false' ?>"
                                        >
                                        <div class="invalid-feedback" id="errorNombre" data-error-for="nombre" aria-live="polite"><?= e($errores['nombre'] ?? '') ?></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="correo">Correo electrónico</label>
                                        <input
                                            class="form-control <?= isset($errores['correo']) ? 'is-invalid' : '' ?>"
                                            id="correo"
                                            name="correo"
                                            type="email"
                                            value="<?= e($valores['correo']) ?>"
                                            maxlength="150"
                                            autocomplete="email"
                                            placeholder="nombre@ejemplo.com"
                                            required
                                            aria-describedby="errorCorreo"
                                            aria-invalid="<?= isset($errores['correo']) ? 'true' : 'false' ?>"
                                        >
                                        <div class="invalid-feedback" id="errorCorreo" data-error-for="correo" aria-live="polite"><?= e($errores['correo'] ?? '') ?></div>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label" for="asunto">Asunto</label>
                                        <input
                                            class="form-control <?= isset($errores['asunto']) ? 'is-invalid' : '' ?>"
                                            id="asunto"
                                            name="asunto"
                                            type="text"
                                            value="<?= e($valores['asunto']) ?>"
                                            maxlength="150"
                                            placeholder="Motivo de tu consulta"
                                            required
                                            aria-describedby="errorAsunto"
                                            aria-invalid="<?= isset($errores['asunto']) ? 'true' : 'false' ?>"
                                        >
                                        <div class="invalid-feedback" id="errorAsunto" data-error-for="asunto" aria-live="polite"><?= e($errores['asunto'] ?? '') ?></div>
                                    </div>
                                    <div class="col-12">
                                        <div class="d-flex justify-content-between gap-3">
                                            <label class="form-label" for="comentario">Comentario</label>
                                            <span class="character-count" aria-live="polite">
                                                <span data-character-count>0</span> caracteres
                                            </span>
                                        </div>
                                        <textarea
                                            class="form-control <?= isset($errores['comentario']) ? 'is-invalid' : '' ?>"
                                            id="comentario"
                                            name="comentario"
                                            rows="6"
                                            maxlength="<?= limiteComentario() ?>"
                                            placeholder="Escribe aquí tu mensaje"
                                            required
                                            data-character-source
                                            aria-describedby="ayudaComentario errorComentario"
                                            aria-invalid="<?= isset($errores['comentario']) ? 'true' : 'false' ?>"
                                        ><?= e($valores['comentario']) ?></textarea>
                                        <div class="invalid-feedback" id="errorComentario" data-error-for="comentario" aria-live="polite"><?= e($errores['comentario'] ?? '') ?></div>
                                        <div class="form-text" id="ayudaComentario">Máximo 16.000 caracteres; no se aceptan mensajes compuestos solo por espacios.</div>
                                    </div>
                                    <div class="col-12 d-flex justify-content-end">
                                        <button class="btn btn-primary btn-lg px-5" type="submit">Enviar mensaje</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
