<?php
$pageTitle = 'Restaurantes – Turismo Ébejico & Cañasgordas';
$municipios = $municipios ?? [];
require_once BASE_PATH . '/views/layout/header.php';
?>

<style>
/* Restaurant Modal */
#restModal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0; top: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.65);
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}
#restModal.open {
    display: flex;
    opacity: 1;
}
.rest-modal-content {
    background: #fff;
    border-radius: 28px;
    max-width: 780px;
    width: 92%;
    max-height: 90vh;
    overflow-y: auto;
    position: relative;
    box-shadow: 0 30px 60px rgba(0,0,0,0.25);
    transform: scale(0.93);
    transition: transform 0.3s ease;
}
#restModal.open .rest-modal-content {
    transform: scale(1);
}
.rest-modal-img {
    width: 100%;
    height: 280px;
    object-fit: cover;
    border-radius: 28px 28px 0 0;
}
.rest-modal-body {
    padding: 2.5rem;
}
.rest-modal-close {
    position: absolute;
    top: 1rem; right: 1.2rem;
    font-size: 2rem;
    font-weight: bold;
    color: #fff;
    cursor: pointer;
    z-index: 10;
    text-shadow: 0 2px 6px rgba(0,0,0,0.5);
    transition: transform 0.2s;
    background: none;
    border: none;
    line-height: 1;
}
.rest-modal-close:hover { transform: scale(1.2); }
.rest-modal-badge {
    display: inline-block;
    background: var(--gold);
    color: #000;
    font-size: 0.72rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1px;
    padding: 0.3rem 0.8rem;
    border-radius: 10px;
    margin-bottom: 0.8rem;
    margin-right: 0.5rem;
}
.rest-modal-cuisine {
    display: inline-block;
    background: rgba(38,166,154,0.1);
    color: var(--green-mid);
    font-size: 0.72rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1px;
    padding: 0.3rem 0.8rem;
    border-radius: 10px;
    margin-bottom: 0.8rem;
}
.rest-modal-title {
    font-size: 2rem;
    font-weight: 800;
    color: var(--green-dark);
    margin-bottom: 0.5rem;
}
.rest-modal-rating {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    background: var(--green-dark);
    color: #fff;
    padding: 0.35rem 0.9rem;
    border-radius: 12px;
    font-weight: 800;
    font-size: 0.9rem;
    margin-bottom: 1.5rem;
}
.rest-modal-desc {
    color: var(--text-muted);
    font-size: 1rem;
    line-height: 1.75;
    margin-bottom: 2rem;
    border-left: 3px solid var(--gold);
    padding-left: 1rem;
}
.rest-modal-info {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-bottom: 2rem;
    background: var(--bg-soft);
    padding: 1.5rem;
    border-radius: 16px;
}
.rest-modal-info-item {
    display: flex;
    align-items: flex-start;
    gap: 0.7rem;
    font-size: 0.95rem;
    color: var(--text);
}
.rest-modal-info-item i {
    color: var(--gold-dark);
    font-size: 1.1rem;
    margin-top: 2px;
    flex-shrink: 0;
}
.rest-modal-info-item strong {
    display: block;
    color: var(--green-dark);
    font-size: 0.78rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.2rem;
}
.rest-modal-actions {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}
.btn-rest-wa {
    flex: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.6rem;
    background: linear-gradient(135deg, #22c55e, #16a34a);
    color: #fff;
    border: none;
    border-radius: 16px;
    padding: 1rem 1.5rem;
    font-size: 1rem;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 8px 20px rgba(34,197,94,0.3);
}
.btn-rest-wa:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 25px rgba(34,197,94,0.4);
    color: #fff;
}
.btn-rest-llamar {
    flex: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.6rem;
    background: #fff;
    color: var(--green-dark);
    border: 2px solid var(--green-dark);
    border-radius: 16px;
    padding: 1rem 1.5rem;
    font-size: 1rem;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.3s ease;
}
.btn-rest-llamar:hover {
    background: var(--green-dark);
    color: #fff;
}
.btn-ver-rest {
    width: 100%;
    margin-top: 1rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.6rem;
    background: linear-gradient(135deg, var(--gold), var(--gold-dark));
    color: #000;
    border: none;
    border-radius: 16px;
    padding: 0.85rem 1.5rem;
    font-size: 0.95rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 6px 16px rgba(255,193,7,0.25);
}
.btn-ver-rest:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 22px rgba(255,193,7,0.35);
}
.card-img { cursor: pointer; }

@media (max-width: 600px) {
    .rest-modal-info { grid-template-columns: 1fr; }
    .rest-modal-title { font-size: 1.5rem; }
    .rest-modal-actions { flex-direction: column; }
}
</style>

<section class="page-hero page-hero-restaurantes">
    <div class="page-hero-overlay"></div>
    <div class="page-hero-content">
        <span class="section-tag">Gastronomía</span>
        <h1><i class="fas fa-utensils"></i> Restaurantes y Gastronomía</h1>
        <p>La cocina antioqueña más auténtica, sabores que enamoran</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="filter-bar">
            <?php $mf = $_SESSION['municipio_filter'] ?? 0; ?>
            <a href="?page=restaurantes&municipio=0" class="filter-btn <?= $mf==0?'active':'' ?>"><i class="fas fa-globe"></i> Todos</a>
            <?php foreach ($municipios as $m): ?>
            <a href="?page=restaurantes&municipio=<?= $m['id'] ?>" class="filter-btn <?= $mf==$m['id']?'active':'' ?>">
                <i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($m['nombre']) ?>
            </a>
            <?php endforeach; ?>
        </div>

        <?php if (empty($items)): ?>
        <div class="empty-state"><i class="fas fa-utensils"></i><h3>No hay restaurantes registrados</h3></div>
        <?php else: ?>
        <div class="cards-grid">
            <?php foreach ($items as $r): ?>
            <div class="card rest-card animate-in">
                <div class="card-img" onclick="openRestModal(this)"
                     data-nombre="<?= htmlspecialchars($r['nombre']) ?>"
                     data-municipio="<?= htmlspecialchars($r['municipio']) ?>"
                     data-desc="<?= htmlspecialchars($r['descripcion']) ?>"
                     data-cocina="<?= htmlspecialchars($r['tipo_cocina'] ?? '') ?>"
                     data-direccion="<?= htmlspecialchars($r['direccion'] ?? '') ?>"
                     data-telefono="<?= htmlspecialchars($r['telefono'] ?? '') ?>"
                     data-calificacion="<?= number_format($r['calificacion'], 1) ?>"
                     data-img="<?= get_image_url($r['imagen'] ?? '') ?>">
                    <img src="<?= get_image_url($r['imagen'] ?? '') ?>" alt="<?= htmlspecialchars($r['nombre']) ?>" loading="lazy">
                    <span class="card-badge"><?= htmlspecialchars($r['municipio']) ?></span>
                    <div class="card-rating"><i class="fas fa-star"></i> <?= number_format($r['calificacion'],1) ?></div>
                </div>
                <div class="card-body">
                    <h3><?= htmlspecialchars($r['nombre']) ?></h3>
                    <?php if ($r['tipo_cocina']): ?>
                    <span class="cuisine-tag"><i class="fas fa-fire"></i> <?= htmlspecialchars($r['tipo_cocina']) ?></span>
                    <?php endif; ?>
                    <p><?= htmlspecialchars(substr($r['descripcion'], 0, 100)) ?>...</p>
                    <div class="card-meta">
                        <?php if ($r['direccion']): ?>
                        <span><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($r['direccion']) ?></span>
                        <?php endif; ?>
                        <?php if ($r['telefono']): ?>
                        <span><i class="fas fa-phone"></i> <?= htmlspecialchars($r['telefono']) ?></span>
                        <?php endif; ?>
                    </div>
                    <button class="btn-ver-rest" onclick="openRestModal(this.closest('.rest-card').querySelector('.card-img'))">
                        <i class="fas fa-info-circle"></i> Más información
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ===== MODAL RESTAURANTE ===== -->
<div id="restModal" onclick="if(event.target===this) closeRestModal()">
    <div class="rest-modal-content">
        <button class="rest-modal-close" onclick="closeRestModal()">&times;</button>
        <img id="modalRestImg" class="rest-modal-img" src="" alt="">
        <div class="rest-modal-body">
            <div>
                <span class="rest-modal-badge" id="modalRestMunicipio">Municipio</span>
                <span class="rest-modal-cuisine" id="modalRestCocina"><i class="fas fa-fire"></i> Tipo de cocina</span>
            </div>
            <h2 class="rest-modal-title" id="modalRestNombre">Nombre</h2>
            <div class="rest-modal-rating">
                <i class="fas fa-star" style="color: var(--gold);"></i>
                <span id="modalRestCalif">0.0</span>
            </div>

            <p class="rest-modal-desc" id="modalRestDesc">Descripción</p>

            <div class="rest-modal-info">
                <div class="rest-modal-info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <strong>Dirección</strong>
                        <span id="modalRestDir">—</span>
                    </div>
                </div>
                <div class="rest-modal-info-item">
                    <i class="fas fa-phone"></i>
                    <div>
                        <strong>Teléfono</strong>
                        <span id="modalRestTel">—</span>
                    </div>
                </div>
                <div class="rest-modal-info-item">
                    <i class="fas fa-utensils"></i>
                    <div>
                        <strong>Tipo de cocina</strong>
                        <span id="modalRestCocinaInfo">—</span>
                    </div>
                </div>
                <div class="rest-modal-info-item">
                    <i class="fas fa-clock"></i>
                    <div>
                        <strong>Estado</strong>
                        <span style="color: #22c55e; font-weight: 700;">✔ Abierto</span>
                    </div>
                </div>
            </div>

            <div class="rest-modal-actions">
                <a id="modalRestBtnWa" href="#" class="btn-rest-wa" target="_blank">
                    <i class="fab fa-whatsapp"></i> Consultar por WhatsApp
                </a>
                <a id="modalRestBtnLlamar" href="#" class="btn-rest-llamar">
                    <i class="fas fa-phone"></i> Llamar ahora
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function openRestModal(el) {
    const modal = document.getElementById('restModal');
    document.getElementById('modalRestImg').src         = el.getAttribute('data-img');
    document.getElementById('modalRestNombre').innerText     = el.getAttribute('data-nombre');
    document.getElementById('modalRestMunicipio').innerText  = el.getAttribute('data-municipio');
    document.getElementById('modalRestDesc').innerText       = el.getAttribute('data-desc');
    document.getElementById('modalRestCalif').innerText      = el.getAttribute('data-calificacion');

    const cocina = el.getAttribute('data-cocina') || '—';
    document.getElementById('modalRestCocina').innerHTML     = '<i class="fas fa-fire"></i> ' + cocina;
    document.getElementById('modalRestCocinaInfo').innerText = cocina;
    document.getElementById('modalRestDir').innerText        = el.getAttribute('data-direccion') || '—';

    const tel = el.getAttribute('data-telefono') || '';
    document.getElementById('modalRestTel').innerText = tel || '—';

    const cleanTel = tel.replace(/\D/g, '');
    const nombre   = encodeURIComponent(el.getAttribute('data-nombre'));
    document.getElementById('modalRestBtnWa').href     = cleanTel ? `https://wa.me/57${cleanTel}?text=Hola%2C%20me%20interesa%20conocer%20m%C3%A1s%20sobre%20${nombre}` : '#';
    document.getElementById('modalRestBtnLlamar').href = cleanTel ? `tel:${cleanTel}` : '#';

    modal.style.display = 'flex';
    requestAnimationFrame(() => modal.classList.add('open'));
}

function closeRestModal() {
    const modal = document.getElementById('restModal');
    modal.classList.remove('open');
    setTimeout(() => { modal.style.display = 'none'; }, 300);
}
</script>


