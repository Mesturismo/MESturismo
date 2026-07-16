<?php
$pageTitle = 'Sugerencias – Admin';
require_once BASE_PATH . '/views/layout/header.php';
$estadoColors = ['pendiente'=>'#f39c12','revisado'=>'#3498db','aprobado'=>'#27ae60','rechazado'=>'#e74c3c'];
?>
<div class="admin-layout">
    <?php include BASE_PATH . '/views/admin/sidebar.php'; ?>
    <div class="admin-main">
        <div class="admin-topbar">
            <h1><i class="fas fa-lightbulb"></i> Sugerencias</h1>
        </div>

        <?php if (empty($items)): ?>
        <div class="empty-state"><i class="fas fa-lightbulb"></i><h3>No hay sugerencias aún</h3></div>
        <?php else: ?>
        <div class="sug-admin-list">
            <?php foreach ($items as $s): ?>
            <div class="sug-admin-card">
                <div class="sug-admin-head">
                    <div>
                        <span class="sug-tipo"><?= ucfirst($s['tipo']) ?></span>
                        <?php if ($s['municipio']): ?>
                        <span class="muni-pill"><?= htmlspecialchars($s['municipio']) ?></span>
                        <?php endif; ?>
                        <span class="sug-estado" style="background:<?= $estadoColors[$s['estado']] ?>">
                            <?= ucfirst($s['estado']) ?>
                        </span>
                    </div>
                    <div class="sug-actions-top">
                        <small><?= date('d/m/Y H:i', strtotime($s['created_at'])) ?></small>
                        <a href="?page=admin_sugerencia_delete&id=<?= $s['id'] ?>"
                           class="btn-delete-sm" onclick="return confirm('¿Eliminar sugerencia?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </div>
                </div>
                <h3><?= htmlspecialchars($s['titulo']) ?></h3>
                <p class="sug-from"><i class="fas fa-user"></i> <?= htmlspecialchars($s['nombre']??'Anónimo') ?>
                    <?php if ($s['email']): ?> · <i class="fas fa-envelope"></i> <?= htmlspecialchars($s['email']) ?><?php endif; ?>
                </p>
                <p><?= nl2br(htmlspecialchars($s['descripcion'])) ?></p>

                <?php if ($s['respuesta']): ?>
                <div class="sug-respuesta">
                    <strong><i class="fas fa-reply"></i> Respuesta del administrador:</strong>
                    <p><?= nl2br(htmlspecialchars($s['respuesta'])) ?></p>
                </div>
                <?php endif; ?>

                <details class="sug-reply-form">
                    <summary><i class="fas fa-pen"></i> Responder / Cambiar estado</summary>
                    <form action="?page=admin_sugerencia_responder" method="POST" class="reply-form">
                        <input type="hidden" name="id" value="<?= $s['id'] ?>">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Estado</label>
                                <select name="estado">
                                    <option value="pendiente" <?= $s['estado']==='pendiente'?'selected':'' ?>>Pendiente</option>
                                    <option value="revisado"  <?= $s['estado']==='revisado'?'selected':'' ?>>Revisado</option>
                                    <option value="aprobado"  <?= $s['estado']==='aprobado'?'selected':'' ?>>Aprobado</option>
                                    <option value="rechazado" <?= $s['estado']==='rechazado'?'selected':'' ?>>Rechazado</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Respuesta</label>
                            <textarea name="respuesta" rows="3" placeholder="Escribe una respuesta..."><?= htmlspecialchars($s['respuesta']??'') ?></textarea>
                        </div>
                        <button type="submit" class="btn-modal-save"><i class="fas fa-save"></i> Guardar respuesta</button>
                    </form>
                </details>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

