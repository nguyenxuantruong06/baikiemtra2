<?php
class Order {
    public function __construct(private PDO $db) {}

    public function create(string $customerName, float $total): int {
        $stmt = $this->db->prepare(
            "INSERT INTO orders (customer_name, total_amount) VALUES (?, ?)"
        );
        $stmt->execute([$customerName, $total]);
        return (int)$this->db->lastInsertId();
    }
}
