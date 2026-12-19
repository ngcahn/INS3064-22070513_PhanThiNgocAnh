<?php

require_once __DIR__ . '/../../config/database.php';

class CategoryModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function getAll(): array
    {
        $sql = "
            SELECT c.*, COUNT(p.id) AS product_count
            FROM categories c
            LEFT JOIN products p ON c.id = p.category_id
            GROUP BY c.id
            ORDER BY c.name
        ";

        return $this->db->query($sql)->fetchAll();
    }

    public function getById(int $id): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM categories WHERE id = :id"
        );

        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO categories (name, description)
            VALUES (:name, :description)
        ");

        return $stmt->execute([
            'name' => trim($data['name']),
            'description' => trim($data['description'] ?? '')
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("
            UPDATE categories
            SET name = :name, description = :description
            WHERE id = :id
        ");

        return $stmt->execute([
            'name' => trim($data['name']),
            'description' => trim($data['description'] ?? ''),
            'id' => $id
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM categories WHERE id = :id"
        );

        return $stmt->execute(['id' => $id]);
    }
}
