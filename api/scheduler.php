<?php

// Runs in the scheduler container: resets the database to the starting data
// every night at 3:00 (Eastern), when BACKBONEDEMO_NIGHTLY_RESET=true.

$zone = new DateTimeZone('America/Detroit');
while (true) {
  $now = new DateTime('now', $zone);
  $next = (clone $now) -> setTime(3, 0);
  if ($next <= $now) {
    $next -> modify('+1 day');
  }
  sleep(max(1, $next -> getTimestamp() - $now -> getTimestamp()));

  if (filter_var(getenv('BACKBONEDEMO_NIGHTLY_RESET'), FILTER_VALIDATE_BOOLEAN)) {
    passthru('php ' . escapeshellarg(__DIR__ . '/reset.php'));
  }
}
