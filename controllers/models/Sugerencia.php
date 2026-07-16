<?php
class Sugerencia {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function findAll(): array {
        return $this->db->query(
            "SELECT s.*, m.nombre AS municipio FROM sugerencias s
             LEFT JOIN municipios m ON s.municipio_id = m.id
             ORDER BY s.created_at DESC"
        )->fetchAll();
    }

    public function findPendientes(): array {
        return $this->db->query(
            "SELECT s.*, m.nombre AS municipio FROM sugerencias s
             LEFT JOIN municipios m ON s.municipio_id = m.id
             WHERE s.estado = 'pendiente' ORDER BY s.created_at DESC"
        )->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare(
            "SELECT s.*, m.nombre AS municipio FROM sugerencias s
             LEFT JOIN municipios m ON s.municipio_id = m.id WHERE s.id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $d): int {
        $stmt = $this->db->prepare(
            "INSERT INTO sugerencias (usuario_id,nombre,email,tipo,municipio_id,titulo,descripcion)
             VALUES (?,?,?,?,?,?,?)"
        );
        $stmt->execute([$d['usuario_id'],$d['nombre'],$d['email'],$d['tipo'],$d['municipio_id'],$d['titulo'],$d['descripcion']]);
        return (int)$this->db->lastInsertId();
    }

    public function responder(int $id, string $estado, string $respuesta): void {
        $stmt = $this->db->prepare(
            "UPDATE sugerencias SET estado=?, respuesta=? WHERE id=?"
        );
        $stmt->execute([$estado, $respuesta, $id]);
    }

    public function count(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM sugerencias")->fetchColumn();
    }

    public function countPendientes(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM sugerencias WHERE estado='pendiente'")->fetchColumn();
    }

    public function delete(int $id): void {
        $this->db->prepare("DELETE FROM sugerencias WHERE id=?")->execute([$id]);
    }
}
