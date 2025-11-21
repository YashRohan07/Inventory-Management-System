<?php
declare(strict_types=1);
namespace App\Repositories\Interfaces;

use App\Models\User;

interface UserRepositoryInterface
{
    // Find a user using their email
    public function findByEmail(string $email): ?User;

    // Find a user using their token (used for login or password reset)
    public function findByToken(string $token): ?User;

    // Find a user by ID
    public function findById(int $id): ?User;

    // Save a new user in the database
    public function save(User $user): bool;

    // Update only the token of a user
    public function updateToken(User $user): bool;

    // Update all user details
    public function update(User $user): bool;

    // Remove a user by ID
    public function delete(int $id): bool;

    // Count total users in the system
    public function countAll(): int;

    // Get all users, or only users with a specific role
    public function getAll(?string $role = null): array;
}

/*

This interface explains how any User Repository should behave.  
A "repository" is a class that handles all database actions for users.  
This interface lists all the methods the repository must have.

HOW IT WORKS
- It defines methods to find users (by email, token, or ID).
- It defines methods to save, update, or delete users.
- It includes helper methods to count all users and list users.
- Actual database code will be written in another class that implements this interface.

OOP & SOLID PRINCIPLES USED
1. Abstraction:
   - The interface hides database details and only shows required functions.

2. Single Responsibility:
   - This interface focuses only on user-related database actions.

3. Interface Segregation:
   - Only user-specific methods are included, nothing extra.

4. Dependency Inversion:
   - Higher-level services will depend on this interface, not on database classes directly.

Overall:
This interface gives a clean contract for how user data should be handled, keeping the system organized, flexible, and easy to maintain.
*/
