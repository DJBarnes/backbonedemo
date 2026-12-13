<?php

// For trying the demo without a web server:
//   php -S 127.0.0.1:8000 dev-server.php
// Requests to /api/... go to Slim; everything else is a file.

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (strpos($path, '/api/') === 0) {
  require __DIR__ . '/api/index.php';
  return true;
}
if (preg_match('#^/(vendor|data|api|composer\.|dev-server)#', $path)) {
  http_response_code(404);
  return true;
}
return false;
