<?php
namespace App\Services;

use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Models\User;
use InvalidArgumentException;

class UserService
{
    private UserRepositoryInterface $users;

    public function __construct(UserRepositoryInterface $users)
    {
        // Store the repository to use for user actions
        $this->users = $users;
    }

    public function getUserById(int $id): ?User
    {
        // Find user by ID
        return $this->users->findById($id);
    }

    public function updateUser(User $user): bool
    {
        // Update user info in database
        return $this->users->update($user);
    }

    public function deleteUser(int $id): bool
    {
        // Delete user by ID
        return $this->users->delete($id);
    }

    /**
     * Get users, optionally filtered by role
     * @param string|null $role
     * @return User[]
     */
    public function getAllUsers(?string $role = null): array
    {
        // Get all users, filter by role if provided
        return $this->users->getAll($role);
    }

    /**
     * Return true if no users exist in DB
     */
    public function isEmpty(): bool
    {
        // Check if database has no users
        return $this->users->countAll() === 0;
    }

    /**
     * Create a new user
     */
    public function create(array $data): User
    {
        // Make sure required data exists
        if (empty($data['name']) || empty($data['email']) || empty($data['password'])) {
            throw new InvalidArgumentException("Name, email, and password are required.");
        }

        // Determine user role
        $role = $data['role'] ?? User::ROLE_STAFF;
        $allowedRoles = [User::ROLE_ADMIN, User::ROLE_MANAGER, User::ROLE_STAFF, User::ROLE_CUSTOMER];
        if (!in_array($role, $allowedRoles)) {
            throw new InvalidArgumentException("Invalid role provided.");
        }

        // Create user object
        $user = new User(
            null,
            $data['name'],
            $data['email'],
            password_hash($data['password'], PASSWORD_DEFAULT),
            $role
        );

        // Save to database
        $this->users->save($user);

        return $user;
    }
}

/*

This service manages user actions like creating, updating, deleting, and retrieving users.

HOW IT WORKS:
- getUserById(): Finds a user by ID.
- updateUser(): Updates user information in database.
- deleteUser(): Deletes a user by ID.
- getAllUsers(): Returns all users, optionally filtered by role.
- isEmpty(): Checks if the user table is empty.
- create(): Creates a new user, validates required fields and role, then saves it.

OOP & SOLID PRINCIPLES USED:
- Single Responsibility: Handles only user-related logic.
- Dependency Injection: User repository is passed to the constructor for flexibility.
- Encapsulation: Keeps user logic inside this service class.
- Open/Closed: New features can be added without changing existing methods.

This class keeps user management clean, simple, and easy to maintain.
*/
