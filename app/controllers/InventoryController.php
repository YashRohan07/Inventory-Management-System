<?php
namespace App\Controllers;

use App\Services\InventoryService;
use App\Core\ResponseFormatter;
use App\Core\Middleware\RoleMiddleware;
use App\Models\User;

class InventoryController extends BaseController
{
    // Services used in this controller
    private InventoryService $inventoryService;
    private RoleMiddleware $roleMiddleware;

    public function __construct(InventoryService $inventoryService, RoleMiddleware $roleMiddleware)
    {
        $this->inventoryService = $inventoryService; // handle stock logic
        $this->roleMiddleware = $roleMiddleware;     // handle role-based access
    }

    // Check if product_id and quantity are present and quantity is positive
    private function validateStockInput(array $data): bool
    {
        if (empty($data['product_id']) || empty($data['quantity']) || $data['quantity'] <= 0) {
            ResponseFormatter::error("Invalid input: product_id and positive quantity required", 400);
            return false;
        }
        return true;
    }

    // Add stock to inventory
    public function stockIn(User $authUser): void
    {
        $this->roleMiddleware->handle($authUser, ['admin','manager']); // only admin/manager can add stock
        $data = $this->getJsonInput();
        if (!$this->validateStockInput($data)) return;

        try {
            $movement = $this->inventoryService->stockIn($data, $authUser); // call service to add stock
            ResponseFormatter::success($movement->toArray(), 'Stock added successfully', 200);
        } catch (\Exception $e) {
            ResponseFormatter::error($e->getMessage(), 500);
        }
    }

    // Remove stock from inventory
    public function stockOut(User $authUser): void
    {
        $this->roleMiddleware->handle($authUser, ['admin','manager']); // only admin/manager can remove stock
        $data = $this->getJsonInput();
        if (!$this->validateStockInput($data)) return;

        try {
            $movement = $this->inventoryService->stockOut($data, $authUser); // call service to remove stock
            ResponseFormatter::success($movement->toArray(), 'Stock removed successfully', 200);
        } catch (\Exception $e) {
            ResponseFormatter::error($e->getMessage(), 500);
        }
    }

    // Get all inventory movements
    public function getAllMovements(User $authUser): void
    {
        $this->roleMiddleware->handle($authUser, ['admin','manager','staff']); // all roles can view
        $movements = $this->inventoryService->getAllMovements();
        ResponseFormatter::success($movements, 'Inventory movements retrieved', 200);
    }
}

/*
Summary:

InventoryController handles inventory actions like adding stock, removing stock, and listing all movements. 
It uses InventoryService for business logic and RoleMiddleware to check user roles.

- `validateStockInput()`: ensures required fields are correct.
- `stockIn()`: adds stock if user is admin or manager.
- `stockOut()`: removes stock if user is admin or manager.
- `getAllMovements()`: lists all inventory movements for allowed roles.

OOP & SOLID principles/topics used:
- **Abstraction:** extends BaseController to reuse common input/validation logic.
- **Dependency Injection (DI):** services and middleware are injected via constructor.
- **Single Responsibility Principle (SRP):** controller handles HTTP input/output, service handles business logic.
- **Encapsulation:** input validation and role checks are kept inside the controller.
- **Reusability:** RoleMiddleware and InventoryService can be reused in other controllers.
- **Separation of Concerns:** controller focuses on request/response, service focuses on inventory operations.

This design keeps controllers clean, safe, and easy to maintain.
*/
