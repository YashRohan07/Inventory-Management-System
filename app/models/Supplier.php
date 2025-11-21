<?php
declare(strict_types=1);

namespace App\Models;

class Supplier implements \JsonSerializable
{
    private ?int $id;              // supplier ID
    private string $name;           // supplier name
    private string $email;          // supplier email
    private string $contact;        // supplier phone/contact info
    private \DateTime $created_at;  // creation date
    private \DateTime $updated_at;  // last update date

    // Role constants (used for permissions)
    public const ROLE_ADMIN = 'admin';
    public const ROLE_MANAGER = 'manager';
    public const ROLE_STAFF = 'staff';

    public function __construct(
        ?int $id,
        string $name,
        string $email,
        string $contact,
        ?\DateTime $created_at = null,
        ?\DateTime $updated_at = null
    ) {
        $this->id = $id;
        $this->setName($name);       // set and trim name
        $this->setEmail($email);     // validate and set email
        $this->setContact($contact); // validate and set contact
        $this->created_at = $created_at ?? new \DateTime();
        $this->updated_at = $updated_at ?? new \DateTime();
    }

    // FACTORY METHOD
    // create Supplier object from array (DB row or input)
    public static function fromArray(array $row): self
    {
        return new self(
            $row['id'] ?? null,
            $row['name'] ?? '',
            $row['email'] ?? '',
            $row['contact'] ?? '',
            isset($row['created_at']) ? new \DateTime($row['created_at']) : null,
            isset($row['updated_at']) ? new \DateTime($row['updated_at']) : null
        );
    }

    // SETTERS 
    public function setId(int $id): void { $this->id = $id; }
    public function setName(string $name): void { $this->name = trim($name); }
    public function setEmail(string $email): void {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException("Invalid email.");
        }
        $this->email = trim($email);
    }
    public function setContact(string $contact): void {
        if (empty(trim($contact))) {
            throw new \InvalidArgumentException("Contact cannot be empty.");
        }
        $this->contact = trim($contact);
    }
    public function setUpdatedAt(\DateTime $dt): void { $this->updated_at = $dt; }

    // GETTERS 
    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getEmail(): string { return $this->email; }
    public function getContact(): string { return $this->contact; }
    public function getCreatedAt(): \DateTime { return $this->created_at; }
    public function getUpdatedAt(): \DateTime { return $this->updated_at; }

    // ARRAY REPRESENTATION 
    public function toArray(): array
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'email'      => $this->email,
            'contact'    => $this->contact,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }

    // for json_encode() support
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

/*
Summary:

Supplier represents a supplier in the system with ID, name, email, contact, created and updated timestamps.

How it works:
- The constructor sets initial values and validates email/contact.
- fromArray() lets you create a Supplier from a DB row or input array.
- Setters let you update values safely with validation.
- Getters allow reading the values.
- toArray() and jsonSerialize() make it easy to send Supplier info as API response.

OOP & SOLID principles/topics:
- **Encapsulation:** All properties are private, accessed via getters/setters.
- **Single Responsibility (SRP):** Only handles supplier data.
- **Factory Pattern:** fromArray() safely creates object from external data.
- **Validation:** Prevents invalid email or empty contact.
- **Reusability:** Can be used across services or controllers.
- **JsonSerializable Interface:** Makes JSON API responses easy.

This ensures Supplier data is consistent, safe, and easy to use in the system.
*/
