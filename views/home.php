<?php
$pageTitle = 'Inicio – Turismo Ébejico & Cañasgordas';
$municipios = $municipios ?? [];
require_once BASE_PATH . '/views/layout/header.php';

function imgUrl(string $name): string {
    return get_image_url($name);
}
?>

<!-- ===== HERO ===== -->
<link rel="stylesheet" href="<?= APP_URL ?>/assets/css/home.css">

<style>
/* Hotel Modal styles */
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

#sec-hoteles .card-img { cursor: pointer; }
#sec-hoteles .card-img::after {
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
#sec-hoteles .card-img:hover::after { opacity: 1; }

@media (max-width: 600px) {
    .hotel-modal-info { grid-template-columns: 1fr; }
    .hotel-modal-title { font-size: 1.5rem; }
    .hotel-modal-actions { flex-direction: column; }
}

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

<section class="hero-new" id="hero">
    
    <!-- Left Side -->
    <div class="left-side">
        <h1 class="hero-title-new">
            Occidente <br>Magico
        </h1>
        <p>Ebéjico y Cañasgordas son dos municipios del occidente antioqueño reconocidos por sus hermosos paisajes, clima agradable, cultura campesina y riqueza histórica, ideales para disfrutar del turismo y la tranquilidad de la región</p>
        <div>
            <a href="<?= APP_URL ?>/index.php?page=login" style="text-decoration: none;">
                <button class="btn-buy-now">
                    <span class="text">Ingresar</span>
                </button>
            </a>
        </div>
    </div>

    <!-- Right Side -->
    <div class="right-side">
        
        <!-- Top Right Testimonial -->
        <div class="testimonial">
            <div style="text-align: right;">
                <h4 style="color: #fff; font-size: 0.85rem; letter-spacing: 1px; margin-bottom: 0.3rem;">Ebejico-Cañasgordas</h4>
                <div style="color: var(--gold, #d4af37); font-size: 0.75rem;">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
            </div>
            <img src="https://ui-avatars.com/api/?name=Terry+Pratchett&background=random" alt="User" style="width: 55px; height: 55px; border-radius: 50%; border: 2px solid #fff;">
            <div style="color: rgba(255,255,255,0.85); font-size: 0.85rem; max-width: 250px; line-height: 1.6;">
                <p>Ebéjico y Cañasgordas destacan por su naturaleza, cultura y tradición en el occidente antioqueño.

.</p>
               
            </div>
        </div>

        <!-- Carousel Indicators / Arrows -->
        <div class="carousel-arrows">
            <i class="fas fa-long-arrow-alt-left" onclick="moveCarousel(-1)"></i>
            <i class="fas fa-long-arrow-alt-right" style="opacity: 1;" onclick="moveCarousel(1)"></i>
        </div>

        <!-- Right Bottom info -->
        <div class="bottom-info">
            <div>
              
            </div>
            
            <div class="social-icons">
                <i class="fab fa-facebook-f"></i>
                <i class="fab fa-twitter"></i>
                <i class="fab fa-instagram"></i>
            </div>
        </div>
        
        <!-- Small Thumbnails Cutout -->
        <div class="cutout-thumbnails" style="gap: 1rem; padding: 1.5rem 1.5rem 1.5rem 2rem;">
            <?php 
            $heroSlides = [
                ['src' => 'hummingbird_hero.png.png', 'alt' => 'Colibrí', 'style' => ''],
                ['src' => 'manos.png', 'alt' => 'Café', 'style' => 'max-width: 50%; max-height: 50%;'],
                ['src' => 'vaca_transparent.png', 'alt' => 'Vaca', 'style' => ''],
                ['src' => 'pajaro_colorido_transparent.png', 'alt' => 'Pájaro Colorido', 'style' => ''],
                ['src' => 'panela.png', 'alt' => 'Panela', 'style' => 'max-width: 50%; max-height: 50%;']
            ];
            ?>
            <?php foreach($heroSlides as $index => $slide): ?>
                <img src="<?= APP_URL ?>/assets/images/<?= $slide['src'] ?>" alt="<?= htmlspecialchars($slide['alt']) ?>" class="<?= $index === 0 ? 'active' : '' ?>" onclick="goToSlide(<?= $index ?>)">
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Center Image Container -->
    <div class="hero-center-img">
        <div class="carousel-wrapper" id="hero-carousel">
            <?php foreach($heroSlides as $index => $slide): ?>
            <img class="carousel-img" id="slide-<?= $index ?>" src="<?= APP_URL ?>/assets/images/<?= $slide['src'] ?>" alt="<?= htmlspecialchars($slide['alt']) ?>" 
                 style="opacity: <?= $index==0 ? '1' : '0' ?>; transform: <?= $index==0 ? 'scale(1) translateX(0) rotate(0deg)' : 'scale(0.8) translateX(100px) rotate(10deg)' ?>; <?= $slide['style'] ?? '' ?>">
            <?php endforeach; ?>
        </div>
    </div>

</section>

<script>
    let currentSlide = 0;
    const totalSlides = <?= count($heroSlides) ?>;
</script>
<script src="<?= APP_URL ?>/assets/js/home.js"></script>

<!-- ===== EASY STEPS ===== -->
<section class="section" style="padding: 10rem 0; background: var(--bg-soft); position: relative; overflow: hidden;">
    <!-- Background Decoration -->
    <div style="position: absolute; top: -100px; right: -100px; width: 400px; height: 400px; background: var(--green-light); opacity: 0.03; border-radius: 50%; filter: blur(80px);"></div>
    <div style="position: absolute; bottom: -50px; left: -50px; width: 300px; height: 300px; background: var(--gold); opacity: 0.03; border-radius: 50%; filter: blur(60px);"></div>

    <div class="container">
        <div class="section-header" style="margin-bottom: 6rem;">
            <span class="section-tag">¿Cómo funciona?</span>
            <h2 style="font-size: 3.5rem; font-weight: 800; color: var(--green-dark); letter-spacing: -1px;">Tu aventura en 3 pasos</h2>
            <p style="font-size: 1.2rem; max-width: 600px; margin: 1.5rem auto 0;">Planear tu próximo viaje al occidente nunca fue tan sencillo y emocionante.</p>
        </div>
        <div class="info-cards-row" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 3rem;">
            <div class="info-card animate-in" style="background: #fff; padding: 3.5rem 2.5rem; border-radius: 30px; box-shadow: var(--shadow-md); transition: var(--transition); border: 1px solid rgba(0,0,0,0.03); text-align: center;">
                <div class="step-num" style="width: 70px; height: 70px; background: linear-gradient(135deg, var(--green-light), var(--green-mid)); color: #fff; border-radius: 22px; display: flex; align-items: center; justify-content: center; margin: 0 auto 2.5rem; font-weight: 800; font-size: 1.8rem; transform: rotate(-8deg); box-shadow: 0 15px 30px rgba(0, 77, 64, 0.2);">1</div>
                <h3 style="font-size: 1.7rem; margin-bottom: 1.2rem; color: var(--green-dark); font-weight: 700;">Elige tu Destino</h3>
                <p style="font-size: 1.05rem; line-height: 1.7; color: var(--text-muted);">Explora la belleza única de Ébejico o el encanto natural de Cañasgordas. Cada municipio tiene su propia magia esperando por ti.</p>
            </div>
            <div class="info-card animate-in" style="background: #fff; padding: 3.5rem 2.5rem; border-radius: 30px; box-shadow: var(--shadow-md); transition: var(--transition); border: 1px solid rgba(0,0,0,0.03); text-align: center;">
                <div class="step-num" style="width: 70px; height: 70px; background: linear-gradient(135deg, var(--gold), var(--gold-dark)); color: #fff; border-radius: 22px; display: flex; align-items: center; justify-content: center; margin: 0 auto 2.5rem; font-weight: 800; font-size: 1.8rem; transform: rotate(8deg); box-shadow: 0 15px 30px rgba(255, 193, 7, 0.2);">2</div>
                <h3 style="font-size: 1.7rem; margin-bottom: 1.2rem; color: var(--green-dark); font-weight: 700;">Planea tu Ruta</h3>
                <p style="font-size: 1.05rem; line-height: 1.7; color: var(--text-muted);">Descubre los mejores hoteles para descansar, restaurantes con sabor local y rutas de senderismo diseñadas para conectar con la naturaleza.</p>
            </div>
            <div class="info-card animate-in" style="background: #fff; padding: 3.5rem 2.5rem; border-radius: 30px; box-shadow: var(--shadow-md); transition: var(--transition); border: 1px solid rgba(0,0,0,0.03); text-align: center;">
                <div class="step-num" style="width: 70px; height: 70px; background: linear-gradient(135deg, var(--sky), var(--sky-dark)); color: #fff; border-radius: 22px; display: flex; align-items: center; justify-content: center; margin: 0 auto 2.5rem; font-weight: 800; font-size: 1.8rem; transform: rotate(-5deg); box-shadow: 0 15px 30px rgba(0, 131, 143, 0.2);">3</div>
                <h3 style="font-size: 1.7rem; margin-bottom: 1.2rem; color: var(--green-dark); font-weight: 700;">Vive la Experiencia</h3>
                <p style="font-size: 1.05rem; line-height: 1.7; color: var(--text-muted);">Siente la adrenalina o la paz del entorno. Captura momentos, observa aves exóticas y crea recuerdos inolvidables en el occidente.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===== MUNICIPIOS ===== -->
<section class="section" id="municipios" style="padding: 10rem 0; background: #fff;">
    <div class="container">
        <div class="section-header" style="margin-bottom: 5rem;">
            <span class="section-tag">Explora la Región</span>
            <h2 style="font-size: 3.5rem; font-weight: 800; color: var(--green-dark); letter-spacing: -1px;">Nuestros Destinos</h2>
            <p style="font-size: 1.15rem; margin-top: 1rem;">Sumérgete en la cultura y la biodiversidad de nuestros municipios estrella.</p>
        </div>
        <div class="municipios-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2.5rem;">
            <a href="?page=home&municipio=0" class="municipio-card glass <?= ($_SESSION['municipio_filter'] ?? 0) === 0 ? 'active' : '' ?>" style="display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; min-height: 350px; border-radius: 30px; padding: 2rem; border: 2px dashed rgba(38, 166, 154, 0.2); background: rgba(38, 166, 154, 0.02); transition: var(--transition);">
                <div class="municipio-icon" style="background: linear-gradient(135deg, var(--green-light), var(--green-mid)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-size: 4.5rem; margin-bottom: 1.5rem; filter: drop-shadow(0 5px 15px rgba(38, 166, 154, 0.2));"><i class="fas fa-globe-americas"></i></div>
                <h3 style="color: var(--green-dark); font-size: 1.8rem; font-weight: 800; margin-bottom: 1rem;">Todos los Destinos</h3>
                <p style="font-size: 1rem; color: var(--text-muted); line-height: 1.6;">Explora Ébejico y Cañasgordas juntos en una sola vista integral.</p>
            </a>
            <?php foreach ($municipios as $m): ?>
            <a href="?page=home&municipio=<?= $m['id'] ?>"
               class="municipio-card <?= ($_SESSION['municipio_filter'] ?? 0) === (int)$m['id'] ? 'active' : '' ?>" style="display: block; position: relative; border-radius: 30px; overflow: hidden; height: 350px; box-shadow: var(--shadow-md); transition: var(--transition); border: 1px solid rgba(0,0,0,0.05);">
                <div class="municipio-img" style="height: 100%; width: 100%; position: absolute; inset: 0;">
                    <img src="<?= APP_URL ?>/assets/images/<?= $m['id'] == 1 ? 'ebejico_iglesia.jpg' : 'cañas12.png' ?>"
                         alt="<?= htmlspecialchars($m['nombre']) ?>" onerror="this.src='<?= APP_URL ?>/assets/images/placeholder.jpg'" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease; filter: brightness(0.85);">
                    <div style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.2) 60%, transparent 100%);"></div>
                </div>
                <div class="municipio-info" style="position: absolute; bottom: 0; left: 0; right: 0; padding: 2.5rem; color: #fff; z-index: 2;">
                    <span style="display: inline-block; background: var(--gold); color: #000; padding: 0.3rem 0.8rem; border-radius: 10px; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; margin-bottom: 1rem; letter-spacing: 1px;">Municipio</span>
                    <h3 style="font-size: 2rem; font-weight: 800; color: #fff; margin-bottom: 0.5rem; text-shadow: 0 2px 10px rgba(0,0,0,0.3);"><?= htmlspecialchars($m['nombre']) ?></h3>
                    <p style="font-size: 0.95rem; line-height: 1.5; color: rgba(255,255,255,0.8);">
                        <?= htmlspecialchars(substr($m['descripcion'], 0, 90)) ?>...
                    </p>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== AVES DESTACADAS ===== -->
<?php if (!empty($aves)): ?>
<section class="section section-dark" id="sec-aves" style="padding: 10rem 0; background: var(--bg-soft);">
    <div class="container">
        <div class="section-header" style="margin-bottom: 5rem;">
            <span class="section-tag">Biodiversidad</span>
            <h2 style="font-size: 3.5rem; font-weight: 800; color: var(--green-dark); letter-spacing: -1px;"><i class="fas fa-dove" style="color: var(--green-light);"></i> Avifauna Local</h2>
            <p style="font-size: 1.15rem; margin-top: 1rem;">Más de 300 especies de aves habitan estos ecosistemas únicos. Descubre la belleza alada del occidente.</p>
        </div>
        <div class="cards-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 2rem;">
            <?php foreach (array_slice($aves, 0, 4) as $a): ?>
            <div class="card bird-card" style="border-radius: 24px; border: none; box-shadow: var(--shadow-md); transition: var(--transition);">
                <div class="card-img" style="height: 250px;">
                    <img src="<?= imgUrl($a['imagen'] ?? '') ?>" alt="<?= htmlspecialchars($a['nombre']) ?>" loading="lazy" style="transition: transform 0.6s ease;">
                    <span class="card-badge" style="background: var(--green-mid); color: #fff; padding: 0.4rem 1rem; border-radius: 12px; top: 1.2rem; left: 1.2rem; font-size: 0.75rem;"><?= htmlspecialchars($a['municipio']) ?></span>
                </div>
                <div class="card-body" style="padding: 2rem;">
                    <h3 style="font-size: 1.4rem; color: var(--green-dark); margin-bottom: 0.5rem;"><?= htmlspecialchars($a['nombre']) ?></h3>
                    <p class="scientific" style="color: var(--green-light); font-weight: 600; font-size: 0.85rem; margin-bottom: 1.2rem;"><em><?= htmlspecialchars($a['nombre_cientifico'] ?? '') ?></em></p>
                    <p style="font-size: 0.95rem; line-height: 1.6; color: var(--text-muted); margin-bottom: 1.5rem;"><?= htmlspecialchars(substr($a['descripcion'], 0, 90)) ?>...</p>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1.5rem;">
                        <div class="card-tag" style="background: rgba(38,166,154,0.08); color: var(--green-mid); border: none; padding: 0.5rem 1rem; border-radius: 12px; font-weight: 600; font-size: 0.75rem;"><i class="fas fa-leaf"></i> <?= htmlspecialchars($a['habitat'] ?? '') ?></div>
                        <button class="btn-more-info" style="background: var(--green-dark); color: #fff; border: none; padding: 0.5rem 1rem; border-radius: 12px; cursor: pointer; font-size: 0.8rem; font-weight: bold; transition: all 0.3s ease; box-shadow: 0 4px 6px rgba(0,0,0,0.1);" 
                            data-nombre="<?= htmlspecialchars($a['nombre']) ?>" 
                            data-cientifico="<?= htmlspecialchars($a['nombre_cientifico'] ?? '') ?>" 
                            data-desc="<?= htmlspecialchars($a['descripcion']) ?>" 
                            data-habitat="<?= htmlspecialchars($a['habitat'] ?? '') ?>" 
                            data-img="<?= imgUrl($a['imagen'] ?? '') ?>" 
                            onclick="openBirdModal(this)"
                            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 12px rgba(0,0,0,0.15)';"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px rgba(0,0,0,0.1)';">
                            Ver más
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="section-cta" style="margin-top: 5rem; text-align: center;">
            <a href="<?= APP_URL ?>/index.php?page=aves" class="btn-cta" style="display: inline-flex; align-items: center; gap: 0.8rem; font-weight: 700; color: var(--green-mid); font-size: 1.1rem; transition: var(--transition);">Ver todas las aves <i class="fas fa-arrow-right" style="transition: transform 0.3s ease;"></i></a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ===== HOTELES ===== -->
<?php if (!empty($hoteles)): ?>
<section class="section" id="sec-hoteles" style="padding: 10rem 0; background: #fff;">
    <div class="container">
        <div class="section-header" style="margin-bottom: 5rem;">
            <span class="section-tag">Hospitalidad</span>
            <h2 style="font-size: 3.5rem; font-weight: 800; color: var(--green-dark); letter-spacing: -1px;"><i class="fas fa-hotel" style="color: var(--gold);"></i> Dónde Hospedarse</h2>
            <p style="font-size: 1.15rem; margin-top: 1rem;">Desde glampings de lujo hasta acogedoras posadas rurales. Tu descanso ideal te espera.</p>
        </div>
        <div class="cards-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2.5rem;">
            <?php foreach (array_slice($hoteles, 0, 3) as $h): ?>
            <div class="card hotel-card" style="border-radius: 30px; border: none; box-shadow: var(--shadow-md); transition: var(--transition);">
                <?php 
                    $imgSrc = get_image_url($h['imagen'] ?? '');
                    if (stripos($h['nombre'], 'Entre Verdes') !== false) {
                        $imgSrc = APP_URL . '/assets/images/hotel%20entre%20verdes.jpg';
                    } elseif (stripos($h['nombre'], 'fortuna') !== false) {
                        $imgSrc = APP_URL . '/assets/images/hotel%20ebejico1.avif';
                    }
                ?>
                <div class="card-img" style="height: 280px; position: relative; overflow: hidden;" onclick="openHotelModal(this)"
                     data-nombre="<?= htmlspecialchars($h['nombre']) ?>"
                     data-municipio="<?= htmlspecialchars($h['municipio']) ?>"
                     data-desc="<?= htmlspecialchars($h['descripcion']) ?>"
                     data-direccion="<?= htmlspecialchars($h['direccion'] ?? '') ?>"
                     data-telefono="<?= htmlspecialchars($h['telefono'] ?? '') ?>"
                     data-precio="<?= number_format($h['precio_desde'], 0, ',', '.') ?>"
                     data-calificacion="<?= number_format($h['calificacion'], 1) ?>"
                     data-img="<?= $imgSrc ?>">
                    <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($h['nombre']) ?>" loading="lazy" style="transition: transform 0.6s ease;">
                    <span class="card-badge" style="background: var(--gold); color: #000; padding: 0.4rem 1rem; border-radius: 12px; top: 1.5rem; left: 1.5rem; font-size: 0.75rem; font-weight: 800;"><?= htmlspecialchars($h['municipio']) ?></span>
                    <div class="card-rating" style="position: absolute; top: 1.5rem; right: 1.5rem; background: rgba(255,255,255,0.9); backdrop-filter: blur(5px); color: var(--gold-dark); padding: 0.4rem 0.8rem; border-radius: 12px; font-weight: 800; display: flex; align-items: center; gap: 0.4rem; font-size: 0.85rem; box-shadow: var(--shadow-sm);">
                        <i class="fas fa-star"></i> <?= number_format($h['calificacion'], 1) ?>
                    </div>
                </div>
                <div class="card-body" style="padding: 2.5rem;">
                    <h3 style="font-size: 1.6rem; color: var(--green-dark); margin-bottom: 1rem; font-weight: 700;"><?= htmlspecialchars($h['nombre']) ?></h3>
                    <p style="font-size: 1rem; line-height: 1.6; color: var(--text-muted); margin-bottom: 2rem;"><?= htmlspecialchars(substr($h['descripcion'], 0, 110)) ?>...</p>
                    <div class="card-meta" style="border-top: 1px solid rgba(0,0,0,0.05); padding-top: 1.5rem; display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 0.85rem; color: var(--text-muted); display: flex; align-items: center; gap: 0.5rem;"><i class="fas fa-map-marker-alt" style="color: var(--green-light);"></i> <?= htmlspecialchars($h['direccion'] ?? '') ?></span>
                        <span class="precio" style="color: var(--green-mid); font-size: 1.25rem; font-weight: 800;">$<?= number_format($h['precio_desde'], 0, ',', '.') ?></span>
                    </div>
                    <button class="btn-reservar" style="width: 100%; margin-top: 1.5rem;"
                            onclick="openHotelModal(this.closest('.hotel-card').querySelector('.card-img'))">
                        <i class="fas fa-calendar-check"></i> Ver detalles y reservar
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="section-cta" style="margin-top: 5rem; text-align: center;">
            <a href="<?= APP_URL ?>/index.php?page=hoteles" class="btn-cta" style="display: inline-flex; align-items: center; gap: 0.8rem; font-weight: 700; color: var(--gold-dark); font-size: 1.1rem; transition: var(--transition);">Explorar más alojamientos <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ===== EXPERIENCIAS DESTACADAS ===== -->
<?php if (!empty($experiencias)): ?>
<section class="section section-gradient" id="sec-exp" style="padding: 10rem 0; background: linear-gradient(160deg, #002521 0%, var(--green-dark) 100%); position: relative; overflow: hidden;">
    <!-- Abstract Shapes -->
    <div style="position: absolute; top: -50px; left: -50px; width: 200px; height: 200px; background: var(--gold); opacity: 0.1; border-radius: 40%; transform: rotate(15deg);"></div>
    <div style="position: absolute; bottom: -50px; right: -50px; width: 300px; height: 300px; background: var(--green-light); opacity: 0.1; border-radius: 50%;"></div>

    <div class="container" style="position: relative; z-index: 2;">
        <div class="section-header light" style="margin-bottom: 6rem;">
            <span class="section-tag" style="background: rgba(255,255,255,0.1); border-color: rgba(255,255,255,0.2); color: #fff;">Vivencias</span>
            <h2 style="font-size: 3.5rem; font-weight: 800; color: #fff; letter-spacing: -1px;"><i class="fas fa-star" style="color: var(--gold);"></i> Experiencias Únicas</h2>
            <p style="color: rgba(255,255,255,0.7); font-size: 1.15rem; margin-top: 1rem;">Momentos diseñados para transformar tu viaje en una historia inolvidable.</p>
        </div>
        <div class="exp-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2.5rem;">
            <?php foreach (array_slice($experiencias, 0, 3) as $e): ?>
            <div class="exp-card glass" style="border-radius: 30px; overflow: hidden; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); transition: var(--transition);">
                <div class="exp-img" onclick="openExpModal(this)"
                     data-nombre="<?= htmlspecialchars($e['nombre']) ?>"
                     data-municipio="<?= htmlspecialchars($e['municipio']) ?>"
                     data-tipo="<?= htmlspecialchars($e['tipo'] ?? '') ?>"
                     data-desc="<?= htmlspecialchars($e['descripcion']) ?>"
                     data-duracion="<?= htmlspecialchars($e['duracion'] ?? '') ?>"
                     data-precio="<?= number_format($e['precio'] ?? 0, 0, ',', '.') ?>"
                     data-img="<?= imgUrl($e['imagen'] ?? '') ?>"
                     style="height: 240px; position: relative; overflow: hidden;">
                    <img src="<?= imgUrl($e['imagen'] ?? '') ?>" alt="<?= htmlspecialchars($e['nombre']) ?>" loading="lazy" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease;">
                    <span class="card-badge" style="background: var(--green-mid); color: #fff; padding: 0.4rem 1rem; border-radius: 12px; top: 1.2rem; left: 1.2rem; font-size: 0.75rem; position: absolute; z-index: 10;"><?= htmlspecialchars($e['municipio']) ?></span>
                </div>
                <div class="exp-body" style="padding: 2.5rem;">
                    <?php if ($e['tipo']): ?>
                    <span class="exp-type" style="display: inline-block; background: rgba(38,166,154,0.2); color: var(--green-light); padding: 0.3rem 0.8rem; border-radius: 10px; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; margin-bottom: 1.2rem; letter-spacing: 1px;"><?= htmlspecialchars($e['tipo']) ?></span>
                    <?php endif; ?>
                    <h3 style="font-size: 1.6rem; color: #fff; margin-bottom: 1rem; font-weight: 700;"><?= htmlspecialchars($e['nombre']) ?></h3>
                    <p style="font-size: 0.95rem; line-height: 1.6; color: rgba(255,255,255,0.7); margin-bottom: 2rem;"><?= htmlspecialchars(substr($e['descripcion'], 0, 110)) ?>...</p>
                    <div class="exp-meta" style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1.5rem;">
                        <?php if ($e['duracion']): ?>
                        <span style="color: #fff; font-size: 0.85rem; display: flex; align-items: center; gap: 0.6rem;"><i class="fas fa-clock" style="color: var(--gold);"></i> <?= htmlspecialchars($e['duracion']) ?></span>
                        <?php endif; ?>
                        <?php if ($e['precio'] > 0): ?>
                        <span class="exp-price" style="color: var(--gold); font-size: 1.3rem; font-weight: 800;">$<?= number_format($e['precio'], 0, ',', '.') ?></span>
                        <?php endif; ?>
                    </div>
                    <button class="btn-mas-info" onclick="openExpModal(this.closest('.exp-card').querySelector('.exp-img'))">
                        <i class="fas fa-info-circle"></i> Más información
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="section-cta" style="margin-top: 5rem; text-align: center;">
            <a href="<?= APP_URL ?>/index.php?page=experiencias" class="btn-cta" style="display: inline-flex; align-items: center; gap: 0.8rem; font-weight: 700; color: #fff; background: rgba(255,255,255,0.1); padding: 1rem 2.5rem; border-radius: 18px; transition: var(--transition); border: 1px solid rgba(255,255,255,0.1);">Ver todas las experiencias <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ===== CALL TO ACTION SUGERENCIAS ===== -->
<section class="cta-section" style="padding: 10rem 0; background: var(--bg-soft); position: relative;">
    <div class="container">
        <div class="cta-box shadow-strong" style="background: linear-gradient(135deg, #fff 0%, #f9f9f9 100%); padding: 6rem 4rem; border-radius: 40px; border: 1px solid rgba(0,0,0,0.05); position: relative; overflow: hidden; text-align: center;">
            <!-- Decorative blobs -->
            <div style="position: absolute; top: -100px; right: -100px; width: 300px; height: 300px; background: var(--green-light); opacity: 0.05; border-radius: 50%; filter: blur(60px);"></div>
            <div style="position: absolute; bottom: -80px; left: -80px; width: 250px; height: 250px; background: var(--gold); opacity: 0.05; border-radius: 50%; filter: blur(50px);"></div>
            
            <div class="cta-icon" style="font-size: 5rem; background: linear-gradient(135deg, var(--gold), var(--gold-dark)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 2.5rem; filter: drop-shadow(0 10px 20px rgba(255, 193, 7, 0.2));">
                <i class="fas fa-lightbulb"></i>
            </div>
            <h2 style="font-size: 3.5rem; font-weight: 800; color: var(--green-dark); margin-bottom: 2rem; letter-spacing: -1px;">¿Conoces un rincón oculto?</h2>
            <p style="font-size: 1.25rem; color: var(--text-muted); line-height: 1.8; max-width: 700px; margin: 0 auto 4rem;">
                Tu conocimiento local es invaluable. Comparte con nosotros nuevos avistamientos de aves, restaurantes imperdibles o rutas que todos deberían conocer.
            </p>
            <a href="<?= APP_URL ?>/index.php?page=sugerencias" class="btn-cta-main" style="display: inline-flex; align-items: center; gap: 1rem; padding: 1.5rem 4rem; font-size: 1.2rem; font-weight: 800; background: linear-gradient(135deg, var(--green-mid), var(--green-dark)); color: #fff; border-radius: 20px; box-shadow: 0 20px 40px rgba(0, 77, 64, 0.25); transition: var(--transition);">
                <i class="fas fa-paper-plane" style="font-size: 1.1rem;"></i> Enviar mi Sugerencia
            </a>
        </div>
    </div>
</section>

<!-- Modal for Bird Details -->
<div id="birdModal" class="modal" style="display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.6); align-items: center; justify-content: center; opacity: 0; transition: opacity 0.3s ease;">
    <div class="modal-content" style="background-color: #fff; border-radius: 24px; padding: 2.5rem; max-width: 650px; width: 90%; position: relative; box-shadow: 0 20px 40px rgba(0,0,0,0.2); transform: scale(0.9); transition: transform 0.3s ease; max-height: 90vh; overflow-y: auto;">
        <span class="close-modal" style="position: absolute; top: 1rem; right: 1.5rem; font-size: 2rem; font-weight: bold; color: #999; cursor: pointer; transition: color 0.3s ease;" onmouseover="this.style.color='#333'" onmouseout="this.style.color='#999'" onclick="closeBirdModal()">&times;</span>
        <div style="display: flex; gap: 2rem; flex-wrap: wrap; margin-top: 1rem;">
            <div style="flex: 1; min-width: 250px;">
                <img id="modalBirdImg" src="" alt="" style="width: 100%; border-radius: 16px; object-fit: cover; aspect-ratio: 1/1; box-shadow: var(--shadow-sm);">
            </div>
            <div style="flex: 1.5; min-width: 250px; display: flex; flex-direction: column; justify-content: center;">
                <h2 id="modalBirdName" style="color: var(--green-dark); font-size: 2.2rem; margin-bottom: 0.5rem; font-weight: 800;">Nombre del ave</h2>
                <p id="modalBirdScientific" style="color: var(--green-light); font-weight: 600; font-style: italic; font-size: 1.1rem; margin-bottom: 1.2rem;">Nombre cientifico</p>
                <div style="display: inline-block; background: rgba(38,166,154,0.08); color: var(--green-mid); padding: 0.5rem 1.2rem; border-radius: 12px; font-weight: 600; font-size: 0.9rem; margin-bottom: 1.5rem; width: fit-content;">
                    <i class="fas fa-leaf"></i> <span id="modalBirdHabitat">Hábitat</span>
                </div>
                <p id="modalBirdDesc" style="color: var(--text-muted); line-height: 1.7; font-size: 1.05rem;">Descripción completa...</p>
            </div>
        </div>
    </div>
</div>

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

