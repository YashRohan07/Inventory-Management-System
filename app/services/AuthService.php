<?php
namespace App\Services;

use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Models\User;
use Exception;

class AuthService
{
    private UserRepositoryInterface $users;

    public function __construct(UserRepositoryInterface $users)
    {
        // Store user repository so we can work with user data
        $this->users = $users;
    }

    public function register(string $name, string $email, string $password): User
    {
        // Stop if email already used
        if ($this->users->findByEmail($email)) {
            throw new Exception("Email already exists.", 400);
        }

        // Create new basic user account
        $user = new User(null, $name, $email, '', User::ROLE_CUSTOMER);
        $user->setPasswordPlain($password); // set password safely
        $user->generateToken();             // create login token

        // Save user in database
        if (!$this->users->save($user)) {
            throw new Exception("Registration failed.", 500);
        }

        return $user;
    }

    public function createUser(string $name, string $email, string $password, string $role = User::ROLE_STAFF): User
    {
        // Only allow valid roles
        if (!in_array($role, [User::ROLE_ADMIN, User::ROLE_MANAGER, User::ROLE_STAFF, User::ROLE_CUSTOMER])) {
            throw new Exception("Invalid role.", 400);
        }

        // First user becomes admin
        if ($this->users->countAll() === 0) {
            $role = User::ROLE_ADMIN;
        }

        // Email must be unique
        if ($this->users->findByEmail($email)) {
            throw new Exception("Email already exists.", 400);
        }

        // Create new user with given role
        $user = new User(null, $name, $email, '', $role);
        $user->setPasswordPlain($password);
        $user->generateToken();

        // Save user in database
        if (!$this->users->save($user)) {
            throw new Exception("Failed to save user.", 500);
        }

        // Record action
        $this->logAction("User created: {$user->getEmail()} with role {$user->getRole()}");

        return $user;
    }

    public function createStaff(string $name, string $email, string $password, string $creatorRole): User
    {
        // Only Admin/Manager can create staff
        if (!in_array($creatorRole, [User::ROLE_ADMIN, User::ROLE_MANAGER])) {
            throw new Exception("Forbidden: Only Admin or Manager can create staff.", 403);
        }

        return $this->createUser($name, $email, $password, User::ROLE_STAFF);
    }

    public function login(string $email, string $password): User
    {
        // Find user by email
        $user = $this->users->findByEmail($email);

        // Wrong email or wrong password
        if (!$user || !$user->verifyPassword($password)) {
            throw new Exception("Invalid credentials.", 401);
        }

        // Create new login token
        $user->generateToken();

        // Update saved token
        if (!$this->users->updateToken($user)) {
            throw new Exception("Login failed.", 500);
        }

        $this->logAction("User logged in: {$email}");

        return $user;
    }

    public function logout(User $user): bool
    {
        // Remove token so user is logged out
        $user->clearToken();
        $this->logAction("User logged out: {$user->getEmail()}");

        return $this->users->updateToken($user);
    }

    public function getUserByToken(string $token): ?User
    {
        // Find user who has this token
        $user = $this->users->findByToken($token);

        // Check if token is still valid
        return ($user && $user->isTokenValid($token)) ? $user : null;
    }

    private function logAction(string $message): void
    {
        // This can be used for logging in the future
    }
}

/*
SUMMARY
-------
This service handles all authentication and account-related work. It talks to the
UserRepository to find, create, update, and validate users.

HOW IT WORKS:
- register(): Creates a customer account with a hashed password and a token.
- createUser(): Creates a user with a given role. First user becomes admin.
- createStaff(): Only admin/manager can make staff accounts.
- login(): Checks email + password, then makes a new login token.
- logout(): Removes token so user is logged out.
- getUserByToken(): Finds user by token and checks if token is still valid.

OOP & SOLID PRINCIPLES USED:
- Single Responsibility: This class only handles auth logic.
- Dependency Injection: The repository is passed into the constructor.
- Interface Segregation: Uses a repository interface for loose coupling.
- Open/Closed: New auth features can be added without changing old logic.
- Encapsulation: User model handles passwords and tokens safely inside itself.

Overall, this service keeps all login and user creation logic clean, simple,
and easy to maintain.
*/
