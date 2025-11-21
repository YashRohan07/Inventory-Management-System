<?php
declare(strict_types=1);

namespace App\Repositories\Interfaces;

use App\Models\Supplier;

interface SupplierRepositoryInterface
{
    // Save a new supplier record
    public function save(Supplier $supplier): bool;

    // Update an existing supplier record
    public function update(Supplier $supplier): bool;

    // Remove a supplier by ID
    public function delete(int $id): bool;

    // Get one supplier by ID
    public function findById(int $id): ?Supplier;

    // Get all suppliers
    public function getAll(): array;

    // Find a supplier by email
    public function findByEmail(string $email): ?Supplier;
}

/*

This interface lists all the actions needed to work with suppliers in the system. It does not do the work itself, it only tells what methods must exist. Any class that implements this interface must follow these method rules.

How It Works:
- "save" adds a new supplier.
- "update" changes supplier information.
- "delete" removes a supplier by its ID.
- "findById" returns one supplier.
- "getAll" returns every supplier.
- "findByEmail" searches by email.

OOP & SOLID Principles Used:
- **Interface Segregation**: Only supplier-related actions are here.
- **Dependency Inversion**: Code depends on this interface, not the real database class.
- **Abstraction**: This defines "what" must be done, not "how".

This makes the system cleaner, easier to test, and easy to change without breaking other parts.
*/