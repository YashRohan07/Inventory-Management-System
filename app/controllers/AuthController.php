<?php
namespace App\Controllers;

use App\Services\AuthService;
use App\Core\ResponseFormatter;
use App\Models\User;

class AuthController extends BaseController
{
    private AuthService $auth;

    // Constructor: receives AuthService and stores it for use
    public function __construct(AuthService $auth)
    {
        $this->auth = $auth;
    }

    // Handles user registration
    public function register(): void
    {
        $data = $this->getJsonInput(); // get JSON input from request
        if (!$this->validateRequired($data, ['name','email','password'])) return; // check required fields

        // Check email format
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            ResponseFormatter::error("Invalid email format", 422);
            return;
        }

        $role = $data['role'] ?? 'staff'; // default role

        try {
            // Call AuthService to register user
            $user = $this->auth->register($data['name'], $data['email'], $data['password'], $role);
            ResponseFormatter::success($user->toSafeArray(), "User registered successfully", 201);
        } catch (\Exception $e) {
            ResponseFormatter::error($e->getMessage(), 400); // show error if registration fails
        }
    }

    // Handles user login
    public function login(): void
    {
        $data = $this->getJsonInput(); // get JSON input
        if (!$this->validateRequired($data, ['email','password'])) return; // check required fields

        try {
            // Call AuthService to login user
            $user = $this->auth->login($data['email'], $data['password']);
            ResponseFormatter::success([
                'token' => $user->getToken(),
                'token_expired_at' => $user->getTokenExpiredAt()?->format('Y-m-d H:i:s'),
                'user' => $user->toSafeArray()
            ], "Login successful", 200);
        } catch (\Exception $e) {
            ResponseFormatter::error($e->getMessage(), 401); // show error if login fails
        }
    }

    // Returns info of currently logged-in user
    public function me(User $authUser): void
    {
        ResponseFormatter::success($authUser->toSafeArray(), "Authenticated user", 200);
    }

    // Handles user logout
    public function logout(User $authUser): void
    {
        try {
            $success = $this->auth->logout($authUser);
            $success
                ? ResponseFormatter::success([], "Logged out successfully", 200)
                : ResponseFormatter::error("Failed to logout", 500);
        } catch (\Exception $e) {
            ResponseFormatter::error($e->getMessage(), 500); // show error if logout fails
        }
    }
}

/*
Summary:

This AuthController handles authentication tasks like register, login, logout, and returning the current user.

- `register()`: validates input, checks email, sets role, and calls AuthService to create user.
- `login()`: validates input, calls AuthService to authenticate, returns token and user info.
- `me()`: returns info of the logged-in user.
- `logout()`: calls AuthService to clear user token.

OOP & SOLID principles used:
- **Encapsulation:** keeps AuthService private, exposes only controller methods.
- **Single Responsibility Principle (SRP):** controller only handles HTTP requests/responses, not business logic.
- **Dependency Injection:** AuthService is injected via constructor, making it easy to test or replace.
- **Reusability & Maintainability:** clear separation between controller (HTTP layer) and service (business logic).
- **Error Handling:** consistent try/catch with ResponseFormatter for user-friendly messages.

It makes the authentication process organized, secure, and easy to maintain.
*/
