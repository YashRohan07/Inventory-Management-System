<?php
namespace App\Repositories;

use App\Models\InventoryMovement;
use PDO;

class InventoryRepository implements \App\Repositories\Interfaces\InventoryRepositoryInterface
{
    private PDO $pdo; // Database connection
    private string $table = 'inventory_movements'; // Table name

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo; // Store the database connection
    }

    // Start a database transaction
    public function beginTransaction(): void { $this->pdo->beginTransaction(); }

    // Finish the transaction and save changes
    public function commit(): void { $this->pdo->commit(); }

    // Undo changes if something fails
    public function rollback(): void { $this->pdo->rollBack(); }

    // Save a new inventory movement record
    public function save(InventoryMovement $movement): bool
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO {$this->table} (product_id, quantity, type, user_id, created_at)
            VALUES (:product_id, :quantity, :type, :user_id, NOW())
        ");

        $success = $stmt->execute([
            ':product_id' => $movement->getProductId(),
            ':quantity'   => $movement->getQuantity(),
            ':type'       => $movement->getType(),
            ':user_id'    => $movement->getUserId(),
        ]);

        if ($success) {
            // Save the ID created by the database back into the model
            $movement->setId((int)$this->pdo->lastInsertId());
        }

        return $success;
    }

    // Find one movement record by its ID
    public function findById(int $id): ?InventoryMovement
    {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? InventoryMovement::fromArray($row) : null;
    }

    // Get all movement records, newest first
    public function getAll(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM {$this->table} ORDER BY created_at DESC");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => InventoryMovement::fromArray($row), $rows);
    }

    // Calculate the current stock for a product by summing IN and OUT movements
    public function getCurrentStock(int $productId): int
    {
        $stmt = $this->pdo->prepare("
            SELECT COALESCE(
                SUM(CASE WHEN type = 'IN' THEN quantity ELSE -quantity END), 0
            )
            FROM {$this->table}
            WHERE product_id = :id
        ");
        $stmt->execute([':id' => $productId]);

        return (int)$stmt->fetchColumn();
    }

    // Update the stock value directly in the products table
    public function updateProductStock(int $productId, int $newStock): bool
    {
        $stmt = $this->pdo->prepare("
            UPDATE products 
            SET stock = :stock, updated_at = NOW()
            WHERE id = :id
        ");

        return $stmt->execute([
            ':stock' => $newStock,
            ':id'    => $productId
        ]);
    }
}

/*

WHAT THIS CLASS DOES
- This class talks to the database for inventory movements.
- It can save a new movement, find a movement, list all movements, and update product stock.
- It also calculates how much stock a product has by adding all "IN" and subtracting all "OUT" records.

HOW IT WORKS
- It uses PDO to run SQL queries.
- When saving a movement, it also sets the new ID from the database into the movement model.
- It uses helper methods like beginTransaction(), commit(), and rollback() for safe database changes.

OOP & SOLID PRINCIPLES USED
1. Single Responsibility:
   - This class handles only inventory-related database tasks.

2. Dependency Injection:
   - PDO is passed from outside, making the class easy to test and reuse.

3. Abstraction:
   - It implements an interface which defines all required methods clearly.

4. Open/Closed:
   - New features can be added without editing existing method logic.

OVERALL
This repository keeps all inventory database code in one place, makes the system cleaner, and follows good OOP practices using simple, easy-to-understand structure.
*/
