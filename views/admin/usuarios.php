<?php
$pageTitle = 'Usuarios – Admin';
require_once BASE_PATH . '/views/layout/header.php';
?>
<div class="admin-layout">
    <?php include BASE_PATH . '/views/admin/sidebar.php'; ?>
    <div class="admin-main">
        <div class="admin-topbar">
            <h1><i class="fas fa-users"></i> Usuarios Registrados</h1>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Registro</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($items as $u): ?>
                <tr>
                    <td><?= $u['id'] ?></td>
                    <td>
                        <div class="user-row">
                            <div class="user-avatar"><?= mb_strtoupper(mb_substr($u['nombre'],0,1)) ?></div>
                            <?= htmlspecialchars($u['nombre']) ?>
                        </div>
                    </td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td>
                        <form action="?page=admin_usuario_rol" method="POST" class="rol-form">
                            <input type="hidden" name="id" value="<?= $u['id'] ?>">
                            <select name="rol" onchange="this.form.submit()"
                                    <?= $u['id'] == $_SESSION['usuario_id'] ? 'disabled' : '' ?>>
                                <option value="usuario" <?= $u['rol']==='usuario'?'selected':'' ?>>Usuario</option>
                                <option value="admin"   <?= $u['rol']==='admin'?'selected':'' ?>>Admin</option>
                            </select>
                        </form>
                    </td>
                    <td>
                        <span class="status-pill <?= $u['activo']?'active':'inactive' ?>">
                            <?= $u['activo']?'Activo':'Inactivo' ?>
                        </span>
                    </td>
                    <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                    <td class="table-actions">
                        <?php if ($u['id'] != $_SESSION['usuario_id']): ?>
                        <a href="?page=admin_usuario_toggle&id=<?= $u['id'] ?>"
                           class="btn-toggle <?= $u['activo']?'btn-deactivate':'btn-activate' ?>">
                            <i class="fas fa-<?= $u['activo']?'ban':'check' ?>"></i>
                            <?= $u['activo']?'Desactivar':'Activar' ?>
                        </a>
                        <?php else: ?>
                        <span class="you-badge"><i class="fas fa-user"></i> Tú</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

