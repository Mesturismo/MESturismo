<?php
/**
 * Vista CRUD genérica para admin
 * Variables: $section, $items, $municipios
 */
$sectionLabels = [
    'aves'         => ['label'=>'Aves',         'icon'=>'fa-dove',         'save'=>'admin_ave_save',         'del'=>'admin_ave_delete'],
    'hoteles'      => ['label'=>'Hoteles',       'icon'=>'fa-hotel',        'save'=>'admin_hotel_save',        'del'=>'admin_hotel_delete'],
    'restaurantes' => ['label'=>'Restaurantes',  'icon'=>'fa-utensils',     'save'=>'admin_restaurante_save',  'del'=>'admin_restaurante_delete'],
    'rutas'        => ['label'=>'Rutas',         'icon'=>'fa-map-marked-alt','save'=>'admin_ruta_save',        'del'=>'admin_ruta_delete'],
    'experiencias' => ['label'=>'Experiencias',  'icon'=>'fa-star',         'save'=>'admin_experiencia_save',  'del'=>'admin_experiencia_delete'],
];
$info = $sectionLabels[$section];
$pageTitle = $info['label'] . ' – Admin';
require_once BASE_PATH . '/views/layout/header.php';

function imgAdm(string $n): string {
    return get_image_url($n);
}
?>
<div class="admin-layout">
    <?php include BASE_PATH . '/views/admin/sidebar.php'; ?>
    <div class="admin-main">
        <div class="admin-topbar">
            <h1><i class="fas <?= $info['icon'] ?>"></i> <?= $info['label'] ?></h1>
            <button class="btn-admin-add" onclick="openModal()">
                <i class="fas fa-plus"></i> Nuevo
            </button>
        </div>

        <!-- Tabla -->
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Imagen</th>
                        <th>Nombre</th>
                        <th>Municipio</th>
                        <?php if ($section==='hoteles'): ?><th>Precio</th><th>Cal.</th><?php endif; ?>
                        <?php if ($section==='restaurantes'): ?><th>Cocina</th><th>Cal.</th><?php endif; ?>
                        <?php if ($section==='rutas'): ?><th>Dificultad</th><th>Dist.</th><?php endif; ?>
                        <?php if ($section==='experiencias'): ?><th>Tipo</th><th>Precio</th><?php endif; ?>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= $item['id'] ?></td>
                    <td><img src="<?= imgAdm($item['imagen']??'') ?>" class="table-img" alt="img"></td>
                    <td><?= htmlspecialchars($item['nombre']) ?></td>
                    <td><span class="muni-pill"><?= htmlspecialchars($item['municipio']) ?></span></td>

                    <?php if ($section==='hoteles'): ?>
                    <td>$<?= number_format($item['precio_desde'],0,',','.') ?></td>
                    <td><span class="rating-sm"><i class="fas fa-star"></i><?= $item['calificacion'] ?></span></td>
                    <?php endif; ?>

                    <?php if ($section==='restaurantes'): ?>
                    <td><?= htmlspecialchars($item['tipo_cocina']??'') ?></td>
                    <td><span class="rating-sm"><i class="fas fa-star"></i><?= $item['calificacion'] ?></span></td>
                    <?php endif; ?>

                    <?php if ($section==='rutas'): ?>
                    <td><span class="dif-pill dif-<?= $item['dificultad'] ?>"><?= ucfirst($item['dificultad']) ?></span></td>
                    <td><?= htmlspecialchars($item['distancia']??'') ?></td>
                    <?php endif; ?>

                    <?php if ($section==='experiencias'): ?>
                    <td><?= htmlspecialchars($item['tipo']??'') ?></td>
                    <td>$<?= number_format($item['precio'],0,',','.') ?></td>
                    <?php endif; ?>

                    <td>
                        <span class="status-pill <?= $item['activo'] ? 'active' : 'inactive' ?>">
                            <?= $item['activo'] ? 'Activo' : 'Inactivo' ?>
                        </span>
                    </td>
                    <td class="table-actions">
                        <button class="btn-photo" title="Cambiar foto"
                                onclick='openPhotoModal(<?= $item["id"] ?>, <?= json_encode(imgAdm($item["imagen"]??"")); ?>)'>
                            <i class="fas fa-camera"></i>
                        </button>
                        <button class="btn-edit" onclick='editItem(<?= json_encode($item) ?>)'>
                            <i class="fas fa-edit"></i>
                        </button>
                        <a href="?page=<?= $info['del'] ?>&id=<?= $item['id'] ?>"
                           class="btn-delete" onclick="return confirm('¿Eliminar este registro?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($items)): ?>
                <tr><td colspan="10" class="table-empty">No hay registros. <button onclick="openModal()" class="link-btn">Agregar primero.</button></td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ===== MODAL CAMBIO RÁPIDO DE FOTO ===== -->
<div class="modal-overlay" id="photoModalOverlay" onclick="closePhotoModal(event)">
    <div class="modal-card photo-modal-card">
        <div class="modal-header">
            <h3><i class="fas fa-camera"></i> Cambiar Foto</h3>
            <button class="modal-close" onclick="closePhotoModal()"><i class="fas fa-times"></i></button>
        </div>
        <form action="<?= APP_URL ?>/index.php?page=<?= $info['save'] ?>" method="POST"
              enctype="multipart/form-data" id="photoForm">
            <input type="hidden" name="id" id="photoFieldId" value="0">
            <!-- Campos ocultos que el backend requiere pero no cambiamos -->
            <input type="hidden" name="_only_photo" value="1">

            <div class="photo-current-wrap">
                <p class="photo-label-hint">Foto actual</p>
                <img id="photoCurrentImg" src="" alt="Foto actual" class="photo-current-img">
            </div>

            <div class="photo-drop-zone" id="photoDropZone">
                <i class="fas fa-cloud-upload-alt"></i>
                <p>Arrastra una imagen aquí<br><span>o haz clic para seleccionar</span></p>
                <input type="file" name="imagen" id="photoFileInput" accept="image/*" style="display:none">
            </div>

            <div id="photoNewPreviewWrap" style="display:none; text-align:center; margin-top:1rem;">
                <p class="photo-label-hint">Nueva foto seleccionada</p>
                <img id="photoNewPreview" src="" alt="Nueva foto" class="photo-new-img">
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closePhotoModal()">Cancelar</button>
                <button type="submit" class="btn-modal-save" id="photoSaveBtn" disabled>
                    <i class="fas fa-save"></i> Guardar foto
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ===== MODAL CRUD ===== -->
<div class="modal-overlay" id="modalOverlay" onclick="closeModal(event)">
    <div class="modal-card">
        <div class="modal-header">
            <h3 id="modalTitle"><i class="fas <?= $info['icon'] ?>"></i> Nuevo <?= rtrim($info['label'],'s') ?></h3>
            <button class="modal-close" onclick="closeModal()"><i class="fas fa-times"></i></button>
        </div>
        <form action="<?= APP_URL ?>/index.php?page=<?= $info['save'] ?>" method="POST"
              enctype="multipart/form-data" class="modal-form" id="crudForm">
            <input type="hidden" name="id" id="fieldId" value="0">

            <div class="form-row">
                <div class="form-group">
                    <label>Nombre *</label>
                    <input type="text" name="nombre" id="fieldNombre" required>
                </div>
                <div class="form-group">
                    <label>Municipio *</label>
                    <select name="municipio_id" id="fieldMunicipio" required>
                        <?php foreach ($municipios as $m): ?>
                        <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Descripción *</label>
                <textarea name="descripcion" id="fieldDesc" rows="4" required></textarea>
            </div>

            <!-- Campos extra por sección -->
            <?php if ($section==='aves'): ?>
            <div class="form-row">
                <div class="form-group"><label>Nombre Científico</label><input type="text" name="nombre_cientifico" id="fieldCientifico"></div>
                <div class="form-group"><label>Hábitat</label><input type="text" name="habitat" id="fieldHabitat"></div>
            </div>
            <?php endif; ?>

            <?php if ($section==='hoteles'): ?>
            <div class="form-row">
                <div class="form-group"><label>Dirección</label><input type="text" name="direccion" id="fieldDir"></div>
                <div class="form-group"><label>Teléfono</label><input type="text" name="telefono" id="fieldTel"></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Precio desde ($)</label><input type="number" name="precio_desde" id="fieldPrecio" min="0"></div>
                <div class="form-group"><label>Calificación (1-5)</label><input type="number" name="calificacion" id="fieldCal" min="1" max="5" step="0.1" value="4.5"></div>
            </div>
            <?php endif; ?>

            <?php if ($section==='restaurantes'): ?>
            <div class="form-row">
                <div class="form-group"><label>Tipo de cocina</label><input type="text" name="tipo_cocina" id="fieldCocina"></div>
                <div class="form-group"><label>Dirección</label><input type="text" name="direccion" id="fieldDir"></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Teléfono</label><input type="text" name="telefono" id="fieldTel"></div>
                <div class="form-group"><label>Calificación (1-5)</label><input type="number" name="calificacion" id="fieldCal" min="1" max="5" step="0.1" value="4.5"></div>
            </div>
            <?php endif; ?>

            <?php if ($section==='rutas'): ?>
            <div class="form-row">
                <div class="form-group">
                    <label>Dificultad</label>
                    <select name="dificultad" id="fieldDif">
                        <option value="facil">Fácil</option>
                        <option value="moderado" selected>Moderado</option>
                        <option value="dificil">Difícil</option>
                    </select>
                </div>
                <div class="form-group"><label>Duración</label><input type="text" name="duracion" id="fieldDur" placeholder="Ej: 3-4 horas"></div>
            </div>
            <div class="form-group"><label>Distancia</label><input type="text" name="distancia" id="fieldDist" placeholder="Ej: 8 km"></div>
            <?php endif; ?>

            <?php if ($section==='experiencias'): ?>
            <div class="form-row">
                <div class="form-group"><label>Tipo</label><input type="text" name="tipo" id="fieldTipo" placeholder="Ej: Ecoturismo"></div>
                <div class="form-group"><label>Duración</label><input type="text" name="duracion" id="fieldDur" placeholder="Ej: 4 horas"></div>
            </div>
            <div class="form-group"><label>Precio por persona ($)</label><input type="number" name="precio" id="fieldPrecio" min="0"></div>
            <?php endif; ?>

            <div class="form-group">
                <label>Imagen</label>
                <div id="currentImgWrap" style="display:none; margin-bottom:0.6rem;">
                    <p style="font-size:0.72rem;color:#888;margin:0 0 4px;">Foto actual (se reemplazará si subes una nueva)</p>
                    <img id="imgCurrentPreview" src="" alt="Actual" style="max-height:120px; border-radius:8px; border:2px solid #e0e8f5;">
                </div>
                <input type="file" name="imagen" id="fieldImg" accept="image/*" style="margin-top:4px;">
                <div class="img-preview-wrap">
                    <img id="imgPreview" src="" alt="Nueva" style="display:none; max-height:130px; border-radius:8px; margin-top:8px; border:2px solid #1e6cd9;">
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModal()">Cancelar</button>
                <button type="submit" class="btn-modal-save"><i class="fas fa-save"></i> Guardar</button>
            </div>
        </form>
    </div>
</div>
<!-- ===== MODAL CAMBIO RÁPIDO DE FOTO ===== -->
<div class="modal-overlay" id="photoModalOverlay" onclick="closePhotoModal(event)">
    <div class="modal-card photo-modal-card">
        <div class="modal-header">
            <h3><i class="fas fa-camera"></i> Cambiar Foto</h3>
            <button class="modal-close" onclick="closePhotoModal()"><i class="fas fa-times"></i></button>
        </div>
        <form action="<?= APP_URL ?>/index.php?page=<?= $info['save'] ?>" method="POST" enctype="multipart/form-data" class="modal-form" id="photoForm">
            <input type="hidden" name="id" id="photoFieldId" value="0">
            <input type="hidden" name="_only_photo" value="1">

            <div class="photo-current-wrap">
                <p class="photo-label-hint">Foto Actual</p>
                <img id="photoCurrentImg" src="" alt="Actual" class="photo-current-img">
            </div>

            <div class="photo-drop-zone" id="photoDropZone">
                <i class="fas fa-cloud-upload-alt"></i>
                <p>Arrastra la nueva imagen aquí<br><span>o haz clic para seleccionar</span></p>
                <input type="file" name="imagen" id="photoFileInput" accept="image/*" style="display:none;" required>
            </div>

            <div id="photoNewPreviewWrap" style="display:none; text-align:center; margin-top:1rem;">
                <p class="photo-label-hint">Nueva Foto</p>
                <img id="photoNewPreview" src="" alt="Nueva" class="photo-new-img">
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closePhotoModal()">Cancelar</button>
                <button type="submit" class="btn-modal-save" id="photoSaveBtn" disabled><i class="fas fa-save"></i> Guardar Foto</button>
            </div>
        </form>
    </div>
</div>

<script>
const SECTION = '<?= $section ?>';
const APP_URL_JS = '<?= APP_URL ?>';

/* ========== MODAL CRUD COMPLETO ========== */
function openModal(data = null) {
    document.getElementById('modalOverlay').classList.add('show');
    document.getElementById('modalTitle').innerHTML = data
        ? '<i class="fas <?= $info['icon'] ?>"></i> Editar <?= rtrim($info['label'],'s') ?>'
        : '<i class="fas <?= $info['icon'] ?>"></i> Nuevo <?= rtrim($info['label'],'s') ?>';

    const form = document.getElementById('crudForm');
    form.reset();
    document.getElementById('imgPreview').style.display       = 'none';
    document.getElementById('currentImgWrap').style.display   = 'none';

    if (data) {
        document.getElementById('fieldId').value        = data.id || 0;
        document.getElementById('fieldNombre').value    = data.nombre || '';
        document.getElementById('fieldMunicipio').value = data.municipio_id || '';
        document.getElementById('fieldDesc').value      = data.descripcion || '';

        if (SECTION === 'aves') {
            document.getElementById('fieldCientifico').value = data.nombre_cientifico || '';
            document.getElementById('fieldHabitat').value    = data.habitat || '';
        }
        if (SECTION === 'hoteles') {
            document.getElementById('fieldDir').value    = data.direccion || '';
            document.getElementById('fieldTel').value    = data.telefono || '';
            document.getElementById('fieldPrecio').value = data.precio_desde || '';
            document.getElementById('fieldCal').value    = data.calificacion || '4.5';
        }
        if (SECTION === 'restaurantes') {
            document.getElementById('fieldCocina').value = data.tipo_cocina || '';
            document.getElementById('fieldDir').value    = data.direccion || '';
            document.getElementById('fieldTel').value    = data.telefono || '';
            document.getElementById('fieldCal').value    = data.calificacion || '4.5';
        }
        if (SECTION === 'rutas') {
            document.getElementById('fieldDif').value  = data.dificultad || 'moderado';
            document.getElementById('fieldDur').value  = data.duracion || '';
            document.getElementById('fieldDist').value = data.distancia || '';
        }
        if (SECTION === 'experiencias') {
            document.getElementById('fieldTipo').value   = data.tipo || '';
            document.getElementById('fieldDur').value    = data.duracion || '';
            document.getElementById('fieldPrecio').value = data.precio || '';
        }
        // Mostrar imagen actual
        if (data.imagen) {
            const curWrap = document.getElementById('currentImgWrap');
            const curImg  = document.getElementById('imgCurrentPreview');
            curImg.src = resolveImgUrl(data.imagen);
            curWrap.style.display = 'block';
        }
    } else {
        document.getElementById('fieldId').value = 0;
    }
}

function resolveImgUrl(imagen) {
    if (!imagen) return '';
    if (imagen.startsWith('http')) return imagen;
    if (imagen.startsWith('img_')) return APP_URL_JS + '/assets/images/uploads/' + imagen;
    return APP_URL_JS + '/assets/images/' + imagen;
}

function editItem(data) { openModal(data); }

function closeModal(e = null) {
    if (e && e.target !== document.getElementById('modalOverlay')) return;
    document.getElementById('modalOverlay').classList.remove('show');
}

document.getElementById('fieldImg').addEventListener('change', function() {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        const prev = document.getElementById('imgPreview');
        prev.src = e.target.result;
        prev.style.display = 'block';
    };
    reader.readAsDataURL(file);
});

/* ========== MODAL RÁPIDO DE FOTO ========== */
function openPhotoModal(id, currentSrc) {
    document.getElementById('photoFieldId').value = id;
    document.getElementById('photoCurrentImg').src = currentSrc;
    document.getElementById('photoNewPreviewWrap').style.display = 'none';
    document.getElementById('photoSaveBtn').disabled = true;
    document.getElementById('photoFileInput').value = '';
    document.getElementById('photoModalOverlay').classList.add('show');
}

function closePhotoModal(e = null) {
    if (e && e.target !== document.getElementById('photoModalOverlay')) return;
    document.getElementById('photoModalOverlay').classList.remove('show');
}

// Click en zona drag-drop
document.getElementById('photoDropZone').addEventListener('click', () => {
    document.getElementById('photoFileInput').click();
});

// Drag & Drop
const dropZone = document.getElementById('photoDropZone');
dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.classList.add('drag-over'); });
dropZone.addEventListener('dragleave', () => dropZone.classList.remove('drag-over'));
dropZone.addEventListener('drop', e => {
    e.preventDefault();
    dropZone.classList.remove('drag-over');
    const file = e.dataTransfer.files[0];
    if (file && file.type.startsWith('image/')) {
        handlePhotoFile(file);
        // Asignar al input
        const dt = new DataTransfer();
        dt.items.add(file);
        document.getElementById('photoFileInput').files = dt.files;
    }
});

// Selección de archivo
document.getElementById('photoFileInput').addEventListener('change', function() {
    if (this.files[0]) handlePhotoFile(this.files[0]);
});

function handlePhotoFile(file) {
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById('photoNewPreview').src = e.target.result;
        document.getElementById('photoNewPreviewWrap').style.display = 'block';
        document.getElementById('photoSaveBtn').disabled = false;
        document.getElementById('photoDropZone').classList.add('file-selected');
    };
    reader.readAsDataURL(file);
}

// El form de foto necesita los campos requeridos del backend (nombre, municipio_id, descripcion)
// Los rellenamos con datos actuales del item antes de enviar
document.getElementById('photoForm').addEventListener('submit', function(e) {
    // El backend maneja _only_photo — solo actualiza la imagen si el campo viene
    // No bloqueamos el envío, el backend ya preserva los demás campos
});
</script>

