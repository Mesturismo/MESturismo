<?php
/**
 * Router principal – Sistema de Turismo MES
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

// Cargar modelos
foreach (glob(__DIR__ . '/models/*.php') as $f) require_once $f;

// Cargar controladores
foreach (glob(__DIR__ . '/controllers/*.php') as $f) require_once $f;

$page = $_GET['page'] ?? 'home';

// Municipio filter (persist en sesión)
if (isset($_GET['municipio'])) {
    $_SESSION['municipio_filter'] = (int)$_GET['municipio'];
}
$municipio_filter = $_SESSION['municipio_filter'] ?? 0;

// ============ RUTAS PÚBLICAS ============
switch ($page) {

    case 'home':
        $aves         = (new Ave())->findAll($municipio_filter);
        $hoteles      = (new Hotel())->findAll($municipio_filter);
        $restaurantes = (new Restaurante())->findAll($municipio_filter);
        $rutas        = (new Ruta())->findAll($municipio_filter);
        $experiencias = (new Experiencia())->findAll($municipio_filter);
        $municipios   = (new Municipio())->findAll();
        include __DIR__ . '/views/home.php';
        break;

    case 'aves':
        $municipios = (new Municipio())->findAll();
        $items      = (new Ave())->findAll($municipio_filter);
        $titulo     = 'Aves';
        include __DIR__ . '/views/aves.php';
        break;

    case 'hoteles':
        $municipios = (new Municipio())->findAll();
        $items      = (new Hotel())->findAll($municipio_filter);
        $titulo     = 'Hoteles';
        include __DIR__ . '/views/hoteles.php';
        break;

    case 'restaurantes':
        $municipios = (new Municipio())->findAll();
        $items      = (new Restaurante())->findAll($municipio_filter);
        $titulo     = 'Restaurantes';
        include __DIR__ . '/views/restaurantes.php';
        break;

    case 'rutas':
        $municipios = (new Municipio())->findAll();
        $items      = (new Ruta())->findAll($municipio_filter);
        $titulo     = 'Rutas';
        include __DIR__ . '/views/rutas.php';
        break;

    case 'experiencias':
        $municipios = (new Municipio())->findAll();
        $items      = (new Experiencia())->findAll($municipio_filter);
        $titulo     = 'Experiencias';
        include __DIR__ . '/views/experiencias.php';
        break;

    case 'sugerencias':
        (new SugerenciaController())->index();
        break;

    case 'sugerencia_store':
        (new SugerenciaController())->store();
        break;

    // ============ AUTH ============
    case 'login':
        (new AuthController())->login();
        break;

    case 'register':
        (new AuthController())->register();
        break;

    case 'logout':
        (new AuthController())->logout();
        break;

    // ============ ADMIN ============
    case 'admin_dashboard':
        (new AdminController())->dashboard();
        break;

    case 'admin_aves':
        (new AdminController())->aves();
        break;
    case 'admin_ave_save':
        (new AdminController())->saveAve();
        break;
    case 'admin_ave_delete':
        (new AdminController())->deleteAve();
        break;

    case 'admin_hoteles':
        (new AdminController())->hoteles();
        break;
    case 'admin_hotel_save':
        (new AdminController())->saveHotel();
        break;
    case 'admin_hotel_delete':
        (new AdminController())->deleteHotel();
        break;

    case 'admin_restaurantes':
        (new AdminController())->restaurantes();
        break;
    case 'admin_restaurante_save':
        (new AdminController())->saveRestaurante();
        break;
    case 'admin_restaurante_delete':
        (new AdminController())->deleteRestaurante();
        break;

    case 'admin_rutas':
        (new AdminController())->rutas();
        break;
    case 'admin_ruta_save':
        (new AdminController())->saveRuta();
        break;
    case 'admin_ruta_delete':
        (new AdminController())->deleteRuta();
        break;

    case 'admin_experiencias':
        (new AdminController())->experiencias();
        break;
    case 'admin_experiencia_save':
        (new AdminController())->saveExperiencia();
        break;
    case 'admin_experiencia_delete':
        (new AdminController())->deleteExperiencia();
        break;

    case 'admin_sugerencias':
        (new AdminController())->sugerencias();
        break;
    case 'admin_sugerencia_responder':
        (new AdminController())->responderSugerencia();
        break;
    case 'admin_sugerencia_delete':
        (new AdminController())->deleteSugerencia();
        break;

    case 'admin_usuarios':
        (new AdminController())->usuarios();
        break;
    case 'admin_usuario_toggle':
        (new AdminController())->toggleUsuario();
        break;
    case 'admin_usuario_rol':
        (new AdminController())->changeRol();
        break;

    default:
        http_response_code(404);
        include __DIR__ . '/views/404.php';
        break;
}
