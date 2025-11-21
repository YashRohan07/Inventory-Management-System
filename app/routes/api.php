<?php
return [

    // Auth routes: handle login, register, profile, logout
    ['route' => 'POST /register', 'handler' => [$controllers['auth'], 'register'], 'auth' => false, 'roles' => []],
    ['route' => 'POST /login', 'handler' => [$controllers['auth'], 'login'], 'auth' => false, 'roles' => []],
    ['route' => 'GET /me', 'handler' => [$controllers['auth'], 'me'], 'auth' => true, 'roles' => []],
    ['route' => 'POST /logout', 'handler' => [$controllers['auth'], 'logout'], 'auth' => true, 'roles' => []],

    // User routes: create, read, update, delete users based on roles
    ['route' => 'POST /users', 'handler' => [$controllers['user'], 'create'], 'auth' => true, 'roles' => ['admin','manager']],
    ['route' => 'GET /users', 'handler' => [$controllers['user'], 'getAll'], 'auth' => true, 'roles' => ['admin','manager']],
    ['route' => 'GET /users/{id}', 'handler' => [$controllers['user'], 'getById'], 'auth' => true, 'roles' => ['admin','manager','staff']],
    ['route' => 'PUT /users/{id}', 'handler' => [$controllers['user'], 'update'], 'auth' => true, 'roles' => ['admin','manager','staff']],
    ['route' => 'DELETE /users/{id}', 'handler' => [$controllers['user'], 'delete'], 'auth' => true, 'roles' => ['admin','manager']],

    // Product routes: manage product data
    ['route' => 'POST /products', 'handler' => [$controllers['product'], 'create'], 'auth' => true, 'roles' => ['admin','manager']],
    ['route' => 'GET /products', 'handler' => [$controllers['product'], 'getAll'], 'auth' => true, 'roles' => ['admin','manager','staff']],
    ['route' => 'GET /products/{product_id}', 'handler' => [$controllers['product'], 'getById'], 'auth' => true, 'roles' => ['admin','manager','staff']],
    ['route' => 'PUT /products/{product_id}', 'handler' => [$controllers['product'], 'update'], 'auth' => true, 'roles' => ['admin','manager']],
    ['route' => 'DELETE /products/{product_id}', 'handler' => [$controllers['product'], 'delete'], 'auth' => true, 'roles' => ['admin','manager']],

    // Supplier routes: work with supplier records
    ['route' => 'POST /suppliers', 'handler' => [$controllers['supplier'], 'create'], 'auth' => true, 'roles' => ['admin','manager']],
    ['route' => 'GET /suppliers', 'handler' => [$controllers['supplier'], 'getAll'], 'auth' => true, 'roles' => ['admin','manager','staff']],
    ['route' => 'GET /suppliers/{supplier_id}', 'handler' => [$controllers['supplier'], 'getById'], 'auth' => true, 'roles' => ['admin','manager','staff']],
    ['route' => 'PUT /suppliers/{supplier_id}', 'handler' => [$controllers['supplier'], 'update'], 'auth' => true, 'roles' => ['admin','manager']],
    ['route' => 'DELETE /suppliers/{supplier_id}', 'handler' => [$controllers['supplier'], 'delete'], 'auth' => true, 'roles' => ['admin']],

    // Inventory routes: manage stock in/out and list all movements
    ['route' => 'POST /movements/in', 'handler' => [$controllers['inventory'], 'stockIn'], 'auth' => true, 'roles' => ['admin','manager']],
    ['route' => 'POST /movements/out', 'handler' => [$controllers['inventory'], 'stockOut'], 'auth' => true, 'roles' => ['admin','manager']],
    ['route' => 'GET /movements', 'handler' => [$controllers['inventory'], 'getAllMovements'], 'auth' => true, 'roles' => ['admin','manager','staff']],
];

/*
SUMMARY
--------
This file lists all API routes in one place. Each route defines:
- the HTTP method and URL
- which controller function handles the request
- whether authentication is needed
- which user roles are allowed

HOW IT WORKS:
- When a request comes in, the router looks at this list to find the correct match.
- "auth" tells if the user must be logged in.
- "roles" tells which user types can use the route.
- This helps organize permissions and keeps routing rules simple and readable.

OOP & SOLID PRINCIPLES USED:
- Single Responsibility: this file only stores route definitions, nothing else.
- Open/Closed: new routes can be added without touching other code.
- Dependency Injection (indirect): controllers are passed in from outside.
- Clean Architecture idea: routing is separate from controller logic and business logic.

This structure makes the API clear, easy to maintain, and easy to extend in the future.
*/
