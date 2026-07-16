<aside class="admin-sidebar">
    <div class="sidebar-logo">
        <i class="fas fa-feather-alt"></i>
        <span>MES<em>Admin</em></span>
    </div>
    <nav class="sidebar-nav">
        <?php $p = $_GET['page'] ?? ''; ?>
        <a href="?page=admin_dashboard" class="sidebar-link <?= $p==='admin_dashboard'?'active':'' ?>">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
        <div class="sidebar-group-label">Contenido</div>
        <a href="?page=admin_aves" class="sidebar-link <?= $p==='admin_aves'?'active':'' ?>">
            <i class="fas fa-dove"></i> Aves
        </a>
        <a href="?page=admin_hoteles" class="sidebar-link <?= $p==='admin_hoteles'?'active':'' ?>">
            <i class="fas fa-hotel"></i> Hoteles
        </a>
        <a href="?page=admin_restaurantes" class="sidebar-link <?= $p==='admin_restaurantes'?'active':'' ?>">
            <i class="fas fa-utensils"></i> Restaurantes
        </a>
        <a href="?page=admin_rutas" class="sidebar-link <?= $p==='admin_rutas'?'active':'' ?>">
            <i class="fas fa-map-marked-alt"></i> Rutas
        </a>
        <a href="?page=admin_experiencias" class="sidebar-link <?= $p==='admin_experiencias'?'active':'' ?>">
            <i class="fas fa-star"></i> Experiencias
        </a>
        <div class="sidebar-group-label">Gestión</div>
        <a href="?page=admin_sugerencias" class="sidebar-link <?= $p==='admin_sugerencias'?'active':'' ?>">
            <i class="fas fa-lightbulb"></i> Sugerencias
        </a>
        <a href="?page=admin_usuarios" class="sidebar-link <?= $p==='admin_usuarios'?'active':'' ?>">
            <i class="fas fa-users"></i> Usuarios
        </a>
        <div class="sidebar-divider"></div>
        <a href="?page=home" class="sidebar-link">
            <i class="fas fa-globe"></i> Ver Sitio
        </a>
        <a href="?page=logout" class="sidebar-link sidebar-logout">
            <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
        </a>
    </nav>
    <div class="sidebar-user">
        <i class="fas fa-user-shield"></i>
        <span><?= htmlspecialchars($_SESSION['nombre'] ?? 'Admin') ?></span>
    </div>
</aside>
