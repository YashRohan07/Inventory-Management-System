<?php
// router.php - Router for PHP built-in server

// Check if the server is PHP's built-in CLI server
if (php_sapi_name() === 'cli-server') {
    $url  = parse_url($_SERVER['REQUEST_URI']); // Get requested URL parts
    $file = __DIR__ . $url['path'];             // Map URL to local file

    // If the requested file exists, serve it directly
    if (is_file($file)) {
        return false;
    }
}

// For everything else, forward the request to the main index.php
require_once __DIR__ . '/public/index.php';

/*
SUMMARY

This router file handles requests when using PHP's built-in server.

HOW IT WORKS:
1. Checks if the server is the built-in PHP server.
2. Parses the requested URL to get the file path.
3. If the requested file exists (like CSS, JS, images), it serves it directly.
4. If not, it forwards the request to 'index.php' which handles all dynamic requests.

OOP & SOLID PRINCIPLES:
- Supports Separation of Concerns: Keeps static file serving separate from app logic.
- Enables central request handling (index.php) without mixing file serving logic.
- Provides reusability: Any request is automatically routed to the main application if needed.

In simple words, this file makes sure static files are served quickly and all other requests go through your main app.
*/
