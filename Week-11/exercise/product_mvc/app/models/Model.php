<?php

abstract class Model
{
    protected PDO $db;
    protected string $table;

    public function __construct()
    {
        require_once __DIR__ . '/../../../config/database.php';
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table}");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE id = :id"
        );
        $stmt->execute(['id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table} (name, price)
             VALUES (:name, :price)"
        );

        return $stmt->execute([
            'name' => $data['name'],
            'price' => $data['price']
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE {$this->table}
             SET name = :name, price = :price
             WHERE id = :id"
        );

        return $stmt->execute([
            'name' => $data['name'],
            'price' => $data['price'],
            'id' => $id
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM {$this->table} WHERE id = :id"
        );

        return $stmt->execute(['id' => $id]);
    }

    abstract public function validate(array $data): array;
}
