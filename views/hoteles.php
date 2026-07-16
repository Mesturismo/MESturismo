<?php
$pageTitle = 'Hoteles – Turismo Ébejico & Cañasgordas';
$municipios = $municipios ?? [];
require_once BASE_PATH . '/views/layout/header.php';
?>

<style>
/* Hotel Modal */
#hotelModal {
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
#hotelModal.open {
    display: flex;
    opacity: 1;
}
.hotel-modal-content {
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
#hotelModal.open .hotel-modal-content {
    transform: scale(1);
}
.hotel-modal-img {
    width: 100%;
    height: 280px;
    object-fit: cover;
    border-radius: 28px 28px 0 0;
}
.hotel-modal-body {
    padding: 2.5rem;
}
.hotel-modal-close {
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
.hotel-modal-close:hover { transform: scale(1.2); }

.hotel-modal-badge {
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
}
.hotel-modal-title {
    font-size: 2rem;
    font-weight: 800;
    color: var(--green-dark);
    margin-bottom: 0.5rem;
}
.hotel-modal-rating {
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
.hotel-modal-desc {
    color: var(--text-muted);
    font-size: 1rem;
    line-height: 1.75;
    margin-bottom: 2rem;
    border-left: 3px solid var(--green-light);
    padding-left: 1rem;
}
.hotel-modal-info {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-bottom: 2rem;
    background: var(--bg-soft);
    padding: 1.5rem;
    border-radius: 16px;
}
.hotel-modal-info-item {
    display: flex;
    align-items: flex-start;
    gap: 0.7rem;
    font-size: 0.95rem;
    color: var(--text);
}
.hotel-modal-info-item i {
    color: var(--green-light);
    font-size: 1.1rem;
    margin-top: 2px;
    flex-shrink: 0;
}
.hotel-modal-info-item strong {
    display: block;
    color: var(--green-dark);
    font-size: 0.78rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.2rem;
}
.hotel-modal-price {
    font-size: 2.2rem;
    font-weight: 800;
    color: var(--green-mid);
}
.hotel-modal-price span {
    font-size: 1rem;
    font-weight: 500;
    color: var(--text-muted);
}
.hotel-modal-actions {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}
.btn-reservar {
    flex: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.6rem;
    background: linear-gradient(135deg, var(--green-mid), var(--green-dark));
    color: #fff;
    border: none;
    border-radius: 16px;
    padding: 1rem 1.5rem;
    font-size: 1rem;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 8px 20px rgba(0,77,64,0.25);
}
.btn-reservar:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 25px rgba(0,77,64,0.35);
    color: #fff;
}
.btn-llamar {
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
.btn-llamar:hover {
    background: var(--green-dark);
    color: #fff;
}
.card-img { cursor: pointer; }
.card-img::after {
    content: '\f00e';
    font-family: 'Font Awesome 5 Free';
    font-weight: 900;
    position: absolute;
    bottom: 1rem;
    right: 1rem;
    background: rgba(255,255,255,0.9);
    color: var(--green-dark);
    width: 38px;
    height: 38px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.9rem;
    opacity: 0;
    transition: opacity 0.3s ease;
}
.card-img:hover::after { opacity: 1; }

@media (max-width: 600px) {
    .hotel-modal-info { grid-template-columns: 1fr; }
    .hotel-modal-title { font-size: 1.5rem; }
    .hotel-modal-actions { flex-direction: column; }
}
</style>

<section class="page-hero page-hero-hoteles">
    <div class="page-hero-overlay"></div>
    <div class="page-hero-content">
        <span class="section-tag">Alojamiento</span>
        <h1><i class="fas fa-hotel"></i> Hoteles y Alojamientos</h1>
        <p>Hospedajes únicos en el corazón de la naturaleza antioqueña</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="filter-bar">
            <?php $mf = $_SESSION['municipio_filter'] ?? 0; ?>
            <a href="?page=hoteles&municipio=0" class="filter-btn <?= $mf==0?'active':'' ?>"><i class="fas fa-globe"></i> Todos</a>
            <?php foreach ($municipios as $m): ?>
            <a href="?page=hoteles&municipio=<?= $m['id'] ?>" class="filter-btn <?= $mf==$m['id']?'active':'' ?>">
                <i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($m['nombre']) ?>
            </a>
            <?php endforeach; ?>
        </div>

        <?php if (empty($items)): ?>
        <div class="empty-state"><i class="fas fa-hotel"></i><h3>No hay hoteles registrados</h3></div>
        <?php else: ?>
        <div class="cards-grid">
            <?php foreach ($items as $h): ?>
            <?php 
                $imgSrc = get_image_url($h['imagen'] ?? '');
                if (stripos($h['nombre'], 'Entre Verdes') !== false) {
                    $imgSrc = APP_URL . '/assets/images/hotel%20entre%20verdes.jpg';
                } elseif (stripos($h['nombre'], 'fortuna') !== false) {
                    $imgSrc = APP_URL . '/assets/images/hotel%20ebejico1.avif';
                }
            ?>
            <div class="card hotel-card animate-in">
                <div class="card-img" onclick="openHotelModal(this)"
                     data-nombre="<?= htmlspecialchars($h['nombre']) ?>"
                     data-municipio="<?= htmlspecialchars($h['municipio']) ?>"
                     data-desc="<?= htmlspecialchars($h['descripcion']) ?>"
                     data-direccion="<?= htmlspecialchars($h['direccion'] ?? '') ?>"
                     data-telefono="<?= htmlspecialchars($h['telefono'] ?? '') ?>"
                     data-precio="<?= number_format($h['precio_desde'], 0, ',', '.') ?>"
                     data-calificacion="<?= number_format($h['calificacion'], 1) ?>"
                     data-img="<?= $imgSrc ?>">
                    <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($h['nombre']) ?>" loading="lazy">
                    <span class="card-badge"><?= htmlspecialchars($h['municipio']) ?></span>
                    <div class="card-rating"><i class="fas fa-star"></i> <?= number_format($h['calificacion'],1) ?></div>
                </div>
                <div class="card-body">
                    <h3><?= htmlspecialchars($h['nombre']) ?></h3>
                    <p><?= htmlspecialchars(substr($h['descripcion'], 0, 100)) ?>...</p>
                    <div class="card-meta">
                        <?php if ($h['direccion']): ?>
                        <span><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($h['direccion']) ?></span>
                        <?php endif; ?>
                        <?php if ($h['telefono']): ?>
                        <span><i class="fas fa-phone"></i> <?= htmlspecialchars($h['telefono']) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="card-footer-price">
                        <span class="precio-label">Desde</span>
                        <span class="precio">$<?= number_format($h['precio_desde'],0,',','.') ?></span>
                        <span class="precio-label">/ noche</span>
                    </div>
                    <button class="btn-reservar" style="width:100%; margin-top:1rem;"
                            onclick="openHotelModal(this.closest('.hotel-card').querySelector('.card-img'))">
                        <i class="fas fa-calendar-check"></i> Ver detalles y reservar
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ===== MODAL HOTEL ===== -->
<div id="hotelModal" onclick="if(event.target===this) closeHotelModal()">
    <div class="hotel-modal-content">
        <button class="hotel-modal-close" onclick="closeHotelModal()">&times;</button>
        <img id="modalHotelImg" class="hotel-modal-img" src="" alt="">
        <div class="hotel-modal-body">
            <span class="hotel-modal-badge" id="modalHotelMunicipio">Municipio</span>
            <h2 class="hotel-modal-title" id="modalHotelNombre">Nombre del hotel</h2>
            <div class="hotel-modal-rating">
                <i class="fas fa-star" style="color: var(--gold);"></i>
                <span id="modalHotelCalif">0.0</span>
            </div>

            <p class="hotel-modal-desc" id="modalHotelDesc">Descripción</p>

            <div class="hotel-modal-info">
                <div class="hotel-modal-info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <strong>Dirección</strong>
                        <span id="modalHotelDir">—</span>
                    </div>
                </div>
                <div class="hotel-modal-info-item">
                    <i class="fas fa-phone"></i>
                    <div>
                        <strong>Teléfono</strong>
                        <span id="modalHotelTel">—</span>
                    </div>
                </div>
                <div class="hotel-modal-info-item">
                    <i class="fas fa-moon"></i>
                    <div>
                        <strong>Precio por noche</strong>
                        <div class="hotel-modal-price" id="modalHotelPrecio" style="font-size:1.4rem;">$0</div>
                    </div>
                </div>
                <div class="hotel-modal-info-item">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Disponibilidad</strong>
                        <span style="color: #22c55e; font-weight: 700;">✔ Disponible</span>
                    </div>
                </div>
            </div>

            <div class="hotel-modal-actions">
                <a id="modalBtnWa" href="#" class="btn-reservar" target="_blank">
                    <i class="fab fa-whatsapp"></i> Reservar por WhatsApp
                </a>
                <a id="modalBtnLlamar" href="#" class="btn-llamar">
                    <i class="fas fa-phone"></i> Llamar ahora
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function openHotelModal(el) {
    const modal = document.getElementById('hotelModal');
    document.getElementById('modalHotelImg').src      = el.getAttribute('data-img');
    document.getElementById('modalHotelNombre').innerText    = el.getAttribute('data-nombre');
    document.getElementById('modalHotelMunicipio').innerText = el.getAttribute('data-municipio');
    document.getElementById('modalHotelDesc').innerText      = el.getAttribute('data-desc');
    document.getElementById('modalHotelDir').innerText       = el.getAttribute('data-direccion') || '—';
    document.getElementById('modalHotelCalif').innerText     = el.getAttribute('data-calificacion');
    document.getElementById('modalHotelPrecio').innerText    = '$' + el.getAttribute('data-precio');

    const tel = el.getAttribute('data-telefono') || '';
    document.getElementById('modalHotelTel').innerText = tel || '—';

    const cleanTel = tel.replace(/\D/g, '');
    const nombre   = encodeURIComponent(el.getAttribute('data-nombre'));
    document.getElementById('modalBtnWa').href     = cleanTel ? `https://wa.me/57${cleanTel}?text=Hola%2C%20me%20interesa%20reservar%20en%20${nombre}` : '#';
    document.getElementById('modalBtnLlamar').href = cleanTel ? `tel:${cleanTel}` : '#';

    modal.style.display = 'flex';
    requestAnimationFrame(() => modal.classList.add('open'));
}

function closeHotelModal() {
    const modal = document.getElementById('hotelModal');
    modal.classList.remove('open');
    setTimeout(() => { modal.style.display = 'none'; }, 300);
}
</script>

