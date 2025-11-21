<?php
namespace App\Config;

use PDO;
use PDOException;

class Database
{
    // This will hold our single PDO instance (database connection)
    private static ?PDO $instance = null;

    // Returns the single PDO instance (singleton pattern)
    public static function getInstance(): PDO
    {
        // If the connection doesn't exist yet, create it
        if (!self::$instance) {

            // Make sure the load_env function is available
            if (!function_exists('load_env')) {
                require_once __DIR__ . '/env.php';
            }

            // Look for .env files in these two places
            $envPaths = [
                __DIR__ . '/../../.env',
                __DIR__ . '/../.env',
            ];

            // Load the first .env file that exists
            foreach ($envPaths as $path) {
                if (file_exists($path)) {
                    load_env($path);
                    break;
                }
            }

            // Get database info from environment or use defaults
            $host = getenv('DB_HOST') ?: '127.0.0.1';
            $dbname = getenv('DB_NAME') ?: 'inventory';
            $user = getenv('DB_USER') ?: 'root';
            $pass = getenv('DB_PASS') ?: '';

            // DSN string for PDO
            $dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4;connect_timeout=5";

            // Options for PDO
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // throw exceptions on error
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // return results as associative arrays
                PDO::ATTR_PERSISTENT => true, // keep connection alive for reuse
            ];

            // Try to create the PDO instance
            try {
                self::$instance = new PDO($dsn, $user, $pass, $options);
            } catch (PDOException $e) {
                // If connection fails, throw exception with message
                throw new \Exception("Database connection failed: " . $e->getMessage());
            }
        }

        // Return the PDO instance
        return self::$instance;
    }

    // Close the database connection (by setting instance to null)
    public static function close(): void
    {
        self::$instance = null;
    }
}

/* 
Summary:

This class manages the database connection using PDO. It ensures only one connection exists at a time (singleton pattern). 
- First, it checks if a connection already exists. If not, it looks for a .env file to load database credentials.
- It gets DB host, name, username, and password from the environment or uses default values.
- It creates a PDO object with proper options: error handling, default fetch mode, and persistent connection.
- If PDO fails, it throws an exception with a message.
- The close() method resets the instance to null to close the connection.

OOP & SOLID topics used:
1. Singleton pattern (only one instance of Database exists)
2. Encapsulation (PDO instance is private, accessed via getInstance)
3. Exception handling (PDOException caught and rethrown)
4. Reusability (centralized DB connection for all repositories/services)
5. Separation of concerns (database connection logic is separate from application logic)
*/
