<?php
require __DIR__ . '/includes/config.inc.php';
header('Content-Type: text/plain');

$username = 'Manager1'; // Starts with capital letter
$plain = 'Pass123';     // Letters + numbers
$hashed = password_hash($plain, PASSWORD_DEFAULT);

// Ensure a hostel exists to attach manager (optional)
mysqli_query($conn, "INSERT IGNORE INTO Hostel (Hostel_id, Hostel_name) VALUES (1, 'A Hostel')");

// Ensure unique index on Username exists (if schema differs)
mysqli_query($conn, "ALTER TABLE Hostel_Manager ADD UNIQUE KEY uq_hm_username (Username)");

// Try insert; if duplicate, update password and hostel
$sql = "INSERT INTO Hostel_Manager (Username, Pwd, Fname, Lname, Mob_no, Hostel_id)
        VALUES (?, ?, 'Hostel', 'Manager', '9999999999', 1)
        ON DUPLICATE KEY UPDATE Pwd = VALUES(Pwd), Hostel_id = VALUES(Hostel_id)";
$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
  echo "Prepare failed: ".mysqli_error($conn)."\n";
  // Fallback: check if user exists then update/insert without upsert
  $check = mysqli_prepare($conn, "SELECT Manager_id FROM Hostel_Manager WHERE Username=?");
  if ($check) {
    mysqli_stmt_bind_param($check, 's', $username);
    mysqli_stmt_execute($check);
    $res = mysqli_stmt_get_result($check);
    if ($row = $res && mysqli_fetch_assoc($res)) {
      $upd = mysqli_prepare($conn, "UPDATE Hostel_Manager SET Pwd=?, Hostel_id=1 WHERE Username=?");
      if ($upd) {
        mysqli_stmt_bind_param($upd, 'ss', $hashed, $username);
        $ok = mysqli_stmt_execute($upd);
        echo $ok ? "Updated existing manager.\n" : ("Update failed: ".mysqli_error($conn)."\n");
      } else {
        echo "Update prepare failed: ".mysqli_error($conn)."\n";
      }
    } else {
      $ins = mysqli_prepare($conn, "INSERT INTO Hostel_Manager (Username, Pwd, Fname, Lname, Mob_no, Hostel_id) VALUES (?, ?, 'Hostel', 'Manager', '9999999999', 1)");
      if ($ins) {
        mysqli_stmt_bind_param($ins, 'ss', $username, $hashed);
        $ok = mysqli_stmt_execute($ins);
        echo $ok ? "Inserted manager.\n" : ("Insert failed: ".mysqli_error($conn)."\n");
      } else {
        echo "Insert prepare failed: ".mysqli_error($conn)."\n";
      }
    }
  } else {
    echo "Check prepare failed: ".mysqli_error($conn)."\n";
  }
} else {
  mysqli_stmt_bind_param($stmt, 'ss', $username, $hashed);
  $ok = mysqli_stmt_execute($stmt);
  if ($ok) {
    echo "Seeded/updated manager.\n";
  } else {
    echo "Execute failed: ".mysqli_error($conn)."\n";
  }
}

echo "Username: $username\n";
echo "Password: $plain\n";
