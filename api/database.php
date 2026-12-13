<?php

// The SQLite database. It's made from backbonedemo.sql the first time it's
// needed, and reset.php puts it back to that starting data.

function databasePath() {
  return getenv('BACKBONEDEMO_DB') ?: __DIR__ . '/../data/backbonedemo.sqlite';
}

function getConnection() {
  static $dbh = null;
  if ($dbh === null) {
    $path = databasePath();
    $isNew = !file_exists($path) || filesize($path) === 0;
    $dbh = new PDO('sqlite:' . $path);
    $dbh -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $dbh -> exec('PRAGMA busy_timeout = 5000');
    if ($isNew) {
      loadStartingData($dbh);
    }
  }
  return $dbh;
}

function loadStartingData(PDO $dbh) {
  $dbh -> exec(file_get_contents(__DIR__ . '/backbonedemo.sql'));
  // The demo user's password, hashed (see BACKBONEDEMO_DEMO_PASSWORD).
  $password = getenv('BACKBONEDEMO_DEMO_PASSWORD') ?: 'password';
  $stmt = $dbh -> prepare('INSERT INTO users (username, password) VALUES (:username, :password)');
  $stmt -> execute(array('username' => 'admin', 'password' => password_hash($password, PASSWORD_DEFAULT)));
}
