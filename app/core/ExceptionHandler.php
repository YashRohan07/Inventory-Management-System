<?php
namespace App\Core;

class ExceptionHandler
{
    // Central place to handle all exceptions and errors
    public static function handle(\Throwable $e, bool $exit = true): void
    {
        // Check if app is in development mode
        $isDev = getenv('APP_ENV') === 'development';
        
        // Determine log directory, create if missing
        $logDir = getenv('LOG_DIR') ?: __DIR__ . '/../../storage/logs';
        if (!is_dir($logDir)) mkdir($logDir, 0755, true);

        // Prepare log message and save to file
        $logFile = $logDir . '/app.log';
        $message = sprintf(
            "[%s] %s in %s:%d\nStack: %s\n\n",
            date('c'), $e->getMessage(), $e->getFile(), $e->getLine(), $e->getTraceAsString()
        );
        error_log($message, 3, $logFile);

        // Determine HTTP response code
        $code = $e->getCode();
        if ($code < 400 || $code > 599) $code = 500;

        // If running as web request, return JSON response
        if (PHP_SAPI !== 'cli') {
            http_response_code($code);
            header('Content-Type: application/json');

            $response = [
                'status' => 'error',
                'message' => $isDev ? $e->getMessage() : 'Internal Server Error',
            ];

            // Include stack trace in development mode
            if ($isDev) $response['trace'] = $e->getTraceAsString();

            echo json_encode($response, JSON_UNESCAPED_UNICODE);
            if ($exit) exit;
        }
    }
}

/*
Summary:

ExceptionHandler is a central place to manage all errors and exceptions in the system.
It logs detailed error info to a file and returns a JSON response for web requests.
In development mode, it shows full error details; in production, it hides sensitive info.

OOP & SOLID principles/topics:
- **Single Responsibility Principle (SRP):** Only handles exception processing.
- **Encapsulation:** Error handling logic is contained in one static method.
- **Separation of Concerns:** Keeps error handling separate from business logic.
- **Reusability:** Can be used anywhere an exception needs handling.
- **Maintainability:** Centralized handling makes it easy to adjust logging or error responses later.
- **Environment Awareness:** Adjusts output based on dev or production mode.

This approach ensures consistent error reporting, easier debugging, and safer production behavior.
*/
