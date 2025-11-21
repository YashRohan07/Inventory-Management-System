<?php
namespace App\Controllers;

use App\Core\ResponseFormatter;

abstract class BaseController
{
    // Get JSON input from request and make it a PHP array
    protected function getJsonInput(): array
    {
        $data = json_decode(file_get_contents('php://input'), true); // read raw input and decode
        if (!is_array($data) || json_last_error() !== JSON_ERROR_NONE) {
            ResponseFormatter::error("Invalid JSON input", 400); // show error if JSON is invalid
            exit;
        }

        // Clean some common fields
        if (isset($data['email'])) $data['email'] = strtolower(trim($data['email'])); // lowercase email
        if (isset($data['name'])) $data['name'] = trim($data['name']); // remove extra spaces
        if (isset($data['password'])) $data['password'] = trim($data['password']); // remove spaces

        return $data;
    }

    // Check if required fields exist in the data
    protected function validateRequired(array $data, array $fields): bool
    {
        foreach ($fields as $field) {
            if (!isset($data[$field]) || $data[$field] === '') {
                ResponseFormatter::error("Missing required field: $field", 422); // show missing field error
                return false;
            }
        }
        return true; // all fields are present
    }
}

/*
Summary:

BaseController is an abstract class that provides helper methods for other controllers.

- `getJsonInput()`: reads raw JSON input from HTTP request, decodes it into an array, validates it, and optionally trims/cleans some fields like email, name, and password.
- `validateRequired()`: checks if required fields exist in the input and shows an error if any are missing.

OOP & SOLID principles/topics used:
- **Abstraction:** provides common methods for other controllers without being instantiated directly.
- **Reusability:** centralizes common logic so other controllers don’t repeat code.
- **Encapsulation:** keeps input parsing and validation inside the controller layer.
- **Single Responsibility Principle (SRP):** each method does one clear task (parse input or validate fields).

This class makes handling HTTP JSON input safe, clean, and easy to maintain for all controllers.
*/
