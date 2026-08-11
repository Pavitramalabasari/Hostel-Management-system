<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: ../services.php');
  exit();
}
require 'config.inc.php';

$studentId = isset($_SESSION['roll']) ? $_SESSION['roll'] : null;
if (!$studentId) { header('Location: ../index.php'); exit(); }

$type = $_POST['type'] ?? 'attached';
$floor = (int)($_POST['floor'] ?? 1);
$room = (int)($_POST['room'] ?? 1);
$bed = (int)($_POST['bed'] ?? 1);
$parent_name = trim($_POST['parent_name'] ?? '');
$parent_email = trim($_POST['parent_email'] ?? '');
$address = trim($_POST['address'] ?? '');

if ($parent_name === '' || $parent_email === '' || $address === '') {
  header('Location: ../parents_details.php?type='.urlencode($type).'&floor='.$floor.'&room='.$room.'&bed='.$bed.'&err=empty');
  exit();
}

// Ensure table exists and has Parent_email
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS Parent_Details (
  Id INT AUTO_INCREMENT PRIMARY KEY,
  Student_id VARCHAR(20) NOT NULL UNIQUE,
  Parent_name VARCHAR(100) NOT NULL,
  Parent_phone VARCHAR(15) NULL,
  Parent_email VARCHAR(150) NULL,
  Address TEXT NOT NULL,
  Created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  Updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
mysqli_query($conn, "ALTER TABLE Parent_Details ADD COLUMN Parent_email VARCHAR(150) NULL");

// Upsert parent details
$ins = mysqli_prepare($conn, "INSERT INTO Parent_Details (Student_id, Parent_name, Parent_email, Address) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE Parent_name=VALUES(Parent_name), Parent_email=VALUES(Parent_email), Address=VALUES(Address)");
mysqli_stmt_bind_param($ins, 'ssss', $studentId, $parent_name, $parent_email, $address);
mysqli_stmt_execute($ins);

// Proceed to booking and request email delivery
header('Location: book_bed.php?type='.urlencode($type).'&floor='.$floor.'&room='.$room.'&bed='.$bed.'&send_email=1&pemail='.urlencode($parent_email));


