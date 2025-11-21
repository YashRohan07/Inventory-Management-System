<?php
namespace App\Services;

use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Models\Product;
use Exception;

class ProductService
{
    private ProductRepositoryInterface $productRepo;

    public function __construct(ProductRepositoryInterface $productRepo)
    {
        // Save the product repository for database operations
        $this->productRepo = $productRepo;
    }

    public function createProduct(array $data): Product
    {
        // Prepare product data from input
        $name = trim($data['name'] ?? '');
        $sku = trim($data['sku'] ?? bin2hex(random_bytes(4))); // generate SKU if not provided
        $price = floatval($data['price'] ?? 0);
        $stock = intval($data['stock'] ?? 0);
        $description = trim($data['description'] ?? '');

        // Check if SKU already exists
        if ($this->productRepo->findBySku($sku)) {
            throw new Exception("SKU already exists", 400);
        }

        // Create a new Product object
        $product = new Product(null, $name, $sku, $price, $stock, $description);

        // Save product to database
        if (!$this->productRepo->save($product)) {
            throw new Exception("Failed to create product");
        }

        $this->logAction("Product created: {$name}, SKU: {$sku}");

        return $product;
    }

    public function getAllProducts(): array
    {
        // Get all products from database
        return $this->productRepo->getAll();
    }

    public function getProductById(int $id): ?Product
    {
        // Find a product by its ID
        return $this->productRepo->findById($id);
    }

    public function updateProduct(int $id, array $data): Product
    {
        // Find existing product
        $product = $this->productRepo->findById($id);
        if (!$product) throw new Exception("Product not found");

        // Update fields if provided
        foreach (['name', 'sku', 'price', 'stock', 'description'] as $field) {
            if (!isset($data[$field])) continue;

            $value = $data[$field];
            if ($field === 'price') $value = floatval($value);
            if ($field === 'stock') $value = intval($value);

            // Check SKU uniqueness
            if ($field === 'sku' && $this->productRepo->findBySku($value) && $product->getSku() !== $value) {
                throw new Exception("SKU already exists", 400);
            }

            $setter = 'set' . ucfirst($field);
            if (method_exists($product, $setter)) $product->$setter($value);
        }

        // Save updated product
        if (!$this->productRepo->update($product)) {
            throw new Exception("Failed to update product");
        }

        $this->logAction("Product updated: ID {$id}");

        return $product;
    }

    public function deleteProduct(int $id): void
    {
        // Delete product by ID
        if (!$this->productRepo->delete($id)) {
            throw new Exception("Failed to delete product");
        }

        $this->logAction("Product deleted: ID {$id}");
    }

    private function logAction(string $message): void
    {
        // Optional logging of actions
    }
}

/*

This service manages products in the system.

HOW IT WORKS:
- createProduct(): Adds a new product. Checks SKU uniqueness, saves product to DB.
- getAllProducts(): Returns all products from the DB.
- getProductById(): Finds a product using its ID.
- updateProduct(): Updates existing product fields if provided. Checks SKU uniqueness before update.
- deleteProduct(): Deletes product by ID.
- logAction(): Optional logging for auditing actions.

OOP & SOLID PRINCIPLES USED:
- Single Responsibility: Service only handles product logic.
- Dependency Injection: Repository passed into constructor for flexibility and testing.
- Interface Segregation: Uses ProductRepositoryInterface to avoid depending on extra methods.
- Encapsulation: Product handling logic is kept inside the service.
- Open/Closed: New product operations can be added without changing existing methods.

Overall, this class keeps product operations clean, safe, and easy to maintain.
*/
