<?php
namespace App\Controllers;

use App\Services\ProductService;
use App\Core\ResponseFormatter;
use App\Core\Middleware\RoleMiddleware;
use App\Models\User;

class ProductController extends BaseController
{
    // Services used in this controller
    private ProductService $productService;
    private RoleMiddleware $roleMiddleware;

    public function __construct(ProductService $productService, RoleMiddleware $roleMiddleware)
    {
        $this->productService = $productService; // handle product operations
        $this->roleMiddleware = $roleMiddleware; // check user roles
    }

    // Create a new product (only admin/manager can do)
    public function create(User $authUser): void
    {
        $this->roleMiddleware->handle($authUser, ['admin', 'manager']); // access check
        $data = $this->getJsonInput(); // get request data
        if (!$this->validateRequired($data, ['name','price'])) return; // check required fields

        try {
            $product = $this->productService->createProduct($data); // call service to create product
            ResponseFormatter::success($product->toArray(), 'Product created successfully', 201);
        } catch (\Exception $e) {
            ResponseFormatter::error($e->getMessage(), 500);
        }
    }

    // Get all products
    public function getAll(User $authUser): void
    {
        $products = $this->productService->getAllProducts(); // call service to get all products
        ResponseFormatter::success($products, 'Products retrieved successfully', 200);
    }

    // Get product by ID
    public function getById(int $id, User $authUser): void
    {
        $product = $this->productService->getProductById($id); // call service to get product
        if (!$product) { ResponseFormatter::error('Product not found', 404); return; }

        ResponseFormatter::success($product->toArray(), 'Product retrieved successfully', 200);
    }

    // Update existing product (only admin/manager can do)
    public function update(int $id, User $authUser): void
    {
        $this->roleMiddleware->handle($authUser, ['admin', 'manager']); // access check
        $data = $this->getJsonInput(); // get input data

        try {
            $product = $this->productService->updateProduct($id, $data); // call service to update product
            ResponseFormatter::success($product->toArray(), 'Product updated successfully', 200);
        } catch (\Exception $e) {
            ResponseFormatter::error($e->getMessage(), 500);
        }
    }

    // Delete product (only admin can do)
    public function delete(int $id, User $authUser): void
    {
        $this->roleMiddleware->handle($authUser, ['admin']); // only admin allowed
        try {
            $this->productService->deleteProduct($id); // call service to delete
            ResponseFormatter::success([], 'Product deleted successfully', 200);
        } catch (\Exception $e) {
            ResponseFormatter::error($e->getMessage(), 500);
        }
    }
}

/*
Summary:

ProductController handles all product-related requests like creating, reading, updating, and deleting products.
It uses ProductService for the business logic and RoleMiddleware to check if the user has permission.

- `create()`: adds a new product, only for admin/manager.
- `getAll()`: lists all products, open to any authenticated user.
- `getById()`: retrieves a specific product by ID.
- `update()`: updates product details, only for admin/manager.
- `delete()`: deletes a product, only for admin.

OOP & SOLID principles used:
- **Abstraction:** extends BaseController to reuse input/validation methods.
- **Dependency Injection (DI):** ProductService and RoleMiddleware injected via constructor.
- **Single Responsibility Principle (SRP):** controller handles requests and responses; service handles product logic.
- **Encapsulation:** input checks and role checks are handled inside controller methods.
- **Separation of Concerns:** controller focuses on HTTP and access, service handles actual product operations.
- **Reusability:** ProductService and RoleMiddleware can be reused in other controllers.

This structure keeps the controller simple, organized, and easy to maintain.
*/
