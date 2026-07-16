<?php
class AuthController {
    private Usuario $model;

    public function __construct() {
        $this->model = new Usuario();
    }

    public function login(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = clean($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $user = $this->model->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                if (!$user['activo']) {
                    setFlash('error', 'Tu cuenta está desactivada. Contacta al administrador.');
                    redirect(APP_URL . '/index.php?page=login');
                }
                $_SESSION['usuario_id']  = $user['id'];
                $_SESSION['nombre']      = $user['nombre'];
                $_SESSION['email']       = $user['email'];
                $_SESSION['rol']         = $user['rol'];
                setFlash('success', '¡Bienvenido/a, ' . $user['nombre'] . '!');
                if ($user['rol'] === 'admin') {
                    redirect(APP_URL . '/index.php?page=admin_dashboard');
                } else {
                    redirect(APP_URL . '/index.php?page=home');
                }
            } else {
                setFlash('error', 'Correo o contraseña incorrectos.');
                redirect(APP_URL . '/index.php?page=login');
            }
        }
        include BASE_PATH . '/views/auth/login.php';
    }

    public function register(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre   = clean($_POST['nombre'] ?? '');
            $email    = clean($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm  = $_POST['confirm'] ?? '';

            if (strlen($nombre) < 3) {
                setFlash('error', 'El nombre debe tener al menos 3 caracteres.');
                redirect(APP_URL . '/index.php?page=register');
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                setFlash('error', 'Correo electrónico inválido.');
                redirect(APP_URL . '/index.php?page=register');
            }
            if (strlen($password) < 6) {
                setFlash('error', 'La contraseña debe tener al menos 6 caracteres.');
                redirect(APP_URL . '/index.php?page=register');
            }
            if ($password !== $confirm) {
                setFlash('error', 'Las contraseñas no coinciden.');
                redirect(APP_URL . '/index.php?page=register');
            }
            if ($this->model->findByEmail($email)) {
                setFlash('error', 'Ya existe una cuenta con ese correo.');
                redirect(APP_URL . '/index.php?page=register');
            }

            $id = $this->model->create($nombre, $email, $password);
            $_SESSION['usuario_id'] = $id;
            $_SESSION['nombre']     = $nombre;
            $_SESSION['email']      = $email;
            $_SESSION['rol']        = 'usuario';
            setFlash('success', '¡Cuenta creada exitosamente! Bienvenido/a, ' . $nombre . '.');
            redirect(APP_URL . '/index.php?page=home');
        }
        include BASE_PATH . '/views/auth/register.php';
    }

    public function logout(): void {
        session_destroy();
        redirect(APP_URL . '/index.php?page=home');
    }
}
