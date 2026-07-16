<?php
class Usuario {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function findByEmail(string $email): ?array {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $nombre, string $email, string $password): int {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare(
            "INSERT INTO usuarios (nombre, email, password, rol) VALUES (?, ?, ?, 'usuario')"
        );
        $stmt->execute([$nombre, $email, $hash]);
        return (int)$this->db->lastInsertId();
    }

    public function findAll(): array {
        return $this->db->query("SELECT id,nombre,email,rol,activo,created_at FROM usuarios ORDER BY id DESC")->fetchAll();
    }

    public function toggleActivo(int $id): void {
        $this->db->prepare("UPDATE usuarios SET activo = NOT activo WHERE id = ?")->execute([$id]);
    }

    public function changeRol(int $id, string $rol): void {
        $stmt = $this->db->prepare("UPDATE usuarios SET rol = ? WHERE id = ?");
        $stmt->execute([$rol, $id]);
    }

    public function count(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();
    }

    public function delete(int $id): void {
        $this->db->prepare("DELETE FROM usuarios WHERE id = ?")->execute([$id]);
    }
}
