<?php
namespace App\Services;

use App\Repositories\Interfaces\InventoryRepositoryInterface;
use App\Models\InventoryMovement;
use App\Models\User;
use Exception;

class InventoryService
{
    private InventoryRepositoryInterface $inventoryRepo;

    public function __construct(InventoryRepositoryInterface $inventoryRepo)
    {
        // Save the inventory repository so we can use it to manage stock
        $this->inventoryRepo = $inventoryRepo;
    }

    public function stockIn(array $data, User $user): InventoryMovement
    {
        // Only Admin or Manager can add stock
        if (!in_array($user->getRole(), [User::ROLE_ADMIN, User::ROLE_MANAGER])) {
            throw new Exception("Unauthorized: Only Admin or Manager can add stock.");
        }

        $productId = $data['product_id'] ?? null;
        $quantity = $data['quantity'] ?? null;

        // Product ID and quantity must be valid
        if (!$productId || !$quantity || $quantity <= 0) {
            throw new Exception("Product ID and positive quantity are required");
        }

        // Create a new inventory movement for stock-in
        $movement = new InventoryMovement(null, $productId, $quantity, 'IN', $user->getId());

        try {
            $this->inventoryRepo->beginTransaction(); // start transaction

            if (!$this->inventoryRepo->save($movement)) {
                throw new Exception("Failed to record stock-in movement");
            }

            $currentStock = $this->inventoryRepo->getCurrentStock($productId);
            if (!$this->inventoryRepo->updateProductStock($productId, $currentStock + $quantity)) {
                throw new Exception("Failed to update product stock");
            }

            $this->inventoryRepo->commit(); // commit transaction

            $this->logAction("Stock IN: product {$productId}, qty {$quantity}, by user {$user->getId()}");
        } catch (\Exception $e) {
            $this->inventoryRepo->rollback(); // undo changes on error
            throw $e;
        }

        return $movement;
    }

    public function stockOut(array $data, User $user): InventoryMovement
    {
        // Only Admin or Manager can remove stock
        if (!in_array($user->getRole(), [User::ROLE_ADMIN, User::ROLE_MANAGER])) {
            throw new Exception("Unauthorized: Only Admin or Manager can remove stock.");
        }

        $productId = $data['product_id'] ?? null;
        $quantity = $data['quantity'] ?? null;

        // Product ID and quantity must be valid
        if (!$productId || !$quantity || $quantity <= 0) {
            throw new Exception("Product ID and positive quantity are required");
        }

        $currentStock = $this->inventoryRepo->getCurrentStock($productId);
        if ($currentStock < $quantity) {
            throw new Exception("Insufficient stock");
        }

        // Create a new inventory movement for stock-out
        $movement = new InventoryMovement(null, $productId, $quantity, 'OUT', $user->getId());

        try {
            $this->inventoryRepo->beginTransaction(); // start transaction

            if (!$this->inventoryRepo->save($movement)) {
                throw new Exception("Failed to record stock-out movement");
            }

            if (!$this->inventoryRepo->updateProductStock($productId, $currentStock - $quantity)) {
                throw new Exception("Failed to update product stock");
            }

            $this->inventoryRepo->commit(); // commit transaction

            $this->logAction("Stock OUT: product {$productId}, qty {$quantity}, by user {$user->getId()}");
        } catch (\Exception $e) {
            $this->inventoryRepo->rollback(); // undo changes on error
            throw $e;
        }

        return $movement;
    }

    public function getAllMovements(): array
    {
        // Return all inventory movements
        return $this->inventoryRepo->getAll();
    }

    private function logAction(string $message): void
    {
        // Optional: can be used for logging actions
    }
}

/*

This service manages adding and removing stock in the inventory.

HOW IT WORKS:
- stockIn(): Adds stock to a product. Only Admin or Manager can do this. Creates a movement record, updates stock, uses transaction to avoid errors.
- stockOut(): Removes stock from a product. Only Admin or Manager can do this. Checks if enough stock exists, creates a movement record, updates stock, uses transaction.
- getAllMovements(): Returns all stock movements.

OOP & SOLID PRINCIPLES USED:
- Single Responsibility: Handles only inventory stock logic.
- Dependency Injection: Repository is passed to constructor.
- Interface Segregation: Uses repository interface to decouple code.
- Encapsulation: Stock logic is safely handled inside service.
- Open/Closed: Can add new inventory methods without changing existing ones.

Overall, this keeps inventory operations clean, safe, and easy to maintain, using clear transactions and role checks.
*/
