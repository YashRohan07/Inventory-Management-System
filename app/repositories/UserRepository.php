<?php
namespace App\Repositories;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use PDO;

class UserRepository implements UserRepositoryInterface
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        // Store the database connection for running queries
        $this->db = $db;
    }

    public function findByEmail(string $email): ?User
    {
        // Find one user by email
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Convert the row into a User model or return null
        return $row ? User::fromArray($row) : null;
    }

    public function findByToken(string $token): ?User
    {
        // Find one user by token
        $stmt = $this->db->prepare("SELECT * FROM users WHERE token = :token LIMIT 1");
        $stmt->execute([':token' => $token]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? User::fromArray($row) : null;
    }

    public function findById(int $id): ?User
    {
        // Find one user by ID
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? User::fromArray($row) : null;
    }

    public function save(User $user): bool
    {
        // Convert user model to database-friendly array
        $data = $user->toDatabaseArray();

        // Insert a new user into the database
        $stmt = $this->db->prepare("
            INSERT INTO users (name,email,password,role,token,token_expired_at,created_at,updated_at)
            VALUES (:name,:email,:password,:role,:token,:token_expired_at,:created_at,:updated_at)
        ");

        $success = $stmt->execute([
            ':name' => $data['name'],
            ':email' => $data['email'],
            ':password' => $data['password'],
            ':role' => $data['role'],
            ':token' => $data['token'],
            ':token_expired_at' => $data['token_expired_at'],
            ':created_at' => $data['created_at'],
            ':updated_at' => $data['updated_at'],
        ]);

        // If saved, update the ID in the user object
        if ($success) {
            $user->setId((int)$this->db->lastInsertId());
        }

        return $success;
    }

    public function updateToken(User $user): bool
    {
        // Update token fields for password reset or authentication
        $stmt = $this->db->prepare("
            UPDATE users 
            SET token = :token, token_expired_at = :token_expired_at, updated_at = :updated_at
            WHERE id = :id
        ");

        return $stmt->execute([
            ':token' => $user->getToken(),
            ':token_expired_at' => $user->getTokenExpiredAt()?->format('Y-m-d H:i:s'),
            ':updated_at' => $user->getUpdatedAt()?->format('Y-m-d H:i:s'),
            ':id' => $user->getId(),
        ]);
    }

    public function update(User $user): bool
    {
        // Update main user information
        $user->setUpdatedAt(new \DateTime());

        $stmt = $this->db->prepare("
            UPDATE users
            SET name=:name,email=:email,role=:role,updated_at=:updated_at
            WHERE id=:id
        ");

        return $stmt->execute([
            ':name' => $user->getName(),
            ':email' => $user->getEmail(),
            ':role' => $user->getRole(),
            ':updated_at' => $user->getUpdatedAt()->format('Y-m-d H:i:s'),
            ':id' => $user->getId()
        ]);
    }

    public function delete(int $id): bool
    {
        // Remove a user permanently from database
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function countAll(): int
    {
        // Count all users in the database
        $stmt = $this->db->query("SELECT COUNT(*) FROM users");
        return (int)$stmt->fetchColumn();
    }

    public function getAll(?string $role = null): array
    {
        // Get all users, or only users of a specific role
        $sql = "SELECT * FROM users";

        if ($role) {
            $sql .= " WHERE role = :role";
        }

        $stmt = $this->db->prepare($sql);
        $role ? $stmt->execute([':role' => $role]) : $stmt->execute();

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Convert each row into a User model
        return array_map(fn($row) => User::fromArray($row), $rows);
    }
}

/*
SUMMARY
--------
This class handles all database work for users. It uses PDO to run SQL queries and follows the Repository pattern to keep database code separate from business logic.

HOW IT WORKS:
- findByEmail(), findByToken(), findById(): get a single user
- save(): add a new user and set the new ID back to the model
- updateToken(): update a user's token and expiration time
- update(): edit user info
- delete(): delete a user completely
- countAll(): count total users
- getAll(): return all users or users of one role

OOP & SOLID PRINCIPLES USED:
- Single Responsibility: this class only deals with user data storage
- Dependency Injection: PDO is passed through the constructor
- Interface Segregation: it uses a specific interface for user data work
- Encapsulation: all SQL logic stays inside this repository
- Clean Architecture idea: data layer stays separate from the rest of the app

This makes the code cleaner, easier to test, easier to change, and more maintainable.
*/
