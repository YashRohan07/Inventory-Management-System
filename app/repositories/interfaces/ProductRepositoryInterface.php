<?php
declare(strict_types=1);
namespace App\Repositories\Interfaces;

use App\Models\Product;

interface ProductRepositoryInterface
{
    // Save a new product into storage
    public function save(Product $product): bool;

    // Update an existing product
    public function update(Product $product): bool;

    // Delete a product by its ID
    public function delete(int $id): bool;

    // Find a product using its ID
    public function findById(int $id): ?Product;

    // Get all products
    public function getAll(): array;

    // Find a product by its SKU code
    public function findBySku(string $sku): ?Product;
}

/*

This interface lists all the actions related to products. It tells what any product storage class must be able to do. It does not care about how the work is done (database, file, etc.), only what must be available.

HOW IT WORKS
------------
- The interface defines basic tasks like adding, updating, deleting, or finding products.
- Any class that implements this interface must follow all these method rules.
- This helps keep the system organized because all product-related operations follow the same structure.

OOP & SOLID PRINCIPLES USED
----------------------------
1. **Interface Segregation Principle (ISP)**: The interface contains only product-related actions, nothing extra.
2. **Dependency Inversion Principle (DIP)**: Other parts of the system depend on this interface, not on the actual database class.
3. **Abstraction**: The interface hides the real storage details and shows only required actions.
4. **Loose Coupling**: Since code depends on the interface, we can change the database layer easily without breaking the system.

Overall, this interface makes the system cleaner, easier to test, and easier to change.
*/