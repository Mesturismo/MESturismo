<?php
$pageTitle = 'Aves – Turismo Ébejico & Cañasgordas';
$municipios = $municipios ?? [];
require_once BASE_PATH . '/views/layout/header.php';
?>

<style>
/* Custom style enhancements for Aves page and Modal */
.card-img {
    cursor: pointer;
    position: relative;
}
.card-img::after {
    content: '\f00e';
    font-family: 'Font Awesome 5 Free';
    font-weight: 900;
    position: absolute;
    bottom: 1rem;
    right: 1rem;
    background: rgba(255,255,255,0.95);
    color: var(--green-dark);
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.95rem;
    opacity: 0;
    transform: scale(0.8);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    z-index: 10;
}
.card-img:hover::after {
    opacity: 1;
    transform: scale(1);
}

/* Bird Modal styling */
#birdModal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0; top: 0;
    width: 100%; height: 100%;
    background-color: rgba(10, 24, 18, 0.75);
    backdrop-filter: blur(8px);
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}
#birdModal.open {
    display: flex;
    opacity: 1;
}
.bird-modal-content {
    background-color: #fff;
    border-radius: 30px;
    padding: 3rem;
    max-width: 720px;
    width: 92%;
    position: relative;
    box-shadow: 0 35px 70px rgba(0, 0, 0, 0.3);
    transform: scale(0.92);
    transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    max-height: 90vh;
    overflow-y: auto;
    border: 1px solid rgba(255, 255, 255, 0.1);
}
#birdModal.open .bird-modal-content {
    transform: scale(1);
}
.bird-modal-close {
    position: absolute;
    top: 1.2rem;
    right: 1.5rem;
    font-size: 2.2rem;
    font-weight: bold;
    color: #bbb;
    cursor: pointer;
    background: none;
    border: none;
    line-height: 1;
    transition: all 0.2s ease;
}
.bird-modal-close:hover {
    color: var(--green-dark);
    transform: scale(1.15);
}
.btn-more-info {
    background: linear-gradient(135deg, var(--green-mid), var(--green-dark));
    color: #fff;
    border: none;
    padding: 0.6rem 1.4rem;
    border-radius: 14px;
    cursor: pointer;
    font-size: 0.85rem;
    font-weight: 700;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 8px 16px rgba(0, 77, 64, 0.15);
}
.btn-more-info:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 20px rgba(0, 77, 64, 0.25);
    filter: brightness(1.1);
}
</style>

<section class="page-hero page-hero-aves">
    <div class="page-hero-overlay"></div>
    <div class="page-hero-content">
        <span class="section-tag">Avifauna</span>
        <h1><i class="fas fa-dove"></i> Aves del Occidente Antioqueño</h1>
        <p>Más de 300 especies registradas entre Ébejico y Cañasgordas</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <!-- Filtros -->
        <div class="filter-bar">
            <?php $mf = $_SESSION['municipio_filter'] ?? 0; ?>
            <a href="?page=aves&municipio=0" class="filter-btn <?= $mf==0?'active':'' ?>">
                <i class="fas fa-globe"></i> Todos
            </a>
            <?php foreach ($municipios as $m): ?>
            <a href="?page=aves&municipio=<?= $m['id'] ?>" class="filter-btn <?= $mf==$m['id']?'active':'' ?>">
                <i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($m['nombre']) ?>
            </a>
            <?php endforeach; ?>
        </div>

        <?php if (empty($items)): ?>
        <div class="empty-state">
            <i class="fas fa-dove"></i>
            <h3>No hay aves registradas</h3>
            <p>Pronto agregaremos más especies. <a href="?page=sugerencias">¿Conoces alguna? Sugiérela.</a></p>
        </div>
        <?php else: ?>
        <div class="cards-grid cards-grid-lg">
            <?php foreach ($items as $a): ?>
            <div class="card bird-card animate-in">
                <div class="card-img" onclick="openBirdModal(this)"
                     data-nombre="<?= htmlspecialchars($a['nombre']) ?>"
                     data-cientifico="<?= htmlspecialchars($a['nombre_cientifico'] ?? '') ?>"
                     data-desc="<?= htmlspecialchars($a['descripcion']) ?>"
                     data-habitat="<?= htmlspecialchars($a['habitat'] ?? '') ?>"
                     data-img="<?= get_image_url($a['imagen'] ?? '') ?>">
                    <img src="<?= get_image_url($a['imagen'] ?? '') ?>" alt="<?= htmlspecialchars($a['nombre']) ?>" loading="lazy">
                    <span class="card-badge"><?= htmlspecialchars($a['municipio']) ?></span>
                </div>
                <div class="card-body">
                    <h3><?= htmlspecialchars($a['nombre']) ?></h3>
                    <p class="scientific"><i class="fas fa-microscope"></i> <em><?= htmlspecialchars($a['nombre_cientifico'] ?? '') ?></em></p>
                    <p><?= htmlspecialchars(substr($a['descripcion'], 0, 90)) ?>...</p>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1.5rem; gap: 0.5rem; flex-wrap: wrap;">
                        <?php if ($a['habitat']): ?>
                        <div class="card-tag"><i class="fas fa-leaf"></i> <?= htmlspecialchars($a['habitat']) ?></div>
                        <?php else: ?>
                        <div></div>
                        <?php endif; ?>
                        
                        <button class="btn-more-info"
                                onclick="openBirdModal(this.closest('.bird-card').querySelector('.card-img'))">
                            Ver más
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ===== MODAL AVE ===== -->
<div id="birdModal" onclick="if(event.target===this) closeBirdModal()">
    <div class="bird-modal-content">
        <button class="bird-modal-close" onclick="closeBirdModal()">&times;</button>
        <div style="display: flex; gap: 2rem; flex-wrap: wrap; margin-top: 1rem;">
            <div style="flex: 1; min-width: 240px;">
                <img id="modalBirdImg" src="" alt="" style="width: 100%; border-radius: 16px; object-fit: cover; aspect-ratio: 1/1; box-shadow: var(--shadow-sm);">
            </div>
            <div style="flex: 1.5; min-width: 240px; display: flex; flex-direction: column; justify-content: center;">
                <h2 id="modalBirdName" style="color: var(--green-dark); font-size: 2.2rem; margin-bottom: 0.5rem; font-weight: 800;">Nombre del ave</h2>
                <p id="modalBirdScientific" style="color: var(--green-light); font-weight: 600; font-style: italic; font-size: 1.1rem; margin-bottom: 1.2rem;">Nombre científico</p>
                <div style="display: inline-block; background: rgba(38,166,154,0.08); color: var(--green-mid); padding: 0.5rem 1.2rem; border-radius: 12px; font-weight: 600; font-size: 0.9rem; margin-bottom: 1.5rem; width: fit-content;">
                    <i class="fas fa-leaf"></i> <span id="modalBirdHabitat">Hábitat</span>
                </div>
                <p id="modalBirdDesc" style="color: var(--text-muted); line-height: 1.7; font-size: 1.05rem;">Descripción completa...</p>
            </div>
        </div>
    </div>
</div>

<script>
function openBirdModal(el) {
    const modal = document.getElementById('birdModal');
    const content = modal.querySelector('.bird-modal-content');
    
    // Populate data
    document.getElementById('modalBirdName').innerText = el.getAttribute('data-nombre');
    document.getElementById('modalBirdScientific').innerText = el.getAttribute('data-cientifico') ? el.getAttribute('data-cientifico') : '';
    document.getElementById('modalBirdDesc').innerText = el.getAttribute('data-desc');
    document.getElementById('modalBirdHabitat').innerText = el.getAttribute('data-habitat') ? el.getAttribute('data-habitat') : '—';
    document.getElementById('modalBirdImg').src = el.getAttribute('data-img');
    
    // Show modal with animation
    modal.style.display = 'flex';
    requestAnimationFrame(() => modal.classList.add('open'));
}

function closeBirdModal() {
    const modal = document.getElementById('birdModal');
    modal.classList.remove('open');
    setTimeout(() => {
        modal.style.display = 'none';
    }, 300);
}

// Close when clicking outside
window.addEventListener('click', function(event) {
    const modal = document.getElementById('birdModal');
    if (event.target == modal) {
        closeBirdModal();
    }
});
</script>

