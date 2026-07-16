<?php
require_once BASE_PATH . '/models/Model.php';

class Ave extends Model {
    protected string $table = 'aves';

    public function findAll(int $municipio_id = 0): array {
        $sql = "SELECT a.*, m.nombre AS municipio FROM aves a
                JOIN municipios m ON a.municipio_id = m.id
                WHERE a.activo = 1";
        if ($municipio_id > 0) $sql .= " AND a.municipio_id = $municipio_id";
        $sql .= " ORDER BY a.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function findAllAdmin(): array {
        return $this->db->query(
            "SELECT a.*, m.nombre AS municipio FROM aves a
             JOIN municipios m ON a.municipio_id = m.id ORDER BY a.id DESC"
        )->fetchAll();
    }

    public function create(array $d): int {
        $stmt = $this->db->prepare(
            "INSERT INTO aves (municipio_id,nombre,nombre_cientifico,descripcion,habitat,imagen)
             VALUES (?,?,?,?,?,?)"
        );
        $stmt->execute([$d['municipio_id'],$d['nombre'],$d['nombre_cientifico'],$d['descripcion'],$d['habitat'],$d['imagen']]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $d): void {
        $stmt = $this->db->prepare(
            "UPDATE aves SET municipio_id=?,nombre=?,nombre_cientifico=?,descripcion=?,habitat=?,imagen=? WHERE id=?"
        );
        $stmt->execute([$d['municipio_id'],$d['nombre'],$d['nombre_cientifico'],$d['descripcion'],$d['habitat'],$d['imagen'],$id]);
    }
}
