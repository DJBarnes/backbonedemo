<?php

// The RESTful server side of the demo, using Slim (https://www.slimframework.com/)
// and an SQLite database. Every request to /api/... comes here.

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/database.php';

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;


$app = AppFactory::create();
$app -> addBodyParsingMiddleware();
// Log errors, but don't show their details to visitors.
$app -> addErrorMiddleware(false, true, true);

$app -> get('/api/items/', 'getItems');

$app -> run();

function getItems(Request $request, Response $response) {
  $db = getConnection();
  $items = $db -> query('SELECT * FROM item ORDER BY id') -> fetchAll(PDO::FETCH_OBJ);
  return json($response, $items);
}

function json(Response $response, $data, $status = 200) {
  $response -> getBody() -> write(json_encode($data));
  return $response -> withHeader('Content-Type', 'application/json') -> withStatus($status);
}
