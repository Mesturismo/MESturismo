<?php
$pageTitle = 'Página no encontrada – Turismo MES';
require_once BASE_PATH . '/views/layout/header.php';
?>
<section class="error-section">
    <div class="error-content">
        <div class="error-number">404</div>
        <i class="fas fa-feather-alt error-icon"></i>
        <h1>Página no encontrada</h1>
        <p>La página que buscas no existe o fue movida.</p>
        <a href="<?= APP_URL ?>/index.php?page=home" class="btn-cta-main">
            <i class="fas fa-home"></i> Volver al inicio
        </a>
    </div>
</section>
<?php require_once BASE_PATH . '/views/layout/footer.php'; ?>
