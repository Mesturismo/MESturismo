<?php
class SugerenciaController {
    private Sugerencia $model;
    private Municipio $municipioModel;

    public function __construct() {
        $this->model         = new Sugerencia();
        $this->municipioModel = new Municipio();
    }

    public function index(): void {
        $municipios = $this->municipioModel->findAll();
        include BASE_PATH . '/views/sugerencias.php';
    }

    public function store(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(APP_URL . '/index.php?page=sugerencias');
        }
        $data = [
            'usuario_id'   => $_SESSION['usuario_id'] ?? null,
            'nombre'       => clean($_POST['nombre'] ?? ''),
            'email'        => clean($_POST['email'] ?? ''),
            'tipo'         => clean($_POST['tipo'] ?? 'otro'),
            'municipio_id' => (int)($_POST['municipio_id'] ?? 0) ?: null,
            'titulo'       => clean($_POST['titulo'] ?? ''),
            'descripcion'  => clean($_POST['descripcion'] ?? ''),
        ];
        if (empty($data['titulo']) || empty($data['descripcion'])) {
            setFlash('error', 'El título y la descripción son obligatorios.');
            redirect(APP_URL . '/index.php?page=sugerencias');
        }
        $this->model->create($data);
        setFlash('success', '¡Gracias! Tu sugerencia fue enviada y será revisada pronto.');
        redirect(APP_URL . '/index.php?page=sugerencias');
    }
}
