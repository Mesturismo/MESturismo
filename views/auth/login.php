<?php
$pageTitle = 'Autenticación – Turismo Ébejico & Cañasgordas';
$initialForm = ($_GET['page'] ?? 'login') === 'register' ? 'register' : 'login';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css?v=<?= time() ?>">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/auth.css?v=<?= time() ?>">
</head>
<body class="auth-body">

<!-- Flash messages -->
<?php $flash = getFlash(); if ($flash): ?>
<div class="flash flash-<?= $flash['type'] ?>" id="flashMsg" style="position:fixed;top:20px;right:20px;z-index:9999;">
    <i class="fas fa-<?= $flash['type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
    <?= htmlspecialchars($flash['msg']) ?>
    <button onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
</div>
<?php endif; ?>

<!-- Botón Regresar -->
<a href="<?= APP_URL ?>/index.php?page=home" class="auth-back-btn">
    <i class="fas fa-arrow-left"></i> Regresar
</a>

<section class="auth-section">
    <div class="auth-container <?= $initialForm === 'register' ? 'right-panel-active' : '' ?>" id="authContainer">
        
        <!-- ================= FORMULARIO DE REGISTRO ================= -->
        <div class="form-container sign-up-container">
            <form action="<?= APP_URL ?>/index.php?page=register" method="POST" class="auth-form">
                <h1 class="auth-title">Crear Cuenta</h1>
                
                <div class="social-container">
                    <a href="#" class="social"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social"><i class="fab fa-google"></i></a>
                    <a href="#" class="social"><i class="fab fa-apple"></i></a>
                </div>
                <span>o usa tu correo electrónico para registrarte</span>
                
                <div class="input-group">
                    <input type="text" name="nombre" placeholder="Nombre completo" required />
                </div>
                <div class="input-group">
                    <input type="email" name="email" placeholder="Correo electrónico" required />
                </div>
                <div class="input-group">
                    <input type="password" name="password" id="reg-pass" placeholder="Contraseña (mínimo 6 caracteres)" required />
                    <i class="fas fa-eye toggle-password" onclick="togglePassword('reg-pass', this)"></i>
                </div>
                <div class="input-group">
                    <input type="password" name="confirm" id="reg-confirm" placeholder="Confirmar contraseña" required />
                    <i class="fas fa-eye toggle-password" onclick="togglePassword('reg-confirm', this)"></i>
                </div>
                
                <div class="terms-group">
                    <input type="checkbox" id="terms" required>
                    <label for="terms">Acepto los <a href="#">Términos y Condiciones</a></label>
                </div>
                
                <button type="submit" class="auth-btn">Registrarme</button>
                <div class="mobile-toggle" onclick="document.getElementById('authContainer').classList.remove('right-panel-active')">
                    ¿Ya tienes cuenta? Inicia Sesión
                </div>
            </form>
        </div>
        
        <!-- ================= FORMULARIO DE LOGIN ================= -->
        <div class="form-container sign-in-container">
            <form action="<?= APP_URL ?>/index.php?page=login" method="POST" class="auth-form">
                <h1 class="auth-title">Iniciar Sesión</h1>
                
                <div class="social-container">
                    <a href="#" class="social"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social"><i class="fab fa-google"></i></a>
                    <a href="#" class="social"><i class="fab fa-apple"></i></a>
                </div>
                <span>o usa tu cuenta existente</span>
                
                <div class="input-group">
                    <input type="email" name="email" placeholder="Correo electrónico" required />
                </div>
                <div class="input-group">
                    <input type="password" name="password" id="login-pass" placeholder="Contraseña" required />
                    <i class="fas fa-eye toggle-password" onclick="togglePassword('login-pass', this)"></i>
                </div>
                
                <a href="#" class="forgot-pass">¿Olvidaste tu contraseña?</a>
                
                <button type="submit" class="auth-btn">Ingresar</button>
                <div class="mobile-toggle" onclick="document.getElementById('authContainer').classList.add('right-panel-active')">
                    ¿No tienes cuenta? Regístrate
                </div>
            </form>
        </div>
        
        <!-- ================= PANEL SUPERPUESTO (IMAGEN) ================= -->
        <div class="overlay-container">
            <div class="overlay">
                
                <!-- Panel izquierdo del overlay (se muestra al registrar) -->
                <div class="overlay-panel overlay-left">
                    <h1>¡Hola de nuevo!</h1>
                    <p>Si ya tienes una cuenta con nosotros, por favor inicia sesión para continuar tu aventura.</p>
                    <button class="ghost-btn" id="signInBtn">Inicia Sesión</button>
                </div>
                
                <!-- Panel derecho del overlay (se muestra al iniciar sesión) -->
                <div class="overlay-panel overlay-right">
                    <h1>MES<span>Turismo.</span></h1>
                    <p>Crea tu cuenta para desbloquear contenido premium y mantenerte actualizado con las mejores experiencias del occidente antioqueño.</p>
                    <button class="ghost-btn" id="signUpBtn">Regístrate</button>
                </div>
                
            </div>
        </div>
        
    </div>
</section>

<script>
    const signUpButton = document.getElementById('signUpBtn');
    const signInButton = document.getElementById('signInBtn');
    const container = document.getElementById('authContainer');

    signUpButton.addEventListener('click', () => {
        container.classList.add("right-panel-active");
        document.title = 'Registrarse – Turismo Ébejico & Cañasgordas';
        window.history.pushState({}, '', '<?= APP_URL ?>/index.php?page=register');
    });

    signInButton.addEventListener('click', () => {
        container.classList.remove("right-panel-active");
        document.title = 'Ingresar – Turismo Ébejico & Cañasgordas';
        window.history.pushState({}, '', '<?= APP_URL ?>/index.php?page=login');
    });

    function togglePassword(inputId, iconElement) {
        const input = document.getElementById(inputId);
        if (input.type === 'password') {
            input.type = 'text';
            iconElement.classList.remove('fa-eye');
            iconElement.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            iconElement.classList.remove('fa-eye-slash');
            iconElement.classList.add('fa-eye');
        }
    }
</script>
</body>
</html>
