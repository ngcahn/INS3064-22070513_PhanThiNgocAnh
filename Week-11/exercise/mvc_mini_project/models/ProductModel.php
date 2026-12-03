
<?php

require_once __DIR__ . '/Model.php';

class ProductModel extends Model
{
    protected string $table = 'products';

    public function getProductsByPrice(float $minPrice): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE price >= :price"
        );

        $stmt->execute(['price' => $minPrice]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function search(string $keyword): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table}
             WHERE name LIKE :keyword"
        );

        $stmt->execute([
            'keyword' => '%' . $keyword . '%'
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
