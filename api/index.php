<?php

// The RESTful server side of the demo, using Slim (https://www.slimframework.com/)
// and an SQLite database. Every request to /api/... comes here.

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/database.php';

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;

startSession();

$app = AppFactory::create();
$app -> addBodyParsingMiddleware();
// Log errors, but don't show their details to visitors.
$app -> addErrorMiddleware(false, true, true);

$app -> get('/api/items/', 'getItems');
$app -> put('/api/items/{id}', 'updateItem');

$app -> get('/api/session/', 'getSession');
$app -> post('/api/login/', 'loginAuth');
$app -> post('/api/logout/', 'logout');

$app -> run();

function getItems(Request $request, Response $response) {
  if (!isset($_SESSION['userId'])) {
    return json($response, array('error' => 'Please log in.'), 401);
  }
  $db = getConnection();
  $items = $db -> query('SELECT * FROM item ORDER BY id') -> fetchAll(PDO::FETCH_OBJ);
  return json($response, $items);
}

function updateItem(Request $request, Response $response, array $args) {
  if (!isset($_SESSION['userId'])) {
    return json($response, array('error' => 'You Have Been Logged Out Due To Inactivity'), 401);
  }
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

// Who is logged in, so the page knows whether to show the login form.
function getSession(Request $request, Response $response) {
  return json($response, array('loggedIn' => isset($_SESSION['userId']), 'username' => $_SESSION['username'] ?? null));
}

function loginAuth(Request $request, Response $response) {
  $body = (array) $request -> getParsedBody();
  $username = trim((string) ($body['username'] ?? ''));
  $password = (string) ($body['password'] ?? '');

  // Slow down password guessing: 5 tries a minute for each username and address.
  $db = getConnection();
  $key = strtolower($username) . '|' . ($_SERVER['REMOTE_ADDR'] ?? '');
  $db -> prepare('DELETE FROM login_attempt WHERE attempted_at < :since') -> execute(array('since' => time() - 60));
  $stmt = $db -> prepare('SELECT COUNT(*) FROM login_attempt WHERE attempt_key = :key');
  $stmt -> execute(array('key' => $key));
  if ($stmt -> fetchColumn() >= 5) {
    return json($response, array('error' => 'Too many tries. Wait a minute and try again.'), 429);
  }

  $stmt = $db -> prepare('SELECT * FROM users WHERE username = :username');
  $stmt -> execute(array('username' => $username));
  $user = $stmt -> fetchObject();

  if (!$user || !password_verify($password, $user -> password)) {
    $db -> prepare('INSERT INTO login_attempt (attempt_key, attempted_at) VALUES (:key, :at)') -> execute(array('key' => $key, 'at' => time()));
    return json($response, array('error' => 'Username and Password are incorrect'), 401);
  }

  session_regenerate_id(true);
  $_SESSION['userId'] = $user -> id;
  $_SESSION['username'] = $user -> username;
  return json($response, array('loggedIn' => true, 'username' => $user -> username));
}

function logout(Request $request, Response $response) {
  $_SESSION = array();
  session_destroy();
  return json($response, array('loggedIn' => false, 'username' => null));
}

// PHP's own sessions, with a cookie scripts can't read and other sites don't send.
function startSession() {
  $https = ($_SERVER['HTTPS'] ?? '') === 'on' || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
  session_name('backbonedemo');
  session_set_cookie_params(array('lifetime' => 0, 'path' => '/', 'secure' => $https, 'httponly' => true, 'samesite' => 'Lax'));
  session_start();
}

function json(Response $response, $data, $status = 200) {
  $response -> getBody() -> write(json_encode($data));
  return $response -> withHeader('Content-Type', 'application/json') -> withStatus($status);
}
