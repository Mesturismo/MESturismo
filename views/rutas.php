<?php
$pageTitle = 'Rutas – Turismo Ébejico & Cañasgordas';
$municipios = $municipios ?? [];
require_once BASE_PATH . '/views/layout/header.php';
$dificultad_colors = ['facil'=>'#27ae60','moderado'=>'#f39c12','dificil'=>'#e74c3c'];
$dificultad_icons  = ['facil'=>'fa-walking','moderado'=>'fa-hiking','dificil'=>'fa-mountain'];
?>
<section class="page-hero page-hero-rutas">
    <div class="page-hero-overlay"></div>
    <div class="page-hero-content">
        <span class="section-tag">Senderismo</span>
        <h1><i class="fas fa-map-marked-alt"></i> Rutas y Senderos</h1>
        <p>Recorre paisajes únicos entre montañas, ríos y bosques nublados</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="filter-bar">
            <?php $mf = $_SESSION['municipio_filter'] ?? 0; ?>
            <a href="?page=rutas&municipio=0" class="filter-btn <?= $mf==0?'active':'' ?>"><i class="fas fa-globe"></i> Todos</a>
            <?php foreach ($municipios as $m): ?>
            <a href="?page=rutas&municipio=<?= $m['id'] ?>" class="filter-btn <?= $mf==$m['id']?'active':'' ?>">
                <i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($m['nombre']) ?>
            </a>
            <?php endforeach; ?>
        </div>

        <?php if (empty($items)): ?>
        <div class="empty-state"><i class="fas fa-route"></i><h3>No hay rutas registradas</h3></div>
        <?php else: ?>
        <div class="cards-grid">
            <?php foreach ($items as $r): ?>
            <?php $dif = $r['dificultad'] ?? 'moderado'; ?>
            <div class="card ruta-card animate-in">
                <div class="card-img">
                    <img src="<?= get_image_url($r['imagen']??'') ?>" alt="<?= htmlspecialchars($r['nombre']) ?>" loading="lazy">
                    <span class="card-badge"><?= htmlspecialchars($r['municipio']) ?></span>
                    <span class="dificultad-badge" style="background:<?= $dificultad_colors[$dif] ?>">
                        <i class="fas <?= $dificultad_icons[$dif] ?>"></i> <?= ucfirst($dif) ?>
                    </span>
                </div>
                <div class="card-body">
                    <h3><?= htmlspecialchars($r['nombre']) ?></h3>
                    <p><?= htmlspecialchars($r['descripcion']) ?></p>
                    <div class="ruta-meta">
                        <?php if ($r['duracion']): ?>
                        <div class="ruta-stat"><i class="fas fa-clock"></i><span><?= htmlspecialchars($r['duracion']) ?></span></div>
                        <?php endif; ?>
                        <?php if ($r['distancia']): ?>
                        <div class="ruta-stat"><i class="fas fa-route"></i><span><?= htmlspecialchars($r['distancia']) ?></span></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

