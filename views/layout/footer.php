</main>

<!-- ===== FOOTER ===== -->
<footer class="footer">
    <div class="footer-container">
        <div class="footer-brand">
            <a href="<?= APP_URL ?>/index.php?page=home" class="footer-logo">
                <i class="fas fa-feather-alt"></i> MES<em>Turismo</em>
            </a>
            <p>Descubre la magia del occidente antioqueño. Dos municipios, una experiencia inolvidable.</p>
            <div class="footer-social">
                <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
            </div>
        </div>

        <div class="footer-links">
            <h4>Destinos</h4>
            <ul>
                <li><a href="<?= APP_URL ?>/index.php?page=home&municipio=1">Ébejico</a></li>
                <li><a href="<?= APP_URL ?>/index.php?page=home&municipio=2">Cañasgordas</a></li>
            </ul>
        </div>

        <div class="footer-links">
            <h4>Explorar</h4>
            <ul>
                <li><a href="<?= APP_URL ?>/index.php?page=aves"><i class="fas fa-dove"></i> Aves</a></li>
                <li><a href="<?= APP_URL ?>/index.php?page=hoteles"><i class="fas fa-hotel"></i> Hoteles</a></li>
                <li><a href="<?= APP_URL ?>/index.php?page=restaurantes"><i class="fas fa-utensils"></i> Restaurantes</a></li>
                <li><a href="<?= APP_URL ?>/index.php?page=rutas"><i class="fas fa-map-marked-alt"></i> Rutas</a></li>
                <li><a href="<?= APP_URL ?>/index.php?page=experiencias"><i class="fas fa-star"></i> Experiencias</a></li>
            </ul>
        </div>

        <div class="footer-links">
            <h4>Comunidad</h4>
            <ul>
                <li><a href="<?= APP_URL ?>/index.php?page=sugerencias"><i class="fas fa-lightbulb"></i> Sugerir</a></li>
                <?php if (!isLoggedIn()): ?>
                <li><a href="<?= APP_URL ?>/index.php?page=register"><i class="fas fa-user-plus"></i> Registrarse</a></li>
                <li><a href="<?= APP_URL ?>/index.php?page=login"><i class="fas fa-sign-in-alt"></i> Ingresar</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> Sistema de Turismo Ébejico &amp; Cañasgordas · Occidente Antioqueño</p>
    </div>
</footer>

<script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
