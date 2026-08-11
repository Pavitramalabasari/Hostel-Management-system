<?php

if (isset($_POST['login-submit'])) {

  require 'config.inc.php';

  $username = isset($_POST['username']) ? trim($_POST['username']) : '';
  $password = isset($_POST['pwd']) ? $_POST['pwd'] : '';

  if (empty($username) || empty($password)) {
    header("Location: ../login-hostel_manager.php?error=emptyfields");
    exit();
  }

  if (!preg_match('/^[A-Z][A-Za-z0-9_]*$/', $username)) {
    header("Location: ../login-hostel_manager.php?error=invalidusername");
    exit();
  }

  if (!preg_match('/^(?=.*[A-Za-z])(?=.*\\d)[A-Za-z\\d]+$/', $password)) {
    header("Location: ../login-hostel_manager.php?error=invalidpassword");
    exit();
  }

  // Check Hostel_Manager for login credentials
  $sql = "SELECT * FROM Hostel_Manager WHERE Username = ? LIMIT 1";
  $stmt = mysqli_stmt_init($conn);
  if (!mysqli_stmt_prepare($stmt, $sql)) {
    header("Location: ../login-hostel_manager.php?error=sqlerror");
    exit();
  }
  mysqli_stmt_bind_param($stmt, 's', $username);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  if ($row = mysqli_fetch_assoc($result)) {
    $pwdCheck = password_verify($password, $row['Pwd']);
    if ($pwdCheck == false) {
      header("Location: ../login-hostel_manager.php?error=wrongpwd");
      exit();
    }

    $_SESSION['hostel_man_id'] = isset($row['Hostel_man_id']) ? $row['Hostel_man_id'] : (isset($row['Manager_id']) ? $row['Manager_id'] : null);
    $_SESSION['fname'] = $row['Fname'];
    $_SESSION['lname'] = $row['Lname'];
    $_SESSION['mob_no'] = $row['Mob_no'];
    $_SESSION['username'] = $row['Username'];
    $_SESSION['hostel_id'] = isset($row['Hostel_id']) ? $row['Hostel_id'] : null;
    $_SESSION['email'] = isset($row['Email']) ? $row['Email'] : null;
    $_SESSION['isadmin'] = isset($row['Isadmin']) ? (int)$row['Isadmin'] : 0;

    if ($_SESSION['isadmin'] == 0) {
      header("Location: ../home_manager.php?login=success");
      exit();
    } else {
      header("Location: ../admin/admin_home.php?login=success");
      exit();
    }
  } else {
    header("Location: ../login-hostel_manager.php?error=nouser");
    exit();
  }

} else {
  header("Location: ../login-hostel_manager.php");
  exit();
}
