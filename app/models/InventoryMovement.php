<?php
namespace App\Models;

class InventoryMovement implements \JsonSerializable
{
    private ?int $id;          // movement ID
    private int $product_id;    // product affected
    private int $quantity;      // amount moved
    private string $type;       // 'IN' or 'OUT'
    private ?int $user_id;      // user who made this movement
    private \DateTime $created_at; // when movement happened

    public function __construct(
        ?int $id,
        int $product_id,
        int $quantity,
        string $type,
        ?int $user_id = null,
        ?\DateTime $created_at = null
    ) {
        // validate quantity
        if ($quantity <= 0) throw new \InvalidArgumentException("Quantity must be positive.");
        // validate type
        if (!in_array(strtoupper($type), ['IN','OUT'])) throw new \InvalidArgumentException("Type must be 'IN' or 'OUT'.");

        $this->id = $id;
        $this->product_id = $product_id;
        $this->quantity = $quantity;
        $this->type = strtoupper($type);
        $this->user_id = $user_id;
        $this->created_at = $created_at ?? new \DateTime();
    }

    // FACTORY METHOD 
    // Create an object from database row or array
    public static function fromArray(array $row): self
    {
        return new self(
            $row['id'] ?? null,
            intval($row['product_id']),
            intval($row['quantity']),
            strtoupper($row['type']),
            $row['user_id'] ?? null,
            isset($row['created_at']) ? new \DateTime($row['created_at']) : null
        );
    }

    // GETTERS
    public function getId(): ?int { return $this->id; }
    public function getProductId(): int { return $this->product_id; }
    public function getQuantity(): int { return $this->quantity; }
    public function getType(): string { return $this->type; }
    public function getUserId(): ?int { return $this->user_id; }
    public function getCreatedAt(): \DateTime { return $this->created_at; }

    // SETTERS 
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    // TO ARRAY
    // Convert object to array for easier use in responses or storage
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'quantity' => $this->quantity,
            'type' => $this->type,
            'user_id' => $this->user_id,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }

    // JSON SERIALIZE
    public function jsonSerialize(): array { return $this->toArray(); }
}

/*
Summary:

InventoryMovement represents a single stock change (either IN or OUT) for a product.
It stores the product ID, quantity, type, the user responsible, and timestamp.

How it works:
- The constructor validates quantity and type.
- fromArray() allows creating an object from database or array data.
- Getters and setters provide controlled access to properties.
- toArray() and jsonSerialize() make it easy to return this object in API responses.

OOP & SOLID principles/topics:
- **Encapsulation:** Properties are private; access via getters/setters.
- **Single Responsibility (SRP):** Class only manages inventory movement data.
- **Factory Pattern:** fromArray() creates object from an array safely.
- **Reusability & Maintainability:** Can be reused in services, controllers, or API responses without changes elsewhere.
- **Type Safety & Validation:** Ensures quantity and type are valid, preventing invalid states.
- **JsonSerializable Interface:** Simplifies converting object to JSON for API responses.

This makes inventory tracking consistent, safe, and easy to integrate in the system.
*/
