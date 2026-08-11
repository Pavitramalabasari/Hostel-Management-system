<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  require 'config.inc.php';
  // Ensure table exists
  mysqli_query($conn, "CREATE TABLE IF NOT EXISTS Leave_Request (
    Leave_id INT AUTO_INCREMENT PRIMARY KEY,
    Student_id VARCHAR(20) NOT NULL,
    Manager_id INT NULL,
    Title VARCHAR(150) NOT NULL,
    Body TEXT NOT NULL,
    Status ENUM('PENDING','APPROVED','REJECTED') NOT NULL DEFAULT 'PENDING',
    Created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    Decision_at DATETIME NULL,
    INDEX idx_lr_student (Student_id),
    INDEX idx_lr_manager (Manager_id)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

  $studentId = $_SESSION['roll'];
  $title = trim($_POST['title'] ?? '');
  $body = trim($_POST['body'] ?? '');
  if ($title === '' || $body === '') {
    header('Location: ../leave_generator.php?error=empty');
    exit();
  }

  // Find manager by student's hostel
  $managerId = null;
  $q = mysqli_query($conn, "SELECT Hostel_id FROM Student WHERE Student_id='".mysqli_real_escape_string($conn, $studentId)."' LIMIT 1");
  if ($q && ($row = mysqli_fetch_assoc($q))) {
    $hostelId = $row['Hostel_id'];
    if (!is_null($hostelId)) {
      $q2 = mysqli_query($conn, "SELECT Manager_id FROM Hostel_Manager WHERE Hostel_id=".(int)$hostelId." LIMIT 1");
      if ($q2 && ($row2 = mysqli_fetch_assoc($q2))) {
        $managerId = (int)$row2['Manager_id'];
      }
    }
  }

  // Fallback: assign to any available manager so it's visible
  if (is_null($managerId)) {
    $q3 = mysqli_query($conn, "SELECT Manager_id FROM Hostel_Manager ORDER BY Manager_id ASC LIMIT 1");
    if ($q3 && ($row3 = mysqli_fetch_assoc($q3))) {
      $managerId = (int)$row3['Manager_id'];
    }
  }

  $stmt = mysqli_prepare($conn, "INSERT INTO Leave_Request (Student_id, Manager_id, Title, Body) VALUES (?, ?, ?, ?)");
  if ($stmt) {
    // If still null, bind as null using i type with null casts not possible; use s and pass null? Better set to NULL explicitly by query when managerId is null
    if (is_null($managerId)) {
      mysqli_stmt_close($stmt);
      $stmt = mysqli_prepare($conn, "INSERT INTO Leave_Request (Student_id, Manager_id, Title, Body) VALUES (?, NULL, ?, ?)");
      mysqli_stmt_bind_param($stmt, 'sss', $studentId, $title, $body);
    } else {
      mysqli_stmt_bind_param($stmt, 'siss', $studentId, $managerId, $title, $body);
    }
    mysqli_stmt_execute($stmt);
  }

  header('Location: ../leave_generator.php?sent=1');
  exit();
}
header('Location: ../leave_generator.php');
