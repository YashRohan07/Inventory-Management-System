<?php
declare(strict_types=1);
namespace App\Repositories\Interfaces;

use App\Models\InventoryMovement;

interface InventoryRepositoryInterface
{
    // Save a new movement record in storage
    public function save(InventoryMovement $movement): bool;

    // Find one movement by its id
    public function findById(int $id): ?InventoryMovement;

    // Get a list of all movement records
    public function getAll(): array;

    // Get the current stock amount for one product
    public function getCurrentStock(int $productId): int;

    // Update stock number for one product
    public function updateProductStock(int $productId, int $newStock): bool;

    // Start a transaction to keep actions safe
    public function beginTransaction(): void;

    // Finish a transaction and save changes
    public function commit(): void;

    // Undo a transaction if something goes wrong
    public function rollback(): void;
}

/*
Summary:
This interface defines the main rules for working with inventory data. It shows what any class must do if it wants to handle inventory movements and product stock.

How it works:
- All methods listed here must be implemented by any class using this interface.
- It separates "what should be done" from "how it is done".
- It covers saving movement records, reading them, getting stock, updating stock, and handling transactions.

OOP and SOLID topics used:
- Interface: helps force a clear contract for inventory handling.
- Abstraction: hides details of how data is stored.
- SRP (Single Responsibility): this interface focuses only on inventory data rules.
- DIP (Dependency Inversion): the system depends on this interface, not on concrete classes.
*/