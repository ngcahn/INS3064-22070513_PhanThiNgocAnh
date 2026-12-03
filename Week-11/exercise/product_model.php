
<?php

class Product
{
    private int $id;
    private string $name;
    private float $price;
    private int $stock;

    public function __construct(
        int $id,
        string $name,
        float $price,
        int $stock
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->price = $price;
        $this->stock = $stock;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getStock(): int
    {
        return $this->stock;
    }

    public function getTotalValue(): float
    {
        return $this->price * $this->stock;
    }

    public function displayInfo(): string
    {
        return "Product: {$this->name}, Price: {$this->price}, Stock: {$this->stock}";
    }
}

$product = new Product(1, "Laptop", 15000000, 5);

echo $product->displayInfo() . "<br>";
echo "Total value: " . number_format($product->getTotalValue()) . " VND";
