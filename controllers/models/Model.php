<?php
/**
 * Modelo base para acceso a datos
 */
abstract class Model {
    protected PDO $db;
    protected string $table;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function findAll(int $municipio_id = 0): array {
        if ($municipio_id > 0) {
            $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE municipio_id = ? AND activo = 1 ORDER BY id DESC");
            $stmt->execute([$municipio_id]);
        } else {
            $stmt = $this->db->query("SELECT * FROM {$this->table} WHERE activo = 1 ORDER BY id DESC");
        }
        return $stmt->fetchAll();
    }

    public function findAllAdmin(): array {
        return $this->db->query("SELECT * FROM {$this->table} ORDER BY id DESC")->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function toggleActivo(int $id): bool {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET activo = NOT activo WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function count(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn();
    }
}
