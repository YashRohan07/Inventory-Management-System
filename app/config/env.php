<?php

function load_env(string $path): void
{
    // Check if file exists
    if (!file_exists($path)) {
        throw new \RuntimeException(".env file not found at $path");
    }

    // Read all lines from the file, skip empty lines
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        $line = trim($line); // Remove spaces from start/end
        if ($line === '' || str_starts_with($line, '#')) continue; // Skip empty lines and comments

        // Split line into key and value
        [$key, $value] = explode('=', $line, 2) + [null, null];
        if ($key === null) continue; // Skip invalid lines

        $key = strtoupper(trim($key)); // Make key uppercase and remove spaces
        $value = trim($value); // Remove spaces from value

        // Remove quotes if value has them
        $value = preg_replace('/^["\'](.*)["\']$/', '$1', $value);

        // Convert value types automatically
        if (is_numeric($value)) $value += 0; // numbers
        elseif (strtolower($value) === 'true') $value = true; // boolean true
        elseif (strtolower($value) === 'false') $value = false; // boolean false

        // Set environment variables if not already set
        if (getenv($key) === false) {
            putenv("$key=$value");
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }
    }
}

/*
Summary:

This function reads a .env file and sets the settings as environment variables for PHP. 
- It ignores empty lines and comments starting with #.
- Splits each line into a key and value.
- Removes extra spaces and quotes.
- Automatically converts numbers and boolean strings to proper types.
- Adds them to PHP environment arrays ($_ENV, $_SERVER) and via putenv().

OOP & SOLID concepts:
- While not a class itself, it supports encapsulation when used with the Database class.
- Works with separation of concerns by keeping environment loading separate from database or app logic.
- Reusability: can be used anywhere to load environment variables consistently.
*/
