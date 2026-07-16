<?php
$pageTitle = 'Experiencias – Turismo Ébejico & Cañasgordas';
$municipios = $municipios ?? [];
require_once BASE_PATH . '/views/layout/header.php';
?>

<style>
/* Experiencias Modal */
#expModal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0; top: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.7);
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}
#expModal.open {
    display: flex;
    opacity: 1;
}
.exp-modal-content {
    background: linear-gradient(160deg, #002521 0%, #003d33 100%);
    border-radius: 28px;
    max-width: 800px;
    width: 92%;
    max-height: 90vh;
    overflow-y: auto;
    position: relative;
    box-shadow: 0 30px 60px rgba(0,0,0,0.4);
    transform: scale(0.93);
    transition: transform 0.3s ease;
    color: #fff;
}
#expModal.open .exp-modal-content {
    transform: scale(1);
}
.exp-modal-img {
    width: 100%;
    height: 280px;
    object-fit: cover;
    border-radius: 28px 28px 0 0;
}
.exp-modal-body {
    padding: 2.5rem;
}
.exp-modal-close {
    position: absolute;
    top: 1rem; right: 1.2rem;
    font-size: 2.2rem;
    font-weight: bold;
    color: rgba(255,255,255,0.8);
    cursor: pointer;
    z-index: 10;
    transition: transform 0.2s, color 0.2s;
    background: none;
    border: none;
    line-height: 1;
}
.exp-modal-close:hover { transform: scale(1.2); color: #fff; }

.exp-modal-badges { margin-bottom: 1rem; display: flex; gap: 0.5rem; flex-wrap: wrap; }
.exp-modal-badge-munic {
    display: inline-block;
    background: var(--gold);
    color: #000;
    font-size: 0.72rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1px;
    padding: 0.3rem 0.8rem;
    border-radius: 10px;
}
.exp-modal-badge-tipo {
    display: inline-block;
    background: rgba(38,166,154,0.25);
    color: var(--green-light);
    font-size: 0.72rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1px;
    padding: 0.3rem 0.8rem;
    border-radius: 10px;
    border: 1px solid rgba(38,166,154,0.3);
}
.exp-modal-title {
    font-size: 2rem;
    font-weight: 800;
    color: #fff;
    margin-bottom: 1.2rem;
}
.exp-modal-desc {
    color: rgba(255,255,255,0.78);
    font-size: 1rem;
    line-height: 1.8;
    margin-bottom: 2rem;
    border-left: 3px solid var(--gold);
    padding-left: 1rem;
}
.exp-modal-info {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
    margin-bottom: 2rem;
}
.exp-modal-info-card {
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 16px;
    padding: 1.2rem;
    text-align: center;
}
.exp-modal-info-card i {
    font-size: 1.5rem;
    color: var(--gold);
    margin-bottom: 0.5rem;
    display: block;
}
.exp-modal-info-card strong {
    display: block;
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: rgba(255,255,255,0.5);
    margin-bottom: 0.3rem;
}
.exp-modal-info-card span {
    font-size: 1.05rem;
    font-weight: 700;
    color: #fff;
}
.exp-modal-price-big {
    color: var(--gold);
    font-size: 1.4rem;
    font-weight: 800;
}
.exp-modal-actions {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}
.btn-exp-reservar {
    flex: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.6rem;
    background: linear-gradient(135deg, var(--gold), var(--gold-dark));
    color: #000;
    border: none;
    border-radius: 16px;
    padding: 1rem 1.5rem;
    font-size: 1rem;
    font-weight: 800;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 8px 20px rgba(255,193,7,0.3);
}
.btn-exp-reservar:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 28px rgba(255,193,7,0.45);
    color: #000;
}
.btn-exp-wa {
    flex: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.6rem;
    background: rgba(255,255,255,0.08);
    color: #fff;
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 16px;
    padding: 1rem 1.5rem;
    font-size: 1rem;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.3s ease;
}
.btn-exp-wa:hover {
    background: #22c55e;
    border-color: #22c55e;
    color: #fff;
}
.btn-mas-info {
    width: 100%;
    margin-top: 1rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.6rem;
    background: rgba(38,166,154,0.15);
    color: var(--green-light);
    border: 1px solid rgba(38,166,154,0.3);
    border-radius: 16px;
    padding: 0.85rem 1.5rem;
    font-size: 0.95rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
}
.btn-mas-info:hover {
    background: var(--green-light);
    color: #fff;
    border-color: var(--green-light);
}
.exp-img { cursor: pointer; }

@media (max-width: 600px) {
    .exp-modal-info { grid-template-columns: 1fr 1fr; }
    .exp-modal-title { font-size: 1.5rem; }
    .exp-modal-actions { flex-direction: column; }
}
</style>

<section class="page-hero page-hero-experiencias">
    <div class="page-hero-overlay"></div>
    <div class="page-hero-content">
        <span class="section-tag">Vivencias</span>
        <h1><i class="fas fa-star"></i> Experiencias Únicas</h1>
        <p>Momentos auténticos que conectan con la naturaleza y la cultura local</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="filter-bar">
            <?php $mf = $_SESSION['municipio_filter'] ?? 0; ?>
            <a href="?page=experiencias&municipio=0" class="filter-btn <?= $mf==0?'active':'' ?>"><i class="fas fa-globe"></i> Todos</a>
            <?php foreach ($municipios as $m): ?>
            <a href="?page=experiencias&municipio=<?= $m['id'] ?>" class="filter-btn <?= $mf==$m['id']?'active':'' ?>">
                <i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($m['nombre']) ?>
            </a>
            <?php endforeach; ?>
        </div>

        <?php if (empty($items)): ?>
        <div class="empty-state"><i class="fas fa-star"></i><h3>No hay experiencias registradas</h3></div>
        <?php else: ?>
        <div class="exp-grid exp-grid-full">
            <?php foreach ($items as $e): ?>
            <div class="exp-card animate-in">
                <div class="exp-img" onclick="openExpModal(this)"
                     data-nombre="<?= htmlspecialchars($e['nombre']) ?>"
                     data-municipio="<?= htmlspecialchars($e['municipio']) ?>"
                     data-tipo="<?= htmlspecialchars($e['tipo'] ?? '') ?>"
                     data-desc="<?= htmlspecialchars($e['descripcion']) ?>"
                     data-duracion="<?= htmlspecialchars($e['duracion'] ?? '') ?>"
                     data-precio="<?= number_format($e['precio'] ?? 0, 0, ',', '.') ?>"
                     data-img="<?= get_image_url($e['imagen'] ?? '') ?>">
                    <img src="<?= get_image_url($e['imagen']??'') ?>" alt="<?= htmlspecialchars($e['nombre']) ?>" loading="lazy">
                    <span class="card-badge"><?= htmlspecialchars($e['municipio']) ?></span>
                </div>
                <div class="exp-body">
                    <?php if ($e['tipo']): ?>
                    <span class="exp-type"><?= htmlspecialchars($e['tipo']) ?></span>
                    <?php endif; ?>
                    <h3><?= htmlspecialchars($e['nombre']) ?></h3>
                    <p><?= htmlspecialchars(substr($e['descripcion'], 0, 100)) ?>...</p>
                    <div class="exp-meta">
                        <?php if ($e['duracion']): ?>
                        <span><i class="fas fa-clock"></i> <?= htmlspecialchars($e['duracion']) ?></span>
                        <?php endif; ?>
                        <?php if ($e['precio'] > 0): ?>
                        <span class="exp-price">$<?= number_format($e['precio'],0,',','.') ?> / persona</span>
                        <?php endif; ?>
                    </div>
                    <button class="btn-mas-info" onclick="openExpModal(this.closest('.exp-card').querySelector('.exp-img'))">
                        <i class="fas fa-info-circle"></i> Más información
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ===== MODAL EXPERIENCIA ===== -->
<div id="expModal" onclick="if(event.target===this) closeExpModal()">
    <div class="exp-modal-content">
        <button class="exp-modal-close" onclick="closeExpModal()">&times;</button>
        <img id="modalExpImg" class="exp-modal-img" src="" alt="">
        <div class="exp-modal-body">
            <div class="exp-modal-badges">
                <span class="exp-modal-badge-munic" id="modalExpMunicipio">Municipio</span>
                <span class="exp-modal-badge-tipo" id="modalExpTipo"><i class="fas fa-leaf"></i> Tipo</span>
            </div>
            <h2 class="exp-modal-title" id="modalExpNombre">Nombre de la experiencia</h2>
            <p class="exp-modal-desc" id="modalExpDesc">Descripción completa...</p>

            <div class="exp-modal-info">
                <div class="exp-modal-info-card">
                    <i class="fas fa-clock"></i>
                    <strong>Duración</strong>
                    <span id="modalExpDuracion">—</span>
                </div>
                <div class="exp-modal-info-card">
                    <i class="fas fa-users"></i>
                    <strong>Modalidad</strong>
                    <span>Grupal / Individual</span>
                </div>
                <div class="exp-modal-info-card">
                    <i class="fas fa-tag"></i>
                    <strong>Precio por persona</strong>
                    <div class="exp-modal-price-big" id="modalExpPrecio">$0</div>
                </div>
            </div>

            <div class="exp-modal-actions">
                <a id="modalExpBtnReservar" href="#" class="btn-exp-reservar" target="_blank">
                    <i class="fab fa-whatsapp"></i> Reservar por WhatsApp
                </a>
                <a id="modalExpBtnInfo" href="<?= APP_URL ?>/index.php?page=experiencias" class="btn-exp-wa">
                    <i class="fas fa-list"></i> Ver todas las experiencias
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function openExpModal(el) {
    const modal = document.getElementById('expModal');
    document.getElementById('modalExpImg').src         = el.getAttribute('data-img');
    document.getElementById('modalExpNombre').innerText     = el.getAttribute('data-nombre');
    document.getElementById('modalExpDesc').innerText       = el.getAttribute('data-desc');
    document.getElementById('modalExpDuracion').innerText   = el.getAttribute('data-duracion') || '—';
    document.getElementById('modalExpPrecio').innerText     = '$' + el.getAttribute('data-precio');

    const municipio = el.getAttribute('data-municipio') || '';
    const tipo      = el.getAttribute('data-tipo') || '';
    document.getElementById('modalExpMunicipio').innerText      = municipio;
    document.getElementById('modalExpTipo').innerHTML           = '<i class="fas fa-leaf"></i> ' + (tipo || 'Experiencia');

    const nombre   = encodeURIComponent(el.getAttribute('data-nombre'));
    const precio   = el.getAttribute('data-precio');
    const duracion = el.getAttribute('data-duracion');
    const msg = `Hola%2C%20me%20interesa%20reservar%20la%20experiencia%20*${nombre}*%20(Precio%3A%20%24${precio}%20%7C%20Duración%3A%20${encodeURIComponent(duracion)})`;
    // número de contacto general del turismo
    document.getElementById('modalExpBtnReservar').href = `https://wa.me/573000000000?text=${msg}`;

    modal.style.display = 'flex';
    requestAnimationFrame(() => modal.classList.add('open'));
}

function closeExpModal() {
    const modal = document.getElementById('expModal');
    modal.classList.remove('open');
    setTimeout(() => { modal.style.display = 'none'; }, 300);
}
</script>

<?php require_once BASE_PATH . '/views/layout/footer.php'; ?>
