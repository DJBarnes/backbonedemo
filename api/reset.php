<?php

// Put the database back to the starting data: php api/reset.php

require __DIR__ . '/database.php';

$dbh = new PDO('sqlite:' . databasePath());
$dbh -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$dbh -> exec('PRAGMA busy_timeout = 5000');
$dbh -> beginTransaction();
loadStartingData($dbh);
$dbh -> commit();
echo "The database is back to the starting data.\n";
