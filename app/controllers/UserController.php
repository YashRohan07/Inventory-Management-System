<?php
namespace App\Controllers;

use App\Services\UserService;
use App\Services\AuthService;
use App\Core\ResponseFormatter;
use App\Core\Middleware\RoleMiddleware;
use App\Models\User;

class UserController extends BaseController
{
    // Services used by this controller
    private UserService $userService;
    private AuthService $authService;
    private RoleMiddleware $roleMiddleware;

    public function __construct(UserService $userService, AuthService $authService, RoleMiddleware $roleMiddleware)
    {
        $this->userService = $userService; // handles user-related operations
        $this->authService = $authService; // handles authentication logic
        $this->roleMiddleware = $roleMiddleware; // checks user roles for access
    }

    // Create a new user (admin/manager only)
    public function create(User $authUser): void
    {
        $this->roleMiddleware->handle($authUser, [User::ROLE_ADMIN, User::ROLE_MANAGER]); // check access
        $data = $this->getJsonInput(); // get JSON input
        if (!$this->validateRequired($data, ['name','email','password'])) return; // check required fields

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            ResponseFormatter::error('Invalid email format', 422);
            return;
        }

        $role = $data['role'] ?? User::ROLE_STAFF;

        // Managers cannot create admin or manager accounts
        if ($authUser->hasRole(User::ROLE_MANAGER) && in_array($role, [User::ROLE_ADMIN, User::ROLE_MANAGER])) {
            ResponseFormatter::error('Manager cannot create admin/manager', 403);
            return;
        }

        // If no users exist yet, first user becomes admin automatically
        if ($this->userService->isEmpty() && !in_array($role, [User::ROLE_ADMIN, User::ROLE_MANAGER])) {
            $role = User::ROLE_ADMIN;
        }

        try {
            $user = $this->authService->createUser($data['name'], $data['email'], $data['password'], $role);
            ResponseFormatter::success($user->toSafeArray(), 'User created successfully', 201);
        } catch (\Exception $e) {
            ResponseFormatter::error("Failed to create user: " . $e->getMessage(), 500);
        }
    }

    // Admin: get all users, Manager: get staff + self
    public function getAll(User $authUser): void
    {
        $this->roleMiddleware->handle($authUser, [User::ROLE_ADMIN, User::ROLE_MANAGER]); // check access

        try {
            if ($authUser->hasRole(User::ROLE_ADMIN)) {
                $users = $this->userService->getAllUsers(null); // all users
            } else { // manager
                $users = $this->userService->getAllUsers(User::ROLE_STAFF); // only staff
                $users[] = $authUser; // include manager's own profile
            }

            $out = array_map(fn($u) => $u->toSafeArray(), $users);
            ResponseFormatter::success($out, 'Users retrieved successfully', 200);
        } catch (\Exception $e) {
            ResponseFormatter::error($e->getMessage(), 500);
        }
    }

    // GET USER BY ID 
    public function getById(int $id, User $authUser): void
    {
        $user = $this->userService->getUserById($id);
        if (!$user) { ResponseFormatter::error('User not found', 404); return; }

        if (!$this->canAccess($authUser, $user, 'view')) { // check if current user can view this user
            ResponseFormatter::error('Forbidden', 403);
            return;
        }

        ResponseFormatter::success($user->toSafeArray(), 'User retrieved successfully', 200);
    }

    // UPDATE USER 
    public function update(int $id, User $authUser): void
    {
        $user = $this->userService->getUserById($id);
        if (!$user) { ResponseFormatter::error('User not found', 404); return; }

        if (!$this->canAccess($authUser, $user, 'update')) { // check if allowed to update
            ResponseFormatter::error('Forbidden', 403);
            return;
        }

        $data = $this->getJsonInput();
        $allowedFields = ['name', 'email'];
        if ($authUser->hasRole(User::ROLE_ADMIN)) $allowedFields[] = 'role'; // only admin can change role

        foreach ($allowedFields as $field) {
            if (!isset($data[$field])) continue;
            if ($field === 'email' && !filter_var($data[$field], FILTER_VALIDATE_EMAIL)) {
                ResponseFormatter::error('Invalid email format', 422);
                return;
            }
            $setter = 'set' . ucfirst($field);
            if (method_exists($user, $setter)) $user->$setter($data[$field]);
        }

        try {
            $success = $this->userService->updateUser($user);
            if (!$success) ResponseFormatter::error('Failed to update user', 500);
            ResponseFormatter::success($user->toSafeArray(), 'User updated successfully', 200);
        } catch (\Exception $e) {
            ResponseFormatter::error("Failed to update user: " . $e->getMessage(), 500);
        }
    }

    // DELETE USER
    public function delete(int $id, User $authUser): void
    {
        $user = $this->userService->getUserById($id);
        if (!$user) { ResponseFormatter::error('User not found', 404); return; }

        if (!$this->canAccess($authUser, $user, 'delete')) { // check if allowed to delete
            ResponseFormatter::error('Forbidden', 403);
            return;
        }

        try {
            $success = $this->userService->deleteUser($id);
            if (!$success) ResponseFormatter::error('Failed to delete user', 500);
            ResponseFormatter::success([], 'User deleted successfully', 200);
        } catch (\Exception $e) {
            ResponseFormatter::error("Failed to delete user: " . $e->getMessage(), 500);
        }
    }

    // Checks if current user can view/update/delete target user
    private function canAccess(User $authUser, User $targetUser, string $action): bool
    {
        $ownId = $authUser->getId();
        $targetRole = $targetUser->getRole();

        return match($action) {
            'view', 'update' => match(true) {
                $authUser->hasRole(User::ROLE_ADMIN) => true, // admin can do everything
                $authUser->hasRole(User::ROLE_MANAGER) => $targetRole === User::ROLE_STAFF || $ownId === $targetUser->getId(),
                $authUser->hasRole(User::ROLE_STAFF) => $ownId === $targetUser->getId(),
                default => false
            },
            'delete' => match(true) {
                $authUser->hasRole(User::ROLE_ADMIN) => $ownId !== $targetUser->getId(), // admin cannot delete self
                $authUser->hasRole(User::ROLE_MANAGER) => $targetRole === User::ROLE_STAFF,
                default => false
            },
            default => false,
        };
    }
}

/*
Summary:

UserController handles user management: create, read, update, delete users.
It uses UserService for general user operations, AuthService for authentication-related creation, 
and RoleMiddleware to enforce access based on user roles.

Key actions:
- create(): adds new user with role checks and special rules for first user.
- getAll(): lists users depending on current user's role (admin sees all, manager sees staff + self).
- getById(): retrieves a user with access check.
- update(): updates allowed fields, with role restrictions.
- delete(): deletes a user if allowed.

OOP & SOLID principles:
- **Dependency Injection:** services and middleware injected via constructor.
- **Single Responsibility Principle (SRP):** controller handles HTTP request/response, services handle logic.
- **Encapsulation:** access rules are inside canAccess() private method.
- **Abstraction:** extends BaseController for shared input/validation.
- **Separation of Concerns:** controller manages requests; services manage data logic.
- **Reusability:** UserService and AuthService can be reused elsewhere.
- **Role-based access control:** enforces security and proper permissions.
- **Match expressions & clean logic:** simplifies decision-making based on roles/actions.

This design makes the controller organized, secure, and easy to maintain.
*/
