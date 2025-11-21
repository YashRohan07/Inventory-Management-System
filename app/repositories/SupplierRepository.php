<?php
namespace App\Repositories;

use App\Models\Supplier;
use PDO;
use App\Repositories\Interfaces\SupplierRepositoryInterface;

class SupplierRepository implements SupplierRepositoryInterface
{
    private PDO $pdo;
    private string $table = 'suppliers';

    public function __construct(PDO $pdo)
    {
        // Store the PDO connection so we can run queries
        $this->pdo = $pdo;
    }

    public function save(Supplier $supplier): bool
    {
        // Insert a new supplier into database
        $stmt = $this->pdo->prepare("
            INSERT INTO {$this->table} (name, email, contact, created_at, updated_at)
            VALUES (:name, :email, :contact, NOW(), NOW())
        ");

        $success = $stmt->execute([
            ':name'    => $supplier->getName(),
            ':email'   => $supplier->getEmail(),
            ':contact' => $supplier->getContact(),
        ]);

        // If saved, set the new auto ID back to the supplier object
        if ($success) {
            $supplier->setId((int)$this->pdo->lastInsertId());
        }

        return $success;
    }

    public function findById(int $id): ?Supplier
    {
        // Find a supplier by ID if it is not soft-deleted
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id = :id AND deleted_at IS NULL");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Convert row to Supplier model, or return null if not found
        return $row ? Supplier::fromArray($row) : null;
    }

    public function findByEmail(string $email): ?Supplier
    {
        // Find a supplier by email if it is active
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE email = :email AND deleted_at IS NULL LIMIT 1");
        $stmt->execute([':email' => $email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? Supplier::fromArray($row) : null;
    }

    public function getAll(): array
    {
        // Get all suppliers who are not soft-deleted
        $stmt = $this->pdo->query("SELECT * FROM {$this->table} WHERE deleted_at IS NULL");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Turn each row into a Supplier object
        return array_map(fn($row) => Supplier::fromArray($row), $rows);
    }

    public function update(Supplier $supplier): bool
    {
        // Update supplier info based on the given supplier object
        $stmt = $this->pdo->prepare("
            UPDATE {$this->table} 
            SET name = :name, email = :email, contact = :contact, updated_at = NOW()
            WHERE id = :id
        ");

        return $stmt->execute([
            ':id'      => $supplier->getId(),
            ':name'    => $supplier->getName(),
            ':email'   => $supplier->getEmail(),
            ':contact' => $supplier->getContact(),
        ]);
    }

    public function delete(int $id): bool
    {
        // Soft delete the supplier by setting deleted_at timestamp
        $stmt = $this->pdo->prepare("UPDATE {$this->table} SET deleted_at = NOW() WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}

/*
SUMMARY
--------
This class handles all database work for suppliers. It uses PDO to run SQL queries and follows the Repository pattern, which separates data logic from the rest of the application.

HOW IT WORKS (SIMPLE):
- save(): adds a new supplier
- findById(): gets a supplier by ID
- findByEmail(): gets a supplier by email
- getAll(): returns all active suppliers
- update(): changes supplier info
- delete(): soft deletes a supplier (marks it, but does not remove from database)

OOP & SOLID PRINCIPLES USED:
- Single Responsibility: this class only handles database operations
- Interface Segregation: it follows a specific interface for supplier data actions
- Dependency Injection: PDO is given through the constructor
- Encapsulation: all DB logic is kept inside this repository
- Clean Architecture idea: business logic stays separate from DB logic

Overall, this repository makes the system cleaner, easier to maintain, easy to test, and well-organized.
*/
