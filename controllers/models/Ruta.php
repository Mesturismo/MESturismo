<?php
require_once BASE_PATH . '/models/Model.php';

class Ruta extends Model {
    protected string $table = 'rutas';

    public function findAll(int $municipio_id = 0): array {
        $sql = "SELECT r.*, m.nombre AS municipio FROM rutas r
                JOIN municipios m ON r.municipio_id = m.id
                WHERE r.activo = 1";
        if ($municipio_id > 0) $sql .= " AND r.municipio_id = $municipio_id";
        $sql .= " ORDER BY r.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function findAllAdmin(): array {
        return $this->db->query(
            "SELECT r.*, m.nombre AS municipio FROM rutas r
             JOIN municipios m ON r.municipio_id = m.id ORDER BY r.id DESC"
        )->fetchAll();
    }

    public function create(array $d): int {
        $stmt = $this->db->prepare(
            "INSERT INTO rutas (municipio_id,nombre,descripcion,dificultad,duracion,distancia,imagen)
             VALUES (?,?,?,?,?,?,?)"
        );
        $stmt->execute([$d['municipio_id'],$d['nombre'],$d['descripcion'],$d['dificultad'],$d['duracion'],$d['distancia'],$d['imagen']]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $d): void {
        $stmt = $this->db->prepare(
            "UPDATE rutas SET municipio_id=?,nombre=?,descripcion=?,dificultad=?,duracion=?,distancia=?,imagen=? WHERE id=?"
        );
        $stmt->execute([$d['municipio_id'],$d['nombre'],$d['descripcion'],$d['dificultad'],$d['duracion'],$d['distancia'],$d['imagen'],$id]);
    }
}
