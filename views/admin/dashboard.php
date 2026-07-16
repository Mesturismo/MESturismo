<?php
$pageTitle = 'Dashboard Admin – Turismo MES';
require_once BASE_PATH . '/views/layout/header.php';
?>
<div class="admin-layout">
    <?php include BASE_PATH . '/views/admin/sidebar.php'; ?>
    <div class="admin-main">
        <div class="admin-topbar">
            <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
            <span class="admin-date"><?= date('d \d\e F \d\e Y') ?></span>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card stat-aves">
                <div class="stat-icon"><i class="fas fa-dove"></i></div>
                <div class="stat-info">
                    <span class="stat-number"><?= $stats['aves'] ?></span>
                    <span class="stat-label">Aves</span>
                </div>
                <a href="?page=admin_aves" class="stat-link">Ver <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="stat-card stat-hoteles">
                <div class="stat-icon"><i class="fas fa-hotel"></i></div>
                <div class="stat-info">
                    <span class="stat-number"><?= $stats['hoteles'] ?></span>
                    <span class="stat-label">Hoteles</span>
                </div>
                <a href="?page=admin_hoteles" class="stat-link">Ver <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="stat-card stat-rest">
                <div class="stat-icon"><i class="fas fa-utensils"></i></div>
                <div class="stat-info">
                    <span class="stat-number"><?= $stats['restaurantes'] ?></span>
                    <span class="stat-label">Restaurantes</span>
                </div>
                <a href="?page=admin_restaurantes" class="stat-link">Ver <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="stat-card stat-rutas">
                <div class="stat-icon"><i class="fas fa-map-marked-alt"></i></div>
                <div class="stat-info">
                    <span class="stat-number"><?= $stats['rutas'] ?></span>
                    <span class="stat-label">Rutas</span>
                </div>
                <a href="?page=admin_rutas" class="stat-link">Ver <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="stat-card stat-exp">
                <div class="stat-icon"><i class="fas fa-star"></i></div>
                <div class="stat-info">
                    <span class="stat-number"><?= $stats['experiencias'] ?></span>
                    <span class="stat-label">Experiencias</span>
                </div>
                <a href="?page=admin_experiencias" class="stat-link">Ver <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="stat-card stat-sug <?= $stats['pendientes'] > 0 ? 'has-badge' : '' ?>">
                <div class="stat-icon"><i class="fas fa-lightbulb"></i></div>
                <div class="stat-info">
                    <span class="stat-number"><?= $stats['sugerencias'] ?></span>
                    <span class="stat-label">Sugerencias
                        <?php if ($stats['pendientes'] > 0): ?>
                        <span class="badge-pending"><?= $stats['pendientes'] ?> pendientes</span>
                        <?php endif; ?>
                    </span>
                </div>
                <a href="?page=admin_sugerencias" class="stat-link">Ver <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="stat-card stat-users">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-info">
                    <span class="stat-number"><?= $stats['usuarios'] ?></span>
                    <span class="stat-label">Usuarios</span>
                </div>
                <a href="?page=admin_usuarios" class="stat-link">Ver <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="admin-section">
            <h2><i class="fas fa-bolt"></i> Acciones Rápidas</h2>
            <div class="quick-actions">
                <a href="?page=admin_aves" class="qa-btn"><i class="fas fa-dove"></i> Gestionar Aves</a>
                <a href="?page=admin_hoteles" class="qa-btn"><i class="fas fa-hotel"></i> Gestionar Hoteles</a>
                <a href="?page=admin_restaurantes" class="qa-btn"><i class="fas fa-utensils"></i> Restaurantes</a>
                <a href="?page=admin_rutas" class="qa-btn"><i class="fas fa-route"></i> Rutas</a>
                <a href="?page=admin_experiencias" class="qa-btn"><i class="fas fa-star"></i> Experiencias</a>
                <a href="?page=admin_sugerencias" class="qa-btn qa-urgent"><i class="fas fa-lightbulb"></i> Sugerencias <?= $stats['pendientes']>0?"({$stats['pendientes']})":''; ?></a>
            </div>
        </div>
    </div>
</div>

