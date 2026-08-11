<?php
header('Content-Type: text/plain');
require __DIR__ . '/includes/config.inc.php';

echo "Attempting DB connection...\n";
if ($conn) {
  echo "OK: Connected.\n";
  echo "Host info: " . mysqli_get_host_info($conn) . "\n";
  $res = mysqli_query($conn, "SELECT DATABASE() as db, CURRENT_USER() as user");
  if ($row = mysqli_fetch_assoc($res)) {
    echo "Database: " . $row['db'] . "\n";
    echo "Current user: " . $row['user'] . "\n";
  }
} else {
  echo "FAILED: " . mysqli_connect_error() . "\n";
}
