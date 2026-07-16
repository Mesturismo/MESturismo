<?php
require_once BASE_PATH . '/models/Model.php';

class Hotel extends Model {
    protected string $table = 'hoteles';

    public function findAll(int $municipio_id = 0): array {
        $sql = "SELECT h.*, m.nombre AS municipio FROM hoteles h
                JOIN municipios m ON h.municipio_id = m.id
                WHERE h.activo = 1";
        if ($municipio_id > 0) $sql .= " AND h.municipio_id = $municipio_id";
        $sql .= " ORDER BY h.calificacion DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function findAllAdmin(): array {
        return $this->db->query(
            "SELECT h.*, m.nombre AS municipio FROM hoteles h
             JOIN municipios m ON h.municipio_id = m.id ORDER BY h.id DESC"
        )->fetchAll();
    }

    public function create(array $d): int {
        $stmt = $this->db->prepare(
            "INSERT INTO hoteles (municipio_id,nombre,descripcion,direccion,telefono,precio_desde,imagen,calificacion)
             VALUES (?,?,?,?,?,?,?,?)"
        );
        $stmt->execute([$d['municipio_id'],$d['nombre'],$d['descripcion'],$d['direccion'],$d['telefono'],$d['precio_desde'],$d['imagen'],$d['calificacion']]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $d): void {
        $stmt = $this->db->prepare(
            "UPDATE hoteles SET municipio_id=?,nombre=?,descripcion=?,direccion=?,telefono=?,precio_desde=?,imagen=?,calificacion=? WHERE id=?"
        );
        $stmt->execute([$d['municipio_id'],$d['nombre'],$d['descripcion'],$d['direccion'],$d['telefono'],$d['precio_desde'],$d['imagen'],$d['calificacion'],$id]);
    }
}
