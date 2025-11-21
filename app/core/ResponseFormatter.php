<?php
namespace App\Core;

class ResponseFormatter
{
    // Send a standard JSON response for successful requests
    public static function success($data = null, string $message = 'Success', int $code = 200, array $headers = []): void
    {
        // Add custom headers if provided
        foreach ($headers as $name => $value) header("$name: $value");

        // Set HTTP response code and content type
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');

        // Output JSON with status, message, and data
        echo json_encode([
            'status' => 'success',
            'message' => $message,
            'data' => $data
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Send a standard JSON response for errors
    public static function error(string $message, int $code = 400, $meta = null, array $headers = []): void
    {
        // Add custom headers if provided
        foreach ($headers as $name => $value) header("$name: $value");

        // Set HTTP response code and content type
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');

        // Prepare JSON payload
        $payload = [
            'status' => 'error',
            'message' => $message
        ];
        if ($meta !== null) $payload['meta'] = $meta;

        // Output JSON and exit
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }
}

/*
Summary:

ResponseFormatter provides a standard way to send JSON responses for both success and error cases.
It handles HTTP response codes, content type headers, and optional additional headers or metadata.

OOP & SOLID principles/topics:
- **Single Responsibility Principle (SRP):** Only formats and sends HTTP responses.
- **Encapsulation:** All response logic is contained in one class with static methods.
- **Reusability:** Can be called from anywhere in the app to send consistent responses.
- **Maintainability:** Centralizing response logic makes it easy to adjust format or headers later.
- **Consistency:** Ensures all API responses follow the same structure for clients.

This class simplifies sending API responses, keeps the format consistent, and avoids repetition across controllers.
*/
