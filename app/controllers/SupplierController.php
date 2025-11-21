<?php
namespace App\Controllers;

use App\Services\SupplierService;
use App\Core\ResponseFormatter;
use App\Core\Middleware\RoleMiddleware;
use App\Models\Supplier;

class SupplierController extends BaseController
{
    // Services used in this controller
    private SupplierService $supplierService;
    private RoleMiddleware $roleMiddleware;

    // Roles for easy access control
    private const READ_ROLES = [
        Supplier::ROLE_ADMIN,
        Supplier::ROLE_MANAGER,
        Supplier::ROLE_STAFF
    ];

    private const WRITE_ROLES = [
        Supplier::ROLE_ADMIN,
        Supplier::ROLE_MANAGER
    ];

    private const DELETE_ROLES = [
        Supplier::ROLE_ADMIN
    ];

    public function __construct(SupplierService $supplierService, RoleMiddleware $roleMiddleware)
    {
        $this->supplierService = $supplierService; // handle supplier operations
        $this->roleMiddleware = $roleMiddleware;   // check user roles
    }

    // Add a new supplier (only admin/manager)
    public function create($authUser): void
    {
        $this->roleMiddleware->handle($authUser, self::WRITE_ROLES); // check access
        $data = $this->getJsonInput(); // get request data

        if (!$this->validateRequired($data, ['name', 'email', 'contact'])) return; // required fields check

        try {
            $supplier = $this->supplierService->createSupplier(
                $data['name'],
                $data['email'],
                $data['contact']
            );

            ResponseFormatter::success($supplier->toArray(), 'Supplier created successfully', 201);
        } catch (\Exception $e) {
            ResponseFormatter::error('Failed to create supplier: ' . $e->getMessage(), 500);
        }
    }

    // Get all suppliers
    public function getAll($authUser): void
    {
        $this->roleMiddleware->handle($authUser, self::READ_ROLES); // check access

        try {
            $suppliers = $this->supplierService->getAllSuppliers(); // fetch suppliers from service
            $out = array_map(fn($s) => $s->toArray(), $suppliers); // convert to arrays
            ResponseFormatter::success($out, 'Suppliers retrieved successfully', 200);
        } catch (\Exception $e) {
            ResponseFormatter::error('Failed to fetch suppliers: ' . $e->getMessage(), 500);
        }
    }

    // Get a single supplier by ID
    public function getById(int $supplier_id, $authUser): void
    {
        $this->roleMiddleware->handle($authUser, self::READ_ROLES); // check access

        $supplier = $this->supplierService->getSupplierById($supplier_id);
        if (!$supplier) {
            ResponseFormatter::error('Supplier not found', 404);
            return;
        }
        ResponseFormatter::success($supplier->toArray(), 'Supplier retrieved successfully', 200);
    }

    // Update supplier info (only admin/manager)
    public function update(int $supplier_id, $authUser): void
    {
        $this->roleMiddleware->handle($authUser, self::WRITE_ROLES); // check access

        $supplier = $this->supplierService->getSupplierById($supplier_id);
        if (!$supplier) {
            ResponseFormatter::error('Supplier not found', 404);
            return;
        }

        $data = $this->getJsonInput(); // get input data
        // Update only provided fields
        $supplier->setName($data['name'] ?? $supplier->getName());
        $supplier->setEmail($data['email'] ?? $supplier->getEmail());
        $supplier->setContact($data['contact'] ?? $supplier->getContact());
        $supplier->setUpdatedAt(new \DateTime());

        try {
            $this->supplierService->updateSupplier($supplier);
            ResponseFormatter::success($supplier->toArray(), 'Supplier updated successfully', 200);
        } catch (\Exception $e) {
            ResponseFormatter::error('Failed to update supplier: ' . $e->getMessage(), 500);
        }
    }

    // Delete a supplier (only admin)
    public function delete(int $supplier_id, $authUser): void
    {
        $this->roleMiddleware->handle($authUser, self::DELETE_ROLES); // check access

        $supplier = $this->supplierService->getSupplierById($supplier_id);
        if (!$supplier) {
            ResponseFormatter::error('Supplier not found', 404);
            return;
        }

        try {
            $this->supplierService->deleteSupplier($supplier_id);
            ResponseFormatter::success([], 'Supplier deleted successfully', 200);
        } catch (\Exception $e) {
            ResponseFormatter::error('Failed to delete supplier: ' . $e->getMessage(), 500);
        }
    }
}

/*
Summary:

SupplierController handles supplier management: creating, reading, updating, and deleting suppliers.
It uses SupplierService for the business logic and RoleMiddleware to enforce user permissions.

- `create()`: adds a new supplier (admin/manager only)
- `getAll()`: lists all suppliers
- `getById()`: retrieves a supplier by ID
- `update()`: updates supplier details (admin/manager only)
- `delete()`: deletes a supplier (admin only)

OOP & SOLID principles/topics used:
- **Abstraction:** extends BaseController for shared input/validation methods.
- **Dependency Injection (DI):** SupplierService and RoleMiddleware are injected via constructor.
- **Single Responsibility Principle (SRP):** controller handles HTTP requests/responses; service handles supplier logic.
- **Encapsulation:** input checks and role checks are done inside controller methods.
- **Separation of Concerns:** controller focuses on HTTP and access; service handles data operations.
- **Reusability:** SupplierService and RoleMiddleware can be reused in other controllers.
- **Constants for Roles:** helps maintain and reuse role definitions easily.

This design keeps the controller organized, secure, and easy to maintain.
*/
