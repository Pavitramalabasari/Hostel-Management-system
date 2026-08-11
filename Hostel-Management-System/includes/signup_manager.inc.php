<?php

if (isset($_POST['signup-manager-submit'])) {

  require 'config.inc.php';

  $name = isset($_POST['manager_name']) ? trim($_POST['manager_name']) : '';
  $mobile = isset($_POST['mobile_no']) ? trim($_POST['mobile_no']) : '';
  $email = isset($_POST['email']) ? trim($_POST['email']) : '';
  $username = isset($_POST['manager_username']) ? trim($_POST['manager_username']) : '';
  $password = isset($_POST['pwd']) ? $_POST['pwd'] : '';
  $cnfpassword = isset($_POST['confirmpwd']) ? $_POST['confirmpwd'] : '';

  // Server-side validations
  if (empty($name) || empty($mobile) || empty($email) || empty($username) || empty($password)) {
    header("Location: ../signup_manager.php?error=emptyfields");
    exit();
  }

  if (!preg_match("/^[A-Z][a-zA-Z\s]*$/", $name)) {
    header("Location: ../signup_manager.php?error=invalidname");
    exit();
  }

  if (!preg_match("/^[6-9][0-9]{9}$/", $mobile)) {
    header("Location: ../signup_manager.php?error=invalidmobile");
    exit();
  }

  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: ../signup_manager.php?error=invalidemail");
    exit();
  }

  if (!preg_match("/^[A-Z][A-Za-z0-9_]*$/", $username)) {
    header("Location: ../signup_manager.php?error=invalidusername");
    exit();
  }

  if (!preg_match("/^(?=.*[A-Za-z])(?=.*\\d)[A-Za-z\\d]+$/", $password)) {
    header("Location: ../signup_manager.php?error=invalidpassword");
    exit();
  }

  if ($password !== $cnfpassword) {
    header("Location: ../signup_manager.php?error=passwordcheck");
    exit();
  }

  // Create or fix Manager_Details table
  $checkTable = mysqli_query($conn, "SHOW TABLES LIKE 'Manager_Details'");
  if (!$checkTable) {
    error_log("Error checking table: " . mysqli_error($conn));
    header("Location: ../signup_manager.php?error=sqlerror");
    exit();
  }
  
  if (mysqli_num_rows($checkTable) == 0) {
    // Table doesn't exist, create it
    $createTable = "CREATE TABLE Manager_Details (
      Manager_detail_id INT(10) NOT NULL AUTO_INCREMENT,
      `Name` VARCHAR(255) NOT NULL,
      `Phone_number` VARCHAR(255) NOT NULL,
      Email VARCHAR(255) NOT NULL,
      Username VARCHAR(255) NOT NULL,
      Password VARCHAR(255) NOT NULL,
      Signup_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (Manager_detail_id),
      UNIQUE KEY Username (Username),
      UNIQUE KEY Email (Email)
    ) ENGINE=InnoDB DEFAULT CHARSET=latin1";
    if (!mysqli_query($conn, $createTable)) {
      error_log("Error creating Manager_Details table: " . mysqli_error($conn));
      header("Location: ../signup_manager.php?error=sqlerror&msg=" . urlencode(mysqli_error($conn)));
      exit();
    }
  } else {
    // Table exists, check and fix column structure
    $desc = mysqli_query($conn, "DESCRIBE Manager_Details");
    $columns = array();
    if ($desc) {
      while ($row = mysqli_fetch_assoc($desc)) {
        $columns[] = $row['Field'];
      }
    }
    
    // Check and add missing columns
    $neededColumns = array('Name', 'Phone_number', 'Email', 'Username', 'Password', 'Signup_date');
    $missingColumns = array();
    
    foreach ($neededColumns as $col) {
      if (!in_array($col, $columns)) {
        $missingColumns[] = $col;
      }
    }
    
    // If critical columns are missing, drop and recreate table
    if (in_array('Name', $missingColumns) || in_array('Phone_number', $missingColumns) || 
        in_array('Email', $missingColumns) || in_array('Username', $missingColumns) || 
        in_array('Password', $missingColumns)) {
      // Drop and recreate with correct structure
      mysqli_query($conn, "DROP TABLE IF EXISTS Manager_Details");
      $createTable = "CREATE TABLE Manager_Details (
        Manager_detail_id INT(10) NOT NULL AUTO_INCREMENT,
        `Name` VARCHAR(255) NOT NULL,
        `Phone_number` VARCHAR(255) NOT NULL,
        Email VARCHAR(255) NOT NULL,
        Username VARCHAR(255) NOT NULL,
        Password VARCHAR(255) NOT NULL,
        Signup_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (Manager_detail_id),
        UNIQUE KEY Username (Username),
        UNIQUE KEY Email (Email)
      ) ENGINE=InnoDB DEFAULT CHARSET=latin1";
      if (!mysqli_query($conn, $createTable)) {
        error_log("Error recreating Manager_Details table: " . mysqli_error($conn));
        header("Location: ../signup_manager.php?error=sqlerror&msg=" . urlencode(mysqli_error($conn)));
        exit();
      }
    } else if (!empty($missingColumns)) {
      // Add only missing non-critical columns
      if (in_array('Signup_date', $missingColumns)) {
        mysqli_query($conn, "ALTER TABLE Manager_Details ADD COLUMN Signup_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP");
      }
    }
  }

  // Check if Email column exists in Hostel_Manager, if not add it
  $checkEmail = mysqli_query($conn, "SHOW COLUMNS FROM Hostel_Manager LIKE 'Email'");
  if (!$checkEmail) {
    error_log("Error checking Email column: " . mysqli_error($conn));
  } else if (mysqli_num_rows($checkEmail) == 0) {
    $alterResult = mysqli_query($conn, "ALTER TABLE Hostel_Manager ADD COLUMN Email VARCHAR(255) DEFAULT NULL");
    if (!$alterResult) {
      error_log("Error adding Email column: " . mysqli_error($conn));
    }
  }

  // Check if username already exists in Manager_Details
  $sql = "SELECT Username FROM Manager_Details WHERE Username=?";
  $stmt = mysqli_stmt_init($conn);
  if(!mysqli_stmt_prepare($stmt, $sql)){
    header("Location: ../signup_manager.php?error=sqlerror");
    exit();
  }
  else {
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    $resultCheck = mysqli_stmt_num_rows($stmt);
    if ($resultCheck > 0) {
      header("Location: ../signup_manager.php?error=userexists");
      exit();
    }
    mysqli_stmt_close($stmt);

    // Check if email already exists in Manager_Details
    $sqlEmail = "SELECT Email FROM Manager_Details WHERE Email=?";
    $stmtEmail = mysqli_stmt_init($conn);
    if(mysqli_stmt_prepare($stmtEmail, $sqlEmail)){
      mysqli_stmt_bind_param($stmtEmail, "s", $email);
      mysqli_stmt_execute($stmtEmail);
      mysqli_stmt_store_result($stmtEmail);
      if (mysqli_stmt_num_rows($stmtEmail) > 0) {
        header("Location: ../signup_manager.php?error=userexists");
        exit();
      }
      mysqli_stmt_close($stmtEmail);
    }

    // Split name into first and last name for Hostel_Manager table
    $nameParts = explode(' ', $name, 2);
    $fname = $nameParts[0];
    $lname = isset($nameParts[1]) ? $nameParts[1] : '';

    // Get a default hostel ID (use first available hostel or create a default one)
    $hostelQuery = "SELECT Hostel_id FROM Hostel LIMIT 1";
    $hostelResult = mysqli_query($conn, $hostelQuery);
    $hostelId = 1; // Default
    if ($hostelResult && $row = mysqli_fetch_assoc($hostelResult)) {
      $hostelId = $row['Hostel_id'];
    } else {
      // Create a default hostel if none exists
      mysqli_query($conn, "INSERT INTO Hostel (Hostel_name) VALUES ('Default Hostel')");
      $hostelId = mysqli_insert_id($conn);
    }

    // Hash password
    $hashedPwd = password_hash($password, PASSWORD_DEFAULT);

    // Insert into Manager_Details table
    $sqlDetails = "INSERT INTO Manager_Details (`Name`, `Phone_number`, Email, Username, Password) VALUES (?, ?, ?, ?, ?)";
    $stmtDetails = mysqli_stmt_init($conn);
    if(!mysqli_stmt_prepare($stmtDetails, $sqlDetails)){
      error_log("Error preparing Manager_Details insert: " . mysqli_error($conn));
      header("Location: ../signup_manager.php?error=sqlerror&msg=" . urlencode(mysqli_error($conn)));
      exit();
    }
    else {
      mysqli_stmt_bind_param($stmtDetails, "sssss", $name, $mobile, $email, $username, $hashedPwd);
      if(!mysqli_stmt_execute($stmtDetails)){
        error_log("Error executing Manager_Details insert: " . mysqli_stmt_error($stmtDetails));
        header("Location: ../signup_manager.php?error=sqlerror&msg=" . urlencode(mysqli_stmt_error($stmtDetails)));
        mysqli_stmt_close($stmtDetails);
        exit();
      }
      mysqli_stmt_close($stmtDetails);
    }

    // Insert into Hostel_Manager table for login functionality
    $sql = "INSERT INTO Hostel_Manager (Username, Fname, Lname, Mob_no, Email, Hostel_id, Pwd, Isadmin) VALUES (?, ?, ?, ?, ?, ?, ?, 0)";
    $stmt = mysqli_stmt_init($conn);
    if(!mysqli_stmt_prepare($stmt, $sql)){
      error_log("Error preparing Hostel_Manager insert: " . mysqli_error($conn));
      header("Location: ../signup_manager.php?error=sqlerror&msg=" . urlencode(mysqli_error($conn)));
      exit();
    }
    else {
      mysqli_stmt_bind_param($stmt, "sssssis", $username, $fname, $lname, $mobile, $email, $hostelId, $hashedPwd);
      if(!mysqli_stmt_execute($stmt)){
        error_log("Error executing Hostel_Manager insert: " . mysqli_stmt_error($stmt));
        header("Location: ../signup_manager.php?error=sqlerror&msg=" . urlencode(mysqli_stmt_error($stmt)));
        mysqli_stmt_close($stmt);
        exit();
      }
      mysqli_stmt_close($stmt);
      header("Location: ../signup_manager.php?signup=success");
      exit();
    }
  }
}
else {
  header("Location: ../signup_manager.php");
  exit();
}
