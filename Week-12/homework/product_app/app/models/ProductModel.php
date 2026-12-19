<?php

require_once __DIR__ . '/../../config/database.php';

class ProductModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function getAll(
        string $search = '',
        int $categoryId = 0,
        int $page = 1,
        int $perPage = 10
    ): array {
        $offset = ($page - 1) * $perPage;

        $sql = "
            SELECT p.*, c.name AS category_name
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.name LIKE :search
        ";

        $params = [
            'search' => '%' . $search . '%'
        ];

        if ($categoryId > 0) {
            $sql .= " AND p.category_id = :category_id";
            $params['category_id'] = $categoryId;
        }

        $sql .= " ORDER BY p.created_at DESC
                  LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);

        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }

        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function countAll(
        string $search = '',
        int $categoryId = 0
    ): int {
        $sql = "
            SELECT COUNT(*)
            FROM products
            WHERE name LIKE :search
        ";

        $params = [
            'search' => '%' . $search . '%'
        ];

        if ($categoryId > 0) {
            $sql .= " AND category_id = :category_id";
            $params['category_id'] = $categoryId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    public function getById(int $id): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM products WHERE id = :id"
        );

        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO products
            (name, description, price, category_id, image)
            VALUES
            (:name, :description, :price, :category_id, :image)
        ");

        return $stmt->execute([
            'name' => trim($data['name']),
            'description' => trim($data['description'] ?? ''),
            'price' => $data['price'],
            'category_id' => $data['category_id'] ?: null,
            'image' => $data['image'] ?? null
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("
            UPDATE products
            SET name = :name,
                description = :description,
                price = :price,
                category_id = :category_id,
                image = :image
            WHERE id = :id
        ");

        return $stmt->execute([
            'name' => trim($data['name']),
            'description' => trim($data['description'] ?? ''),
            'price' => $data['price'],
            'category_id' => $data['category_id'] ?: null,
            'image' => $data['image'] ?? null,
            'id' => $id
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM products WHERE id = :id"
        );

        return $stmt->execute(['id' => $id]);
    }
}
