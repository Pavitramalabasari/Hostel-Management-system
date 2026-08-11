<?php
require 'config.inc.php';
require_once __DIR__.'/email_notify.php';
$type = isset($_GET['type']) ? $_GET['type'] : 'attached';
$floor = isset($_GET['floor']) ? (int)$_GET['floor'] : 1;
$room = isset($_GET['room']) ? (int)$_GET['room'] : 1;
$bed = isset($_GET['bed']) ? (int)$_GET['bed'] : 1;
$studentId = isset($_SESSION['roll']) ? $_SESSION['roll'] : null;
$sendEmail = isset($_GET['send_email']) && (int)$_GET['send_email'] === 1;
$parentEmail = isset($_GET['pemail']) ? $_GET['pemail'] : '';
if (!$studentId) {
  header('Location: ../index.php');
  exit();
}

// Ensure tables and constraint
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS Room_State (
  Type ENUM('attached','non-attached') NOT NULL,
  Floor INT NOT NULL,
  Room INT NOT NULL,
  Total_beds INT NOT NULL,
  Unlocked TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (Type, Floor, Room)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS Bed_Booking (
  Id INT AUTO_INCREMENT PRIMARY KEY,
  Type ENUM('attached','non-attached') NOT NULL,
  Floor INT NOT NULL,
  Room INT NOT NULL,
  Bed INT NOT NULL,
  Student_id VARCHAR(20) NOT NULL,
  Created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_bed (Type, Floor, Room, Bed)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
mysqli_query($conn, "ALTER TABLE Bed_Booking ADD UNIQUE KEY uq_student (Student_id)");
// Email log
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS Email_Log (
  Id INT AUTO_INCREMENT PRIMARY KEY,
  Student_id VARCHAR(20) NOT NULL,
  Email VARCHAR(200) NOT NULL,
  Subject VARCHAR(200) NOT NULL,
  Body TEXT NOT NULL,
  Success TINYINT(1) NOT NULL DEFAULT 0,
  Created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$t = mysqli_real_escape_string($conn, $type);

// Block if student already has a booking
$has = mysqli_query($conn, "SELECT 1 FROM Bed_Booking WHERE Student_id='".mysqli_real_escape_string($conn,$studentId)."' LIMIT 1");
if ($has && mysqli_num_rows($has) > 0) {
  header('Location: ../room.php?type='.$type.'&floor='.$floor.'&room='.$room.'&err=alreadybooked');
  exit();
}

// Check room state
$rs = mysqli_query($conn, "SELECT Total_beds, Unlocked FROM Room_State WHERE Type='$t' AND Floor=$floor AND Room=$room LIMIT 1");
$state = $rs ? mysqli_fetch_assoc($rs) : null;
if (!$state || (int)$state['Unlocked'] !== 1) {
  header('Location: ../room.php?type='.$type.'&floor='.$floor.'&room='.$room.'&err=locked');
  exit();
}
$total = (int)$state['Total_beds'];
if ($bed < 1 || $bed > $total) {
  header('Location: ../room.php?type='.$type.'&floor='.$floor.'&room='.$room.'&err=invalidbed');
  exit();
}

// Check if bed already booked
$chk = mysqli_query($conn, "SELECT 1 FROM Bed_Booking WHERE Type='$t' AND Floor=$floor AND Room=$room AND Bed=$bed");
if ($chk && mysqli_num_rows($chk) > 0) {
  header('Location: ../room.php?type='.$type.'&floor='.$floor.'&room='.$room.'&err=already');
  exit();
}

// Insert booking
$ins = mysqli_prepare($conn, "INSERT INTO Bed_Booking (Type, Floor, Room, Bed, Student_id) VALUES (?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($ins, 'siiis', $type, $floor, $room, $bed, $studentId);
$ok = mysqli_stmt_execute($ins);

$emailFlag = -1; // -1 not attempted, 0 failed/disabled, 1 success
if ($ok) {
  // If room now full, unlock next
  $cntq = mysqli_query($conn, "SELECT COUNT(*) c FROM Bed_Booking WHERE Type='$t' AND Floor=$floor AND Room=$room");
  $occ = ($cntq && ($cr = mysqli_fetch_assoc($cntq))) ? (int)$cr['c'] : 0;
  if ($occ >= $total) {
    $nextRoom = $room + 1;
    if (($room >= 1 && $room < 5) || ($room >= 6 && $room < 10)) {
      mysqli_query($conn, "UPDATE Room_State SET Unlocked=1 WHERE Type='$t' AND Floor=$floor AND Room=$nextRoom");
    }
  }
  // Optional email notification to parent
  if ($sendEmail && $parentEmail) {
    // Fetch student name for email
    $srow = ['Fname'=>'Student','Lname'=>''];
    $sr = mysqli_query($conn, "SELECT Fname, Lname FROM Student WHERE Student_id='".mysqli_real_escape_string($conn,$studentId)."' LIMIT 1");
    if ($sr && ($tmp = mysqli_fetch_assoc($sr))) { $srow = $tmp; }
    $studentName = trim($srow['Fname'].' '.$srow['Lname']);

    $roomCode = $floor.str_pad($room,2,'0',STR_PAD_LEFT);
    $subject = 'Hostel Room Booking Confirmation - '.$studentName.' ('.$studentId.')';
    $html = '<html><body style="font-family:Segoe UI,Roboto,Helvetica,Arial,sans-serif;color:#222;">'
          . '<div style="max-width:640px;margin:0 auto;border:1px solid #eee;border-radius:8px;overflow:hidden">'
          . '<div style="background:#175bd4;color:#fff;padding:16px 20px;"><h2 style="margin:0;font-weight:600;">KLE Tech Hostel</h2>'
          . '<div style="opacity:.9">Booking Confirmation</div></div>'
          . '<div style="padding:20px">'
          . '<p>Dear Parent/Guardian,</p>'
          . '<p>Your ward has successfully booked a hostel room. Below are the details:</p>'
          . '<table style="width:100%;border-collapse:collapse;margin-top:8px">'
          . '<tr><th style="text-align:left;padding:8px;border-bottom:1px solid #eee;width:38%">Student Name</th><td style="padding:8px;border-bottom:1px solid #eee">'.htmlspecialchars($studentName).'</td></tr>'
          . '<tr><th style="text-align:left;padding:8px;border-bottom:1px solid #eee">Roll Number</th><td style="padding:8px;border-bottom:1px solid #eee">'.htmlspecialchars($studentId).'</td></tr>'
          . '<tr><th style="text-align:left;padding:8px;border-bottom:1px solid #eee">Room Type</th><td style="padding:8px;border-bottom:1px solid #eee">'.htmlspecialchars($type).'</td></tr>'
          . '<tr><th style="text-align:left;padding:8px;border-bottom:1px solid #eee">Floor</th><td style="padding:8px;border-bottom:1px solid #eee">'.(int)$floor.'</td></tr>'
          . '<tr><th style="text-align:left;padding:8px;border-bottom:1px solid #eee">Room Number</th><td style="padding:8px;border-bottom:1px solid #eee">'.htmlspecialchars($roomCode).'</td></tr>'
          . '<tr><th style="text-align:left;padding:8px;border-bottom:1px solid #eee">Bed</th><td style="padding:8px;border-bottom:1px solid #eee">'.(int)$bed.'</td></tr>'
          . '</table>'
          . '<p style="margin-top:16px">If you have any questions, please reply to this email.</p>'
          . '<p style="color:#666;font-size:12px;margin-top:24px;">This is an automated confirmation from KLE Tech Hostel.</p>'
          . '</div></div></body></html>';
    $sent = send_email($parentEmail, $subject, $html);
    $emailFlag = $sent ? 1 : 0;
    // Log
    $lp = mysqli_prepare($conn, "INSERT INTO Email_Log (Student_id, Email, Subject, Body, Success) VALUES (?, ?, ?, ?, ?)");
    $succ = $sent ? 1 : 0;
    mysqli_stmt_bind_param($lp, 'ssssi', $studentId, $parentEmail, $subject, $html, $succ);
    mysqli_stmt_execute($lp);
  }
  header('Location: ../room.php?type='.$type.'&floor='.$floor.'&room='.$room.'&ok=1&email='.(int)max(0,$emailFlag));
  exit();
}

header('Location: ../room.php?type='.$type.'&floor='.$floor.'&room='.$room.'&err=fail');


