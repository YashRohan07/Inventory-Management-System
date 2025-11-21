<?php
namespace App\Models;

class User implements \JsonSerializable
{
    // ROLES 
    public const ROLE_ADMIN    = 'admin';
    public const ROLE_MANAGER  = 'manager';
    public const ROLE_STAFF    = 'staff';
    public const ROLE_CUSTOMER = 'customer';

    // PROPERTIES 
    private ?int $id;                      // user ID
    private string $name;                   // user name
    private string $email;                  // user email
    private string $password;               // hashed password
    private string $role;                   // user role
    private ?string $token;                 // login token
    private ?\DateTime $token_expired_at;   // token expiry
    private \DateTime $created_at;          // creation date
    private \DateTime $updated_at;          // last update

    private const TOKEN_EXPIRY_HOURS = 2;   // default token expiry

    public function __construct(
        ?int $id,
        string $name,
        string $email,
        string $password,
        string $role = self::ROLE_STAFF,
        ?string $token = null,
        ?\DateTime $token_expired_at = null,
        ?\DateTime $created_at = null,
        ?\DateTime $updated_at = null
    ) {
        $this->setEmail($email);         // validate and set email
        $this->setName($name);           // trim and set name
        $this->password = $password;     // set hashed password
        $this->setRole($role);           // validate and set role
        $this->id = $id;
        $this->token = $token;
        $this->token_expired_at = $token_expired_at;
        $this->created_at = $created_at ?? new \DateTime();
        $this->updated_at = $updated_at ?? new \DateTime();
    }

    // FACTORY METHOD 
    // create User object from array (DB row or input)
    public static function fromArray(array $row): self
    {
        return new self(
            $row['id'] ?? null,
            $row['name'] ?? '',
            $row['email'] ?? '',
            $row['password'] ?? '',
            $row['role'] ?? self::ROLE_STAFF,
            $row['token'] ?? null,
            isset($row['token_expired_at']) && $row['token_expired_at'] ? new \DateTime($row['token_expired_at']) : null,
            isset($row['created_at']) && $row['created_at'] ? new \DateTime($row['created_at']) : null,
            isset($row['updated_at']) && $row['updated_at'] ? new \DateTime($row['updated_at']) : null
        );
    }

    // SETTERS 
    public function setName(string $name): void { $this->name = trim($name); }

    public function setEmail(string $email): void {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) throw new \InvalidArgumentException("Invalid email.");
        $this->email = strtolower(trim($email));
    }

    public function setPasswordPlain(string $plain): void {
        if (strlen($plain) < 6 || !preg_match('/[A-Za-z]/', $plain) || !preg_match('/\d/', $plain)) {
            throw new \InvalidArgumentException("Password must be at least 6 characters and contain letters and numbers.");
        }
        $this->password = password_hash($plain, PASSWORD_DEFAULT);
    }

    public function verifyPassword(string $plain): bool { return password_verify($plain, $this->password); }

    public function setRole(string $role): void {
        $allowed = [self::ROLE_ADMIN, self::ROLE_MANAGER, self::ROLE_STAFF, self::ROLE_CUSTOMER];
        if (!in_array($role, $allowed)) throw new \InvalidArgumentException("Invalid role.");
        $this->role = $role;
    }

    // ROLE CHECK 
    public function hasRole(string $role): bool { return $this->role === $role; }

    // TOKEN MANAGEMENT 
    public function generateToken(int $expiryHours = self::TOKEN_EXPIRY_HOURS): void {
        $this->token = bin2hex(random_bytes(32));
        $this->token_expired_at = new \DateTime("+{$expiryHours} hours");
    }

    public function clearToken(): void { $this->token = null; $this->token_expired_at = null; }

    public function isTokenValid(?string $token): bool {
        return $this->token === $token && (!$this->token_expired_at || $this->token_expired_at >= new \DateTime());
    }

    // GETTERS 
    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getEmail(): string { return $this->email; }
    public function getRole(): string { return $this->role; }
    public function getPassword(): string { return $this->password; }
    public function getToken(): ?string { return $this->token; }
    public function getTokenExpiredAt(): ?\DateTime { return $this->token_expired_at; }
    public function getCreatedAt(): \DateTime { return $this->created_at; }
    public function getUpdatedAt(): \DateTime { return $this->updated_at; }

    public function setUpdatedAt(\DateTime $dt): void { $this->updated_at = $dt; }
    public function setId(int $id): void { $this->id = $id; }

    // DATABASE ARRAY 
    // array suitable for DB insert/update
    public function toDatabaseArray(): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
            'role' => $this->role,
            'token' => $this->token,
            'token_expired_at' => $this->token_expired_at?->format('Y-m-d H:i:s'),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }

    // SAFE ARRAY 
    // array without password/token for API response
    public function toSafeArray(): array {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }

    // JSON SERIALIZATION 
    public function jsonSerialize(): array { return $this->toSafeArray(); }
}

/*
Summary:

User represents a system user with ID, name, email, password, role, token, and timestamps.

How it works:
- Constructor initializes and validates email, name, and role.
- fromArray() creates User from database row or input array.
- Setters handle validation for email, name, password, and role.
- Password is hashed and can be verified using verifyPassword().
- Token functions manage authentication token generation, clearing, and validation.
- Getters allow safe access to properties.
- toDatabaseArray() prepares user data for database storage.
- toSafeArray() and jsonSerialize() provide safe data for API responses (no password/token).

OOP & SOLID principles/topics:
- **Encapsulation:** Private properties accessed via getters/setters.
- **Single Responsibility (SRP):** Handles user data and authentication info only.
- **Validation:** Ensures email, password, and role are correct.
- **Factory Pattern:** fromArray() for safe object creation.
- **Reusability:** Can be used across controllers and services.
- **JsonSerializable:** Allows easy JSON response for APIs.
- **Security best practices:** Password hashing and safe API exposure.

This makes User object safe, validated, and ready for both database operations and API responses.
*/
