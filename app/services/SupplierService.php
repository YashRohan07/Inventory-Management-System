<?php
namespace App\Services;

use App\Repositories\SupplierRepository;
use App\Models\Supplier;

class SupplierService
{
    private SupplierRepository $supplierRepo;

    public function __construct(SupplierRepository $supplierRepo)
    {
        // Save the repository to use later for database actions
        $this->supplierRepo = $supplierRepo;
    }

    public function createSupplier(string $name, string $email, string $contact): Supplier
    {
        // Make a new Supplier object
        $supplier = new Supplier(
            id: null,
            name: $name,
            email: $email,
            contact: $contact
        );

        // Save supplier to database
        $this->supplierRepo->save($supplier);

        return $supplier;
    }

    public function getAllSuppliers(): array
    {
        // Get all suppliers from database
        return $this->supplierRepo->getAll();
    }

    public function getSupplierById(int $id): ?Supplier
    {
        // Find supplier by ID
        return $this->supplierRepo->findById($id);
    }

    public function updateSupplier(Supplier $supplier): bool
    {
        // Update supplier info in database
        return $this->supplierRepo->update($supplier);
    }

    public function deleteSupplier(int $id): bool
    {
        // Remove supplier from database
        return $this->supplierRepo->delete($id);
    }
}

/*

This service handles all supplier-related actions.

HOW IT WORKS (SIMPLE WORDS):
- createSupplier(): Creates a new supplier and saves it in the database.
- getAllSuppliers(): Returns a list of all suppliers.
- getSupplierById(): Finds a supplier by its ID.
- updateSupplier(): Updates the supplier information.
- deleteSupplier(): Deletes a supplier from the database.

OOP & SOLID PRINCIPLES USED:
- Single Responsibility: Only deals with supplier logic.
- Dependency Injection: SupplierRepository is passed to constructor for flexibility.
- Encapsulation: Keeps the supplier logic inside this service.
- Open/Closed: New supplier actions can be added without changing existing code.

This class keeps supplier management simple, organized, and easy to maintain.
*/
