<?php
namespace App\Repositories;

use App\Models\Product;
use PDO;

class ProductRepository implements \App\Repositories\Interfaces\ProductRepositoryInterface
{
    private PDO $pdo; // Holds the database connection
    private string $table = 'products'; // Table name for products

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo; // Store the PDO connection
    }

    // Save a new product into the database
    public function save(Product $product): bool
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO {$this->table} (name, sku, description, price, stock, created_at, updated_at)
             VALUES (:name, :sku, :description, :price, :stock, NOW(), NOW())"
        );

        $executed = $stmt->execute([
            ':name' => $product->getName(),
            ':sku' => $product->getSku(),
            ':description' => $product->getDescription() ?? '',
            ':price' => $product->getPrice(),
            ':stock' => $product->getStock(),
        ]);

        if ($executed) {
            // Set the newly created product ID back to the model
            $product->setId((int)$this->pdo->lastInsertId());
        }

        return $executed;
    }

    // Find a product using its ID
    public function findById(int $id): ?Product
    {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id = :id AND deleted_at IS NULL");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? Product::fromArray($row) : null;
    }

    // Find a product using its SKU number
    public function findBySku(string $sku): ?Product
    {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE sku = :sku AND deleted_at IS NULL LIMIT 1");
        $stmt->execute([':sku' => $sku]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? Product::fromArray($row) : null;
    }

    // Get all products that are not deleted
    public function getAll(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM {$this->table} WHERE deleted_at IS NULL");
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => Product::fromArray($row), $results);
    }

    // Update an existing product
    public function update(Product $product): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE {$this->table}
             SET name = :name, sku = :sku, description = :description, price = :price, stock = :stock, updated_at = NOW()
             WHERE id = :id AND deleted_at IS NULL"
        );

        return $stmt->execute([
            ':id' => $product->getId(),
            ':name' => $product->getName(),
            ':sku' => $product->getSku(),
            ':description' => $product->getDescription() ?? '',
            ':price' => $product->getPrice(),
            ':stock' => $product->getStock(),
        ]);
    }

    // Soft delete a product (mark it as deleted but do not remove it completely)
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("UPDATE {$this->table} SET deleted_at = NOW() WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}

/*

WHAT THIS CLASS DOES
- This class handles all database work for products.
- It can add products, find them, update them, list them, and soft-delete them.
- It uses a "soft delete" method, meaning the product is not removed but marked as deleted.

HOW IT WORKS
- Uses PDO to run SQL queries.
- Converts database rows into Product model objects.
- When inserting a new product, the new ID from the database is saved back into the model.
- Ensures only products that are not deleted (deleted_at IS NULL) are shown.

OOP & SOLID PRINCIPLES USED
1. **Single Responsibility**
   - This class is responsible only for product-related database actions.

2. **Dependency Injection**
   - PDO is passed into the constructor, making testing easier.

3. **Abstraction**
   - It follows the ProductRepositoryInterface, ensuring a fixed contract for methods.

4. **Open/Closed**
   - You can extend or add new repository methods without changing current ones.

OVERALL
This repository keeps all product database logic clean, separate, and easy to manage.  
It follows simple OOP practices that make the whole system more organized and stable.
*/
