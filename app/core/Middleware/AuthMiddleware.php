<?php
namespace App\Core\Middleware;

use App\Repositories\UserRepository;
use App\Core\ExceptionHandler;
use App\Models\User;
use Exception;

class AuthMiddleware
{
    // Repository to access users
    private UserRepository $userRepo;

    public function __construct(UserRepository $userRepo)
    {
        $this->userRepo = $userRepo; // store repository for later use
    }

    // Check if request has a valid token and return the user
    public function handle(): User
    {
        try {
            // Get Authorization header from request
            $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
            
            // Check if header has Bearer token
            if (!preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
                throw new Exception('Unauthorized: missing token', 401);
            }
            $token = $matches[1];

            // Find user by token
            $user = $this->userRepo->findByToken($token);
            
            // Check if user exists and token is valid
            if (!$user || !method_exists($user, 'isTokenValid') || !$user->isTokenValid($token)) {
                throw new Exception('Unauthorized: invalid or expired token', 401);
            }

            return $user; // return authenticated user
        } catch (\Throwable $e) {
            // Handle any errors
            ExceptionHandler::handle($e);
        }
    }
}

/*
Summary:

AuthMiddleware ensures that a request has a valid Bearer token and returns the corresponding user.
It reads the Authorization header, extracts the token, looks up the user in the UserRepository,
and verifies the token with the user's isTokenValid() method.

OOP & SOLID principles:
- **Dependency Injection:** UserRepository is injected in the constructor.
- **Single Responsibility Principle (SRP):** This class only handles authentication checks.
- **Encapsulation:** Token validation logic is hidden inside the handle() method.
- **Separation of Concerns:** Middleware only checks auth; user retrieval and exception handling are delegated.
- **Error Handling:** Uses ExceptionHandler to manage all exceptions in a consistent way.
- **Reusability:** Can be used across any route needing authentication.

This design keeps authentication logic clear, safe, and easy to use in any part of the system.
*/
