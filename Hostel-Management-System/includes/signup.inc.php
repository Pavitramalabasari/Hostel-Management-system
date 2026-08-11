<?php

if (isset($_POST['signup-submit'])) {

  require 'config.inc.php';

  $roll = isset($_POST['student_roll_no']) ? trim($_POST['student_roll_no']) : '';
  $fname = isset($_POST['student_fname']) ? trim($_POST['student_fname']) : '';
  $lname = isset($_POST['student_lname']) ? trim($_POST['student_lname']) : '';
  $mobile = isset($_POST['mobile_no']) ? trim($_POST['mobile_no']) : '';
  $dept = isset($_POST['department']) ? trim($_POST['department']) : '';
  $year = isset($_POST['year_of_study']) ? trim($_POST['year_of_study']) : '';
  $password = isset($_POST['pwd']) ? $_POST['pwd'] : '';
  $cnfpassword = isset($_POST['confirmpwd']) ? $_POST['confirmpwd'] : '';

  $roll_normalized = strtolower($roll);

  // Server-side validations
  $roll_pattern = "/^02fe(22|23|24|25|26)(bcs|bci|bme|bca|bee|bch|bcv)[0-9]{3}$/i";
  if (!preg_match($roll_pattern, $roll)) {
    header("Location: ../signup.php?error=invalidroll");
    exit();
  }

  if (!preg_match("/^[A-Z][a-zA-Z]*$/", $fname)) {
    header("Location: ../signup.php?error=invalidfname");
    exit();
  }

  if (!preg_match("/^[A-Z][a-zA-Z]*$/", $lname)) {
    header("Location: ../signup.php?error=invalidlname");
    exit();
  }

  if (!preg_match("/^[6-9][0-9]{9}$/", $mobile)) {
    header("Location: ../signup.php?error=invalidmobile");
    exit();
  }

  if (empty($dept)) {
    header("Location: ../signup.php?error=invaliddept");
    exit();
  }

  if (!preg_match("/^(2021|2022|2023|2024|2025|2026)$/", $year)) {
    header("Location: ../signup.php?error=invalidyear");
    exit();
  }

  if (!preg_match("/^(?=.*[A-Za-z])(?=.*\\d)[A-Za-z\\d]+$/", $password)) {
    header("Location: ../signup.php?error=invalidpassword");
    exit();
  }

  if ($password !== $cnfpassword) {
    header("Location: ../signup.php?error=passwordcheck");
    exit();
  }

  // Proceed
  $sql = "SELECT Student_id FROM Student WHERE Student_id=?";
  $stmt = mysqli_stmt_init($conn);
  if(!mysqli_stmt_prepare($stmt, $sql)){
    header("Location: ../signup.php?error=sqlerror");
    exit();
  }
  else {
    mysqli_stmt_bind_param($stmt, "s", $roll_normalized);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    $resultCheck = mysqli_stmt_num_rows($stmt);
    if ($resultCheck > 0) {
      header("Location: ../signup.php?error=userexists");
      exit();
    }
    else {
      $sql = "INSERT INTO Student (Student_id, Fname, Lname, Mob_no, Dept, Year_of_study, Pwd) VALUES (?, ?, ?, ?, ?, ?, ?)";
      $stmt = mysqli_stmt_init($conn);
      if(!mysqli_stmt_prepare($stmt, $sql)){
        header("Location: ../signup.php?error=sqlerror");
        exit();
      }
      else {

        $hashedPwd = password_hash($password, PASSWORD_DEFAULT);

        mysqli_stmt_bind_param($stmt, "sssssss", $roll_normalized, $fname, $lname, $mobile, $dept, $year, $hashedPwd);
        mysqli_stmt_execute($stmt);
        header("Location: ../index.php?signup=success");
        exit();
      }
    }
  }
  mysqli_stmt_close($stmt);
  mysqli_close($conn);

}
else {
  header("Location: ../signup.php");
  exit();
}
