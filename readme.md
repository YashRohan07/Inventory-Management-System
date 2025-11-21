# Inventory Management System (Pure PHP • OOP • SOLID • RBAC • API) 

A full-featured **Inventory Management System** built in **pure PHP** with **MySQL**, designed to showcase clean architecture, **SOLID principles**, **dependency injection**, **middleware**, and **role-based access control (RBAC)**. This project demonstrates advanced OOP design, professional-level structuring, and best practices similar to Laravel, all implemented from scratch and Built with PHP 8.2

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

| Layer          | Responsibility                           | Example |
|----------------|-----------------------------------------|---------|
| **Config**     | Environment variables, database setup   | `config/database.php` |
| **Core**       | Response formatting, exceptions, middleware | `core/` |
| **Models**     | Entity representations                  | `models/User.php` |
| **Repositories** | Database interactions                  | `repositories/UserRepository.php` |
| **Services**   | Business logic                           | `services/AuthService.php` |
| **Controllers** | Handle HTTP requests                     | `controllers/UserController.php` |
| **Routes**     | API endpoints                            | `routes/api.php` |
| **Public**     | Entry point for all requests             | `public/index.php` |

---

## Role Definitions

| Role        | Permissions                                                                 |
|-------------|----------------------------------------------------------------------------|
| **Admin**   | Full control: manage all users, roles, products, suppliers.                |
| **Manager** | Manage staff, products, suppliers (cannot manage Admins or other Managers). |
| **Staff**   | Operational: product viewing, self-profile updates.                        |
| **Customer** | Only front-end catalog access (view products, place orders).             |

---

**Run PHP built-in server**

```bash
php -S localhost:8000 -t public router.php

