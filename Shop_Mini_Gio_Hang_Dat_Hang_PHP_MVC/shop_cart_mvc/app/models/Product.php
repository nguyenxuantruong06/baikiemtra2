<?php
class Product {
    public function __construct(private PDO $db) {}

    public function all(): array {
        return $this->db->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
    }

    public function find(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }
}
