<?php
/**
 * Controlador de Admin – maneja CRUD de todas las entidades
 */
class AdminController {
    private Ave $aveModel;
    private Hotel $hotelModel;
    private Restaurante $restModel;
    private Ruta $rutaModel;
    private Experiencia $expModel;
    private Sugerencia $sugModel;
    private Usuario $userModel;
    private Municipio $municipioModel;

    public function __construct() {
        requireAdmin();
        $this->aveModel      = new Ave();
        $this->hotelModel    = new Hotel();
        $this->restModel     = new Restaurante();
        $this->rutaModel     = new Ruta();
        $this->expModel      = new Experiencia();
        $this->sugModel      = new Sugerencia();
        $this->userModel     = new Usuario();
        $this->municipioModel = new Municipio();
    }

    /* ==================== DASHBOARD ==================== */
    public function dashboard(): void {
        $stats = [
            'aves'         => $this->aveModel->count(),
            'hoteles'      => $this->hotelModel->count(),
            'restaurantes' => $this->restModel->count(),
            'rutas'        => $this->rutaModel->count(),
            'experiencias' => $this->expModel->count(),
            'sugerencias'  => $this->sugModel->count(),
            'pendientes'   => $this->sugModel->countPendientes(),
            'usuarios'     => $this->userModel->count(),
        ];
        include BASE_PATH . '/views/admin/dashboard.php';
    }

    /* ==================== AVES ==================== */
    public function aves(): void {
        $items      = $this->aveModel->findAllAdmin();
        $municipios = $this->municipioModel->findAll();
        $section    = 'aves';
        include BASE_PATH . '/views/admin/crud.php';
    }

    public function saveAve(): void {
        $id      = (int)($_POST['id'] ?? 0);
        $current = $id > 0 ? ($this->aveModel->findById($id) ?? []) : [];
        $img     = $this->handleUpload('imagen', $current['imagen'] ?? '');

        if (!empty($_POST['_only_photo']) && $id > 0 && !empty($current)) {
            $this->aveModel->update($id, array_merge($current, ['imagen' => $img]));
            setFlash('success', 'Foto del ave actualizada correctamente.');
            redirect(APP_URL . '/index.php?page=admin_aves');
            return;
        }

        $data = [
            'municipio_id'      => (int)($_POST['municipio_id'] ?? $current['municipio_id'] ?? 0),
            'nombre'            => clean($_POST['nombre'] ?? $current['nombre'] ?? ''),
            'nombre_cientifico' => clean($_POST['nombre_cientifico'] ?? $current['nombre_cientifico'] ?? ''),
            'descripcion'       => clean($_POST['descripcion'] ?? $current['descripcion'] ?? ''),
            'habitat'           => clean($_POST['habitat'] ?? $current['habitat'] ?? ''),
            'imagen'            => $img,
        ];
        $id > 0 ? $this->aveModel->update($id, $data) : $this->aveModel->create($data);
        setFlash('success', 'Ave guardada correctamente.');
        redirect(APP_URL . '/index.php?page=admin_aves');
    }

    public function deleteAve(): void {
        $this->aveModel->delete((int)($_GET['id'] ?? 0));
        setFlash('success', 'Ave eliminada.');
        redirect(APP_URL . '/index.php?page=admin_aves');
    }

    /* ==================== HOTELES ==================== */
    public function hoteles(): void {
        $items      = $this->hotelModel->findAllAdmin();
        $municipios = $this->municipioModel->findAll();
        $section    = 'hoteles';
        include BASE_PATH . '/views/admin/crud.php';
    }

    public function saveHotel(): void {
        $id      = (int)($_POST['id'] ?? 0);
        $current = $id > 0 ? ($this->hotelModel->findById($id) ?? []) : [];
        $img     = $this->handleUpload('imagen', $current['imagen'] ?? '');

        // Modo solo-foto: conservar todos los datos actuales
        if (!empty($_POST['_only_photo']) && $id > 0 && !empty($current)) {
            $this->hotelModel->update($id, array_merge($current, ['imagen' => $img]));
            setFlash('success', 'Foto del hotel actualizada correctamente.');
            redirect(APP_URL . '/index.php?page=admin_hoteles');
            return;
        }

        $data = [
            'municipio_id' => (int)($_POST['municipio_id'] ?? $current['municipio_id'] ?? 0),
            'nombre'       => clean($_POST['nombre'] ?? $current['nombre'] ?? ''),
            'descripcion'  => clean($_POST['descripcion'] ?? $current['descripcion'] ?? ''),
            'direccion'    => clean($_POST['direccion'] ?? $current['direccion'] ?? ''),
            'telefono'     => clean($_POST['telefono'] ?? $current['telefono'] ?? ''),
            'precio_desde' => (float)($_POST['precio_desde'] ?? $current['precio_desde'] ?? 0),
            'calificacion' => (float)($_POST['calificacion'] ?? $current['calificacion'] ?? 4.0),
            'imagen'       => $img,
        ];
        $id > 0 ? $this->hotelModel->update($id, $data) : $this->hotelModel->create($data);
        setFlash('success', 'Hotel guardado correctamente.');
        redirect(APP_URL . '/index.php?page=admin_hoteles');
    }

    public function deleteHotel(): void {
        $this->hotelModel->delete((int)($_GET['id'] ?? 0));
        setFlash('success', 'Hotel eliminado.');
        redirect(APP_URL . '/index.php?page=admin_hoteles');
    }

    /* ==================== RESTAURANTES ==================== */
    public function restaurantes(): void {
        $items      = $this->restModel->findAllAdmin();
        $municipios = $this->municipioModel->findAll();
        $section    = 'restaurantes';
        include BASE_PATH . '/views/admin/crud.php';
    }

    public function saveRestaurante(): void {
        $id      = (int)($_POST['id'] ?? 0);
        $current = $id > 0 ? ($this->restModel->findById($id) ?? []) : [];
        $img     = $this->handleUpload('imagen', $current['imagen'] ?? '');

        if (!empty($_POST['_only_photo']) && $id > 0 && !empty($current)) {
            $this->restModel->update($id, array_merge($current, ['imagen' => $img]));
            setFlash('success', 'Foto del restaurante actualizada correctamente.');
            redirect(APP_URL . '/index.php?page=admin_restaurantes');
            return;
        }

        $data = [
            'municipio_id' => (int)($_POST['municipio_id'] ?? $current['municipio_id'] ?? 0),
            'nombre'       => clean($_POST['nombre'] ?? $current['nombre'] ?? ''),
            'descripcion'  => clean($_POST['descripcion'] ?? $current['descripcion'] ?? ''),
            'tipo_cocina'  => clean($_POST['tipo_cocina'] ?? $current['tipo_cocina'] ?? ''),
            'direccion'    => clean($_POST['direccion'] ?? $current['direccion'] ?? ''),
            'telefono'     => clean($_POST['telefono'] ?? $current['telefono'] ?? ''),
            'calificacion' => (float)($_POST['calificacion'] ?? $current['calificacion'] ?? 4.0),
            'imagen'       => $img,
        ];
        $id > 0 ? $this->restModel->update($id, $data) : $this->restModel->create($data);
        setFlash('success', 'Restaurante guardado correctamente.');
        redirect(APP_URL . '/index.php?page=admin_restaurantes');
    }

    public function deleteRestaurante(): void {
        $this->restModel->delete((int)($_GET['id'] ?? 0));
        setFlash('success', 'Restaurante eliminado.');
        redirect(APP_URL . '/index.php?page=admin_restaurantes');
    }

    /* ==================== RUTAS ==================== */
    public function rutas(): void {
        $items      = $this->rutaModel->findAllAdmin();
        $municipios = $this->municipioModel->findAll();
        $section    = 'rutas';
        include BASE_PATH . '/views/admin/crud.php';
    }

    public function saveRuta(): void {
        $id      = (int)($_POST['id'] ?? 0);
        $current = $id > 0 ? ($this->rutaModel->findById($id) ?? []) : [];
        $img     = $this->handleUpload('imagen', $current['imagen'] ?? '');

        if (!empty($_POST['_only_photo']) && $id > 0 && !empty($current)) {
            $this->rutaModel->update($id, array_merge($current, ['imagen' => $img]));
            setFlash('success', 'Foto de la ruta actualizada correctamente.');
            redirect(APP_URL . '/index.php?page=admin_rutas');
            return;
        }

        $data = [
            'municipio_id' => (int)($_POST['municipio_id'] ?? $current['municipio_id'] ?? 0),
            'nombre'       => clean($_POST['nombre'] ?? $current['nombre'] ?? ''),
            'descripcion'  => clean($_POST['descripcion'] ?? $current['descripcion'] ?? ''),
            'dificultad'   => clean($_POST['dificultad'] ?? $current['dificultad'] ?? 'moderado'),
            'duracion'     => clean($_POST['duracion'] ?? $current['duracion'] ?? ''),
            'distancia'    => clean($_POST['distancia'] ?? $current['distancia'] ?? ''),
            'imagen'       => $img,
        ];
        $id > 0 ? $this->rutaModel->update($id, $data) : $this->rutaModel->create($data);
        setFlash('success', 'Ruta guardada correctamente.');
        redirect(APP_URL . '/index.php?page=admin_rutas');
    }

    public function deleteRuta(): void {
        $this->rutaModel->delete((int)($_GET['id'] ?? 0));
        setFlash('success', 'Ruta eliminada.');
        redirect(APP_URL . '/index.php?page=admin_rutas');
    }

    /* ==================== EXPERIENCIAS ==================== */
    public function experiencias(): void {
        $items      = $this->expModel->findAllAdmin();
        $municipios = $this->municipioModel->findAll();
        $section    = 'experiencias';
        include BASE_PATH . '/views/admin/crud.php';
    }

    public function saveExperiencia(): void {
        $id      = (int)($_POST['id'] ?? 0);
        $current = $id > 0 ? ($this->expModel->findById($id) ?? []) : [];
        $img     = $this->handleUpload('imagen', $current['imagen'] ?? '');

        if (!empty($_POST['_only_photo']) && $id > 0 && !empty($current)) {
            $this->expModel->update($id, array_merge($current, ['imagen' => $img]));
            setFlash('success', 'Foto de la experiencia actualizada correctamente.');
            redirect(APP_URL . '/index.php?page=admin_experiencias');
            return;
        }

        $data = [
            'municipio_id' => (int)($_POST['municipio_id'] ?? $current['municipio_id'] ?? 0),
            'nombre'       => clean($_POST['nombre'] ?? $current['nombre'] ?? ''),
            'descripcion'  => clean($_POST['descripcion'] ?? $current['descripcion'] ?? ''),
            'tipo'         => clean($_POST['tipo'] ?? $current['tipo'] ?? ''),
            'duracion'     => clean($_POST['duracion'] ?? $current['duracion'] ?? ''),
            'precio'       => (float)($_POST['precio'] ?? $current['precio'] ?? 0),
            'imagen'       => $img,
        ];
        $id > 0 ? $this->expModel->update($id, $data) : $this->expModel->create($data);
        setFlash('success', 'Experiencia guardada correctamente.');
        redirect(APP_URL . '/index.php?page=admin_experiencias');
    }

    public function deleteExperiencia(): void {
        $this->expModel->delete((int)($_GET['id'] ?? 0));
        setFlash('success', 'Experiencia eliminada.');
        redirect(APP_URL . '/index.php?page=admin_experiencias');
    }

    /* ==================== SUGERENCIAS ==================== */
    public function sugerencias(): void {
        $items = $this->sugModel->findAll();
        include BASE_PATH . '/views/admin/sugerencias.php';
    }

    public function responderSugerencia(): void {
        $id        = (int)($_POST['id'] ?? 0);
        $estado    = clean($_POST['estado'] ?? 'revisado');
        $respuesta = clean($_POST['respuesta'] ?? '');
        $this->sugModel->responder($id, $estado, $respuesta);
        setFlash('success', 'Respuesta enviada correctamente.');
        redirect(APP_URL . '/index.php?page=admin_sugerencias');
    }

    public function deleteSugerencia(): void {
        $this->sugModel->delete((int)($_GET['id'] ?? 0));
        setFlash('success', 'Sugerencia eliminada.');
        redirect(APP_URL . '/index.php?page=admin_sugerencias');
    }

    /* ==================== USUARIOS ==================== */
    public function usuarios(): void {
        $items = $this->userModel->findAll();
        include BASE_PATH . '/views/admin/usuarios.php';
    }

    public function toggleUsuario(): void {
        $this->userModel->toggleActivo((int)($_GET['id'] ?? 0));
        redirect(APP_URL . '/index.php?page=admin_usuarios');
    }

    public function changeRol(): void {
        $id  = (int)($_POST['id'] ?? 0);
        $rol = clean($_POST['rol'] ?? 'usuario');
        $this->userModel->changeRol($id, $rol);
        setFlash('success', 'Rol actualizado.');
        redirect(APP_URL . '/index.php?page=admin_usuarios');
    }

    /* ==================== HELPERS ==================== */
    private function handleUpload(string $field, string $current = ''): string {
        if (!isset($_FILES[$field])) {
            return $current;
        }

        $error = $_FILES[$field]['error'];

        if ($error === UPLOAD_ERR_NO_FILE) {
            return $current;
        }

        if ($error !== UPLOAD_ERR_OK) {
            $msg = 'Error al subir la imagen: ';
            switch ($error) {
                case UPLOAD_ERR_INI_SIZE:
                case UPLOAD_ERR_FORM_SIZE:
                    $msg .= 'El archivo es demasiado grande (máximo permitido por el servidor).';
                    break;
                case UPLOAD_ERR_PARTIAL:
                    $msg .= 'La subida se interrumpió.';
                    break;
                case UPLOAD_ERR_CANT_WRITE:
                    $msg .= 'No se pudo escribir el archivo en el disco (problema de permisos).';
                    break;
                default:
                    $msg .= 'Error código ' . $error;
            }
            setFlash('error', $msg);
            return $current;
        }

        $ext     = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp','gif'];
        if (!in_array($ext, $allowed)) {
            setFlash('error', 'Error al subir la imagen: Formato no permitido. Use JPG, JPEG, PNG, WEBP o GIF.');
            return $current;
        }

        $filename = uniqid('img_') . '.' . $ext;
        $dest     = UPLOAD_DIR . $filename;

        if (!is_dir(UPLOAD_DIR)) {
            if (!mkdir(UPLOAD_DIR, 0775, true)) {
                setFlash('error', 'Error al subir la imagen: No se pudo crear el directorio de subidas.');
                return $current;
            }
        }

        if (!move_uploaded_file($_FILES[$field]['tmp_name'], $dest)) {
            setFlash('error', 'Error al subir la imagen: No se pudo guardar el archivo en el destino.');
            return $current;
        }

        return $filename;
    }
}
