<?php
// Correct routing for PHP APIs

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

if ($uri !== '/' && file_exists(__DIR__ . $uri)) {
    return false; // serve static files directly
}

// Map requests like /apifolder/api/webapi/GetX to actual PHP files
if (preg_match('#^/apifolder/api/webapi/(.*)$#', $uri, $matches)) {
    $file = __DIR__ . '/apifolder/api/webapi/' . $matches[1] . '.php';
    if (file_exists($file)) {
        require $file;
        exit;
    }
}

require __DIR__ . '/index.html';
