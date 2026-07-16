<?php
$pageTitle = 'Sugerencias – Turismo Ébejico & Cañasgordas';
require_once BASE_PATH . '/views/layout/header.php';
?>
<section class="page-hero page-hero-sugerencias">
    <div class="page-hero-overlay"></div>
    <div class="page-hero-content">
        <span class="section-tag">Comunidad</span>
        <h1><i class="fas fa-lightbulb"></i> Envía tu Sugerencia</h1>
        <p>Tu conocimiento local enriquece esta plataforma para todos</p>
    </div>
</section>

<section class="section">
    <div class="container container-sm">
        <div class="form-card">
            <div class="form-card-header">
                <i class="fas fa-paper-plane"></i>
                <h2>Nueva Sugerencia</h2>
                <p>Cuéntanos sobre un lugar, ave, ruta o experiencia que debería estar aquí</p>
            </div>
            <form action="<?= APP_URL ?>/index.php?page=sugerencia_store" method="POST" class="sug-form">

                <div class="form-row">
                    <div class="form-group">
                        <label for="sug-nombre"><i class="fas fa-user"></i> Tu nombre</label>
                        <input type="text" id="sug-nombre" name="nombre"
                               value="<?= isLoggedIn() ? htmlspecialchars($_SESSION['nombre']) : '' ?>"
                               placeholder="¿Cómo te llamas?" required>
                    </div>
                    <div class="form-group">
                        <label for="sug-email"><i class="fas fa-envelope"></i> Correo electrónico</label>
                        <input type="email" id="sug-email" name="email"
                               value="<?= isLoggedIn() ? htmlspecialchars($_SESSION['email']) : '' ?>"
                               placeholder="tu@correo.com">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="sug-tipo"><i class="fas fa-tag"></i> Tipo de sugerencia</label>
                        <select id="sug-tipo" name="tipo" required>
                            <option value="otro">Otro</option>
                            <option value="ave">Ave</option>
                            <option value="hotel">Hotel / Alojamiento</option>
                            <option value="restaurante">Restaurante</option>
                            <option value="ruta">Ruta / Sendero</option>
                            <option value="experiencia">Experiencia</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="sug-municipio"><i class="fas fa-map-marker-alt"></i> Municipio</label>
                        <select id="sug-municipio" name="municipio_id">
                            <option value="">-- Seleccionar --</option>
                            <?php foreach ($municipios as $m): ?>
                            <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="sug-titulo"><i class="fas fa-heading"></i> Título de la sugerencia *</label>
                    <input type="text" id="sug-titulo" name="titulo" placeholder="Ej: Cascada Los Naranjos en Ébejico" required>
                </div>

                <div class="form-group">
                    <label for="sug-desc"><i class="fas fa-align-left"></i> Descripción detallada *</label>
                    <textarea id="sug-desc" name="descripcion" rows="6"
                              placeholder="Cuéntanos todo sobre tu sugerencia: ubicación, características especiales, por qué debería estar en la plataforma..." required></textarea>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Enviar Sugerencia
                </button>
            </form>
        </div>

        <!-- Info box -->
        <div class="info-cards-row">
            <div class="info-card">
                <i class="fas fa-clock"></i>
                <h4>Revisión en 48h</h4>
                <p>Nuestro equipo revisa cada sugerencia cuidadosamente.</p>
            </div>
            <div class="info-card">
                <i class="fas fa-check-circle"></i>
                <h4>Se publica si aplica</h4>
                <p>Las sugerencias aprobadas aparecen en la plataforma.</p>
            </div>
            <div class="info-card">
                <i class="fas fa-reply"></i>
                <h4>Recibes respuesta</h4>
                <p>Te notificamos el resultado por correo electrónico.</p>
            </div>
        </div>
    </div>
</section>

