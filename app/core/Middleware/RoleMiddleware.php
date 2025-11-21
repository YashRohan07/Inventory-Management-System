<?php
namespace App\Core\Middleware;

use App\Core\ExceptionHandler;
use App\Models\User;
use Exception;

class RoleMiddleware
{
    // Checks if the authenticated user's role is allowed to access a resource
    public function handle(object $authUser, array $allowedRoles): void
    {
        try {
            // Make sure the user object has a getRole method
            if (!method_exists($authUser, 'getRole')) {
                throw new Exception('Invalid user object provided', 500);
            }

            $role = $authUser->getRole(); // get user's role
            // If role is not in the allowed roles, throw forbidden error
            if (!in_array($role, $allowedRoles, true)) {
                throw new Exception("Forbidden: role \"$role\" not allowed", 403);
            }
        } catch (\Throwable $e) {
            // Handle any errors consistently
            ExceptionHandler::handle($e);
        }
    }
}

/*
Summary:

RoleMiddleware checks if the current authenticated user's role is allowed to access a specific function or route.
It takes a user object and an array of allowed roles, verifies the role, and throws an exception if not allowed.

OOP & SOLID principles/topics:
- **Single Responsibility Principle (SRP):** Only handles role validation.
- **Encapsulation:** Role checking logic is contained inside the handle method.
- **Separation of Concerns:** Keeps role checking separate from business logic.
- **Error Handling:** Uses ExceptionHandler for consistent error management.
- **Reusability:** Can be applied to any controller or service where role validation is needed.

This makes role-based access control clear, simple, and easy to apply across the system.
*/
