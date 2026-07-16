<?php
require_once BASE_PATH . '/models/Model.php';

class Restaurante extends Model {
    protected string $table = 'restaurantes';

    public function findAll(int $municipio_id = 0): array {
        $sql = "SELECT r.*, m.nombre AS municipio FROM restaurantes r
                JOIN municipios m ON r.municipio_id = m.id
                WHERE r.activo = 1";
        if ($municipio_id > 0) $sql .= " AND r.municipio_id = $municipio_id";
        $sql .= " ORDER BY r.calificacion DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function findAllAdmin(): array {
        return $this->db->query(
            "SELECT r.*, m.nombre AS municipio FROM restaurantes r
             JOIN municipios m ON r.municipio_id = m.id ORDER BY r.id DESC"
        )->fetchAll();
    }

    public function create(array $d): int {
        $stmt = $this->db->prepare(
            "INSERT INTO restaurantes (municipio_id,nombre,descripcion,tipo_cocina,direccion,telefono,imagen,calificacion)
             VALUES (?,?,?,?,?,?,?,?)"
        );
        $stmt->execute([$d['municipio_id'],$d['nombre'],$d['descripcion'],$d['tipo_cocina'],$d['direccion'],$d['telefono'],$d['imagen'],$d['calificacion']]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $d): void {
        $stmt = $this->db->prepare(
            "UPDATE restaurantes SET municipio_id=?,nombre=?,descripcion=?,tipo_cocina=?,direccion=?,telefono=?,imagen=?,calificacion=? WHERE id=?"
        );
        $stmt->execute([$d['municipio_id'],$d['nombre'],$d['descripcion'],$d['tipo_cocina'],$d['direccion'],$d['telefono'],$d['imagen'],$d['calificacion'],$id]);
    }
}
