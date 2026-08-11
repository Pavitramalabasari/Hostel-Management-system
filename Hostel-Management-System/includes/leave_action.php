<?php
require 'config.inc.php';
require_once __DIR__.'/email_notify.php';
$leaveId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$action = isset($_GET['action']) ? strtolower($_GET['action']) : '';
if ($leaveId <= 0 || !in_array($action, ['approve','reject'], true)) {
  header('Location: ../leave_requests.php');
  exit();
}

// Find manager id from session
$managerId = null;
$managerUsername = null;
if (isset($_SESSION['username'])) {
  $u = mysqli_real_escape_string($conn, $_SESSION['username']);
  $r = mysqli_query($conn, "SELECT Manager_id, Username FROM Hostel_Manager WHERE Username='$u' LIMIT 1");
  if ($r && ($row = mysqli_fetch_assoc($r))) {
    $managerId = (int)$row['Manager_id'];
    $managerUsername = $row['Username'];
  }
}
if (is_null($managerId)) {
  header('Location: ../home_manager.php');
  exit();
}

// Ensure history table exists
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS Leave_History (
  History_id INT AUTO_INCREMENT PRIMARY KEY,
  Leave_id INT NOT NULL,
  Manager_id INT NULL,
  Action ENUM('APPROVED','REJECTED','CREATED') NOT NULL,
  Note VARCHAR(255) NULL,
  Created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_hist_leave (Leave_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$status = $action === 'approve' ? 'APPROVED' : 'REJECTED';

// Update main record
$stmt = mysqli_prepare($conn, "UPDATE Leave_Request SET Status=?, Decision_at=NOW(), Manager_id=IFNULL(Manager_id, ?) WHERE Leave_id=?");
mysqli_stmt_bind_param($stmt, 'sii', $status, $managerId, $leaveId);
mysqli_stmt_execute($stmt);

// Insert history
$note = $status . ' by ' . $managerUsername;
$h = mysqli_prepare($conn, "INSERT INTO Leave_History (Leave_id, Manager_id, Action, Note) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($h, 'iiss', $leaveId, $managerId, $status, $note);
mysqli_stmt_execute($h);

// On approval, email parent using details on file
if ($status === 'APPROVED') {
  // Fetch leave details
  $lr = mysqli_query($conn, "SELECT Student_id, Title, Body, Created_at FROM Leave_Request WHERE Leave_id=".(int)$leaveId." LIMIT 1");
  if ($lr && ($lrow = mysqli_fetch_assoc($lr))) {
    $studentId = $lrow['Student_id'];
    $reasonTitle = $lrow['Title'];
    $reasonBody = $lrow['Body'];

    // Fetch student name
    $s = mysqli_query($conn, "SELECT Fname, Lname FROM Student WHERE Student_id='".mysqli_real_escape_string($conn, $lrow['Student_id'])."' LIMIT 1");
    $studentName = $lrow['Student_id'];
    if ($s && ($srow = mysqli_fetch_assoc($s))) {
      $studentName = trim($srow['Fname'].' '.$srow['Lname']);
    }

    // Fetch parent email
    $pe = mysqli_query($conn, "SELECT Parent_email FROM Parent_Details WHERE Student_id='".mysqli_real_escape_string($conn, $lrow['Student_id'])."' LIMIT 1");
    if ($pe && ($prow = mysqli_fetch_assoc($pe))) {
      $parentEmail = trim((string)$prow['Parent_email']);
      if ($parentEmail !== '') {
        // Compose professional HTML email
        $subject = 'Leave Approval Notice - '.$studentName.' ('.$studentId.')';
        $html = '<html><body style="font-family:Segoe UI,Roboto,Helvetica,Arial,sans-serif;color:#222;">'
              . '<div style="max-width:640px;margin:0 auto;border:1px solid #eee;border-radius:8px;overflow:hidden">'
              . '<div style="background:#175bd4;color:#fff;padding:16px 20px;"><h2 style="margin:0;font-weight:600;">KLE Tech Hostel</h2>'
              . '<div style="opacity:.9">Leave Request Approved</div></div>'
              . '<div style="padding:20px">'
              . '<p>Dear Parent/Guardian,</p>'
              . '<p>This is to inform you that the leave request for your ward has been <strong>approved</strong>. Details are provided below.</p>'
              . '<table style="width:100%;border-collapse:collapse;margin-top:8px">'
              . '<tr><th style="text-align:left;padding:8px;border-bottom:1px solid #eee;width:38%">Student Name</th><td style="padding:8px;border-bottom:1px solid #eee">'.htmlspecialchars($studentName).'</td></tr>'
              . '<tr><th style="text-align:left;padding:8px;border-bottom:1px solid #eee">Roll Number</th><td style="padding:8px;border-bottom:1px solid #eee">'.htmlspecialchars($studentId).'</td></tr>'
              . '<tr><th style="text-align:left;padding:8px;border-bottom:1px solid #eee">Subject</th><td style="padding:8px;border-bottom:1px solid #eee">'.htmlspecialchars($reasonTitle).'</td></tr>'
              . '<tr><th style="text-align:left;padding:8px;border-bottom:1px solid #eee;vertical-align:top">Reason</th><td style="padding:8px;border-bottom:1px solid #eee;white-space:pre-wrap">'.nl2br(htmlspecialchars($reasonBody)).'</td></tr>'
              . '</table>'
              . '<p style="margin-top:16px">Kindly note the approval and make necessary arrangements.</p>'
              . '<p style="color:#666;font-size:12px;margin-top:24px;">This is an automated message from KLE Tech Hostel.</p>'
              . '</div></div></body></html>';
        @send_email($parentEmail, $subject, $html);
      }
    }
  }
}

header('Location: ../leave_requests.php');
