<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Descubre la magia del turismo en Ébejico y Cañasgordas – aves, hoteles, restaurantes, rutas y experiencias únicas del occidente antioqueño.">
    <title><?= $pageTitle ?? 'Turismo Ébejico &amp; Cañasgordas' ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;700&family=Yellowtail&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>

<!-- ===== NAVBAR ===== -->
<header class="navbar glass" id="navbar">
    <div class="nav-container">
        <a href="<?= APP_URL ?>/index.php?page=home" class="nav-logo">
            <i class="fas fa-feather-alt" style="transform: rotate(-15deg); color: var(--green-light);"></i>
            <span style="letter-spacing: -0.5px;">MES<em style="color: var(--green-dark); font-weight: 400;">Turismo</em></span>
        </a>

        <!-- Filtro municipio (Dropdown) -->
        <div class="muni-dropdown">
            <?php
            $mf = $_SESSION['municipio_filter'] ?? 0;
            $mu = isset($municipios) ? $municipios : [];
            $currentMuni = 'Global';
            foreach($mu as $m) if($mf === (int)$m['id']) $currentMuni = $m['nombre'];
            ?>
            <button class="muni-dropbtn">
                <i class="fas fa-map-marker-alt"></i> <span><?= htmlspecialchars($currentMuni) ?></span> <i class="fas fa-chevron-down"></i>
            </button>
            <div class="muni-dropdown-content shadow-lg glass">
                <a href="?page=<?= $_GET['page'] ?? 'home' ?>&municipio=0" class="<?= $mf === 0 ? 'active' : '' ?>">
                    <i class="fas fa-globe-americas"></i> Global
                </a>
                <?php foreach ($mu as $m): ?>
                <a href="?page=<?= $_GET['page'] ?? 'home' ?>&municipio=<?= $m['id'] ?>"
                   class="<?= $mf === (int)$m['id'] ? 'active' : '' ?>">
                    <i class="fas fa-city"></i> <?= htmlspecialchars($m['nombre']) ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Nav links -->
        <nav class="nav-links" id="navLinks">
            <a href="<?= APP_URL ?>/index.php?page=home" class="<?= ($_GET['page'] ?? 'home') === 'home' ? 'active' : '' ?>"><i class="fas fa-home"></i></a>
            <a href="<?= APP_URL ?>/index.php?page=aves">Aves</a>
            <a href="<?= APP_URL ?>/index.php?page=hoteles">Hoteles</a>
            <a href="<?= APP_URL ?>/index.php?page=restaurantes">Restaurantes</a>
            <a href="<?= APP_URL ?>/index.php?page=rutas">Rutas</a>
            <a href="<?= APP_URL ?>/index.php?page=experiencias">Experiencias</a>
            
            <div class="nav-divider" style="width: 1px; height: 20px; background: rgba(0,0,0,0.1); margin: 0 0.5rem;"></div>

            <?php if (isLoggedIn()): ?>
                <?php if (isAdmin()): ?>
                <a href="<?= APP_URL ?>/index.php?page=admin_dashboard" class="btn-admin shadow-sm">
                    <i class="fas fa-th-large"></i> Panel
                </a>
                <?php endif; ?>
                <div class="user-menu">
                    <a href="<?= APP_URL ?>/index.php?page=logout" class="btn-logout" title="Cerrar Sesión">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
            <?php else: ?>
                <a href="<?= APP_URL ?>/index.php?page=login" class="btn-nav-login shadow-sm" style="padding: .6rem 1.5rem; border-radius: 50px;">
                    <i class="fas fa-sign-in-alt"></i> Ingresar
                </a>
            <?php endif; ?>
        </nav>

        <button class="nav-toggle" id="navToggle" aria-label="Menú">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>

<!-- Flash messages -->
<?php $flash = getFlash(); if ($flash): ?>
<div class="flash flash-<?= $flash['type'] ?>" id="flashMsg">
    <i class="fas fa-<?= $flash['type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
    <?= htmlspecialchars($flash['msg']) ?>
    <button onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
</div>
<?php endif; ?>

<main class="main-content">
