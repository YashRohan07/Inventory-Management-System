<?php
namespace App\Models;

class Product implements \JsonSerializable
{
    private ?int $id;              // product ID
    private string $name;           // product name
    private string $sku;            // product SKU/code
    private float $price;           // price of product
    private int $stock;             // current stock quantity
    private ?string $description;   // optional product description
    private \DateTime $created_at;  // when product was created
    private \DateTime $updated_at;  // last update time

    public function __construct(
        ?int $id,
        string $name,
        string $sku,
        float $price,
        int $stock = 0,
        ?string $description = null,
        ?\DateTime $created_at = null,
        ?\DateTime $updated_at = null
    ) {
        $this->setName($name);          // set and trim name
        $this->setSku($sku);            // set and trim SKU
        $this->setPrice($price);        // set and validate price
        $this->setStock($stock);        // set and validate stock
        $this->description = $description ? trim($description) : null;
        $this->id = $id;
        $this->created_at = $created_at ?? new \DateTime();
        $this->updated_at = $updated_at ?? new \DateTime();
    }

    // FACTORY METHOD 
    // create product object from array or DB row
    public static function fromArray(array $row): self
    {
        return new self(
            $row['id'] ?? null,
            $row['name'] ?? '',
            $row['sku'] ?? '',
            floatval($row['price'] ?? 0),
            intval($row['stock'] ?? 0),
            $row['description'] ?? null,
            isset($row['created_at']) ? new \DateTime($row['created_at']) : null,
            isset($row['updated_at']) ? new \DateTime($row['updated_at']) : null
        );
    }

    // SETTERS 
    public function setId(int $id): void { $this->id = $id; }
    public function setName(string $name): void { $this->name = trim($name); }
    public function setSku(string $sku): void { $this->sku = trim($sku); }
    public function setPrice(float $price): void {
        if ($price < 0) throw new \InvalidArgumentException("Price cannot be negative.");
        $this->price = $price;
    }
    public function setStock(int $stock): void {
        if ($stock < 0) throw new \InvalidArgumentException("Stock cannot be negative.");
        $this->stock = $stock;
    }
    public function setUpdatedAt(\DateTime $dt): void { $this->updated_at = $dt; }

    // GETTERS 
    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getSku(): string { return $this->sku; }
    public function getPrice(): float { return $this->price; }
    public function getStock(): int { return $this->stock; }
    public function getDescription(): ?string { return $this->description; }
    public function getCreatedAt(): \DateTime { return $this->created_at; }
    public function getUpdatedAt(): \DateTime { return $this->updated_at; }

    // SERIALIZATION 
    public function toArray(): array
    {
        return [
            'id'            => $this->id,
            'name'          => $this->name,
            'sku'           => $this->sku,
            'price'         => $this->price,
            'stock'         => $this->stock,
            'description'   => $this->description,
            'created_at'    => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at'    => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }

    public function jsonSerialize(): array { return $this->toArray(); }
}

/*
Summary:

Product represents a single product in the inventory system. It keeps track of
its ID, name, SKU, price, stock, description, creation and update times.

How it works:
- The constructor validates and sets initial values.
- fromArray() allows creating a Product object from database row or array.
- Setters allow updating values safely, with validation for price and stock.
- Getters allow reading values without modifying them.
- toArray() and jsonSerialize() make it easy to return product info in API responses.

OOP & SOLID principles/topics:
- **Encapsulation:** All properties are private and accessed via getters/setters.
- **Single Responsibility (SRP):** Only manages product data.
- **Factory Pattern:** fromArray() creates object safely from external data.
- **Validation & Type Safety:** Prevents invalid price or stock.
- **Reusability:** Can be used anywhere in services or controllers.
- **JsonSerializable Interface:** Allows easy conversion to JSON for APIs.

This ensures product data is safe, consistent, and easy to use in the system.
*/
