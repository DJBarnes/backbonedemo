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
$app -> put('/api/items/{id}', 'updateItem');

$app -> run();

function getItems(Request $request, Response $response) {
  $db = getConnection();
  $items = $db -> query('SELECT * FROM item ORDER BY id') -> fetchAll(PDO::FETCH_OBJ);
  return json($response, $items);
}

function updateItem(Request $request, Response $response, array $args) {
  $item = (array) $request -> getParsedBody();
  $item['id'] = (int) $args['id'];

  // The same limits as the database columns.
  $name = trim((string) ($item['name'] ?? ''));
  $description = trim((string) ($item['description'] ?? ''));
  $quantity = filter_var($item['quantity'] ?? null, FILTER_VALIDATE_INT, array('options' => array('min_range' => 0, 'max_range' => 999)));
  if ($name === '' || mb_strlen($name) > 15) {
    return json($response, array('error' => 'The name must be 1 to 15 characters.'), 422);
  }
  if (mb_strlen($description) > 55) {
    return json($response, array('error' => 'The description can be at most 55 characters.'), 422);
  }
  if ($quantity === false) {
    return json($response, array('error' => 'The quantity must be a whole number from 0 to 999.'), 422);
  }

  $sql = "UPDATE item set name=:name, quantity=:quantity, description=:description WHERE id=:id";
  $db = getConnection();
  $stmt = $db -> prepare($sql);
  $stmt -> execute(array('name' => $name, 'quantity' => $quantity, 'description' => $description, 'id' => $item['id']));
  if ($stmt -> rowCount() === 0) {
    return json($response, array('error' => 'That item does not exist.'), 404);
  }

  return json($response, array('id' => $item['id'], 'name' => $name, 'quantity' => $quantity, 'description' => $description));
}

function json(Response $response, $data, $status = 200) {
  $response -> getBody() -> write(json_encode($data));
  return $response -> withHeader('Content-Type', 'application/json') -> withStatus($status);
}
