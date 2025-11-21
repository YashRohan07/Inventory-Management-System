
````
# Inventory Management System (Pure PHP • OOP • SOLID • RBAC • API) and Built with PHP 8.2

A full-featured **Inventory Management System** built in **pure PHP** with **MySQL**, designed to showcase clean architecture, **SOLID principles**, **dependency injection**, **middleware**, and **role-based access control (RBAC)**. This project demonstrates advanced OOP design, professional-level structuring, and best practices similar to Laravel, all implemented from scratch.

## Project Overview

This Inventory Management System allows businesses to manage users, products, suppliers, and inventory movements efficiently with role-based access control. It’s designed for scalability and maintainability, using **OOP**, **interfaces**, **services**, and **repositories** to separate concerns and enforce clean architecture.

The system is API-first and returns **JSON responses**, making it suitable for integration with web or mobile frontends.

---

## Features

### Authentication & User Management
- Register, login, logout, and manage user profiles.
- Role-based access (Admin, Manager, Staff, Customer).
- Secure password storage and token-based session management.

### Product Management
- CRUD operations for products.
- Soft deletes for safe removal.
- Filters for low stock, active products, and search.
- Role-based permissions:
  - Admin & Manager: full CRUD
  - Staff & Customer: read-only

### Supplier & Inventory Management
- Manage suppliers and view details.
- Track stock movements (IN / OUT).
- Prevent negative stock levels using **PDO transactions**.

### API Design
- RESTful API with JSON responses.
- Centralized route definitions.
- Role and authentication middleware.
- Consistent error handling with `ExceptionHandler`.

---

## Architecture & Folder Structure

| Layer         | Responsibility                           | Example |
|---------------|-----------------------------------------|---------|
| **Config**    | Environment variables, database setup   | `config/database.php` |
| **Core**      | Response formatting, exceptions, middleware | `core/` |
| **Models**    | Entity representations                  | `models/User.php` |
| **Repositories** | Database interactions                 | `repositories/UserRepository.php` |
| **Services**  | Business logic                           | `services/AuthService.php` |
| **Controllers** | Handle HTTP requests                  | `controllers/UserController.php` |
| **Routes**    | API endpoints                            | `routes/api.php` |
| **Public**    | Entry point for all requests             | `public/index.php` |

---

## Role Definitions

| Role     | Permissions                                                                 |
|----------|----------------------------------------------------------------------------|
| **Admin** | Full control: manage all users, roles, products, suppliers.                |
| **Manager** | Manage staff, products, suppliers (cannot manage Admins or other Managers). |
| **Staff** | Operational: product viewing, self-profile updates.                        |
| **Customer** | Only front-end catalog access (view products, place orders).             |

---

**Run PHP built-in server**

```bash
php -S localhost:8000 -t public router.php
```

---

## API Endpoints

### Auth

| Method | Endpoint  | Roles          | Description           |
| ------ | --------- | -------------- | --------------------- |
| POST   | /register | Admin, Manager | Register a new user   |
| POST   | /login    | All            | Login and get token   |
| GET    | /me       | Authenticated  | Get current user info |
| POST   | /logout   | Authenticated  | Logout user           |

### Users

| Method | Endpoint    | Roles                 | Description    |
| ------ | ----------- | --------------------- | -------------- |
| POST   | /users      | Admin, Manager        | Create user    |
| GET    | /users      | Admin, Manager        | Get all users  |
| GET    | /users/{id} | Admin, Manager, Staff | Get user by ID |
| PUT    | /users/{id} | Admin, Manager, Staff | Update user    |
| DELETE | /users/{id} | Admin, Manager        | Delete user    |

### Products

| Method | Endpoint       | Roles          | Description       |
| ------ | -------------- | -------------- | ----------------- |
| POST   | /products      | Admin, Manager | Create product    |
| GET    | /products      | All roles      | Get all products  |
| GET    | /products/{id} | All roles      | Get product by ID |
| PUT    | /products/{id} | Admin, Manager | Update product    |
| DELETE | /products/{id} | Admin only     | Delete product    |

### Suppliers

| Method | Endpoint        | Roles                 | Description        |
| ------ | --------------- | --------------------- | ------------------ |
| POST   | /suppliers      | Admin, Manager        | Create supplier    |
| GET    | /suppliers      | Admin, Manager, Staff | Get all suppliers  |
| GET    | /suppliers/{id} | Admin, Manager, Staff | Get supplier by ID |
| PUT    | /suppliers/{id} | Admin, Manager        | Update supplier    |
| DELETE | /suppliers/{id} | Admin only            | Delete supplier    |

### Inventory Movements

| Method | Endpoint       | Roles          | Description          |
| ------ | -------------- | -------------- | -------------------- |
| POST   | /movements/in  | Admin, Manager | Add stock            |
| POST   | /movements/out | Admin, Manager | Remove stock         |
| GET    | /movements     | All roles      | List stock movements |

---

## Core Concepts & SOLID Principles

* **SRP (Single Responsibility Principle):** Each class handles only one task.
* **OCP (Open/Closed Principle):** Services & Repositories can be extended without modification.
* **LSP (Liskov Substitution Principle):** Repositories and services maintain consistent behavior via interfaces.
* **ISP (Interface Segregation Principle):** Interfaces are small and focused.
* **DIP (Dependency Inversion Principle):** Services depend on interfaces, not concrete implementations.
* **Encapsulation:** Models hide data, exposing getters/setters.
* **Transactions & Rollbacks:** Ensures inventory stock consistency.

---

## Technical Highlights

* Pure PHP with **OOP design** (no frameworks required).
* **PDO** for safe database interactions and transactions.
* Role-based API protection via **middleware**.
* **Token-based authentication** for API security.

---

## Future Improvements

* Add **front-end UI** (React / Vue / Blade templates).
* Implement **reporting dashboard** (low stock alerts, activity logs).
* Integrate **unit & integration tests**.
* Add **notifications** for inventory changes.

---

**Showcases:** OOP in PHP, SOLID principles, dependency injection, clean architecture, middleware, role-based access, API-first design, and real-world inventory management logic.

```



Do you want me to create that too?
```
