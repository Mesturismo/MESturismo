<?php
require_once BASE_PATH . '/models/Model.php';

class Experiencia extends Model {
    protected string $table = 'experiencias';

    public function findAll(int $municipio_id = 0): array {
        $sql = "SELECT e.*, m.nombre AS municipio FROM experiencias e
                JOIN municipios m ON e.municipio_id = m.id
                WHERE e.activo = 1";
        if ($municipio_id > 0) $sql .= " AND e.municipio_id = $municipio_id";
        $sql .= " ORDER BY e.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function findAllAdmin(): array {
        return $this->db->query(
            "SELECT e.*, m.nombre AS municipio FROM experiencias e
             JOIN municipios m ON e.municipio_id = m.id ORDER BY e.id DESC"
        )->fetchAll();
    }

    public function create(array $d): int {
        $stmt = $this->db->prepare(
            "INSERT INTO experiencias (municipio_id,nombre,descripcion,tipo,duracion,precio,imagen)
             VALUES (?,?,?,?,?,?,?)"
        );
        $stmt->execute([$d['municipio_id'],$d['nombre'],$d['descripcion'],$d['tipo'],$d['duracion'],$d['precio'],$d['imagen']]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $d): void {
        $stmt = $this->db->prepare(
            "UPDATE experiencias SET municipio_id=?,nombre=?,descripcion=?,tipo=?,duracion=?,precio=?,imagen=? WHERE id=?"
        );
        $stmt->execute([$d['municipio_id'],$d['nombre'],$d['descripcion'],$d['tipo'],$d['duracion'],$d['precio'],$d['imagen'],$id]);
    }
}
