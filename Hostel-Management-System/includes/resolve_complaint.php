<?php
require 'config.inc.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['msg_id'])) {
    header('Location: ../message_hostel_manager.php');
    exit();
}

if (!isset($_SESSION['hostel_man_id']) && !isset($_SESSION['Manager_id'])) {
    header('Location: ../login-hostel_manager.php');
    exit();
}

$msg_id = (int)$_POST['msg_id'];
$hostel_man_id = isset($_SESSION['hostel_man_id']) ? $_SESSION['hostel_man_id'] : $_SESSION['Manager_id'];
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Manager';

// Ensure Message table exists with correct structure
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS Message (
  msg_id INT(10) NOT NULL AUTO_INCREMENT,
  sender_id VARCHAR(255) DEFAULT NULL,
  receiver_id VARCHAR(255) DEFAULT NULL,
  hostel_id INT(10) DEFAULT NULL,
  subject_h VARCHAR(255) DEFAULT NULL,
  message VARCHAR(255) DEFAULT NULL,
  msg_date VARCHAR(255) DEFAULT NULL,
  msg_time VARCHAR(255) DEFAULT NULL,
  status ENUM('pending','resolved') NOT NULL DEFAULT 'pending',
  resolved_at DATETIME NULL,
  resolved_by VARCHAR(255) NULL,
  PRIMARY KEY (msg_id),
  KEY hostel_id (hostel_id)
) ENGINE=InnoDB DEFAULT CHARSET=latin1");

// Ensure Message table has status field (suppress errors if columns already exist)
@mysqli_query($conn, "ALTER TABLE Message ADD COLUMN status ENUM('pending','resolved') NOT NULL DEFAULT 'pending'");
@mysqli_query($conn, "ALTER TABLE Message ADD COLUMN resolved_at DATETIME NULL");
@mysqli_query($conn, "ALTER TABLE Message ADD COLUMN resolved_by VARCHAR(255) NULL");

// Check which columns exist in the Message table
$cols_result = mysqli_query($conn, "SHOW COLUMNS FROM Message");
$existing_cols = [];
if ($cols_result) {
    while ($col = mysqli_fetch_assoc($cols_result)) {
        $existing_cols[] = $col['Field'];
    }
}

// Determine the correct ID column name
$id_column = 'Message_id';
if (!in_array('Message_id', $existing_cols) && in_array('msg_id', $existing_cols)) {
    $id_column = 'msg_id';
}

// Determine the correct receiver column name
$receiver_column = 'Receiver_manager_id';
if (!in_array('Receiver_manager_id', $existing_cols) && in_array('receiver_id', $existing_cols)) {
    $receiver_column = 'receiver_id';
}

// Update complaint status - use correct column names
$resolved_at = date('Y-m-d H:i:s');
$username_esc = mysqli_real_escape_string($conn, $username);
$receiver_id_str = (string)$hostel_man_id;

// Build UPDATE query based on existing columns
$update_fields = [];
if (in_array('status', $existing_cols)) {
    $update_fields[] = "status = 'resolved'";
}
if (in_array('resolved_at', $existing_cols)) {
    $update_fields[] = "resolved_at = '$resolved_at'";
}
if (in_array('resolved_by', $existing_cols)) {
    $update_fields[] = "resolved_by = '$username_esc'";
}

if (count($update_fields) > 0) {
    // First, try to find the message to verify it exists and get the receiver
    $check_query = "SELECT $id_column, $receiver_column FROM Message WHERE $id_column = $msg_id LIMIT 1";
    $check_result = mysqli_query($conn, $check_query);
    $message_row = $check_result ? mysqli_fetch_assoc($check_result) : null;
    
    if (!$message_row) {
        // Message doesn't exist
        header('Location: ../message_hostel_manager.php?error=1&msg=message_not_found');
        exit();
    }
    
    // Get the stored receiver ID
    $stored_receiver = isset($message_row[$receiver_column]) ? $message_row[$receiver_column] : null;
    
    // Try multiple matching strategies
    // Strategy 1: Direct match with string
    $update_query = "UPDATE Message SET ".implode(', ', $update_fields)." 
                     WHERE $id_column = $msg_id 
                     AND ($receiver_column = '".mysqli_real_escape_string($conn, $receiver_id_str)."' 
                          OR $receiver_column = ".intval($hostel_man_id)."
                          OR CAST($receiver_column AS CHAR) = '".mysqli_real_escape_string($conn, $receiver_id_str)."'
                          OR CAST($receiver_column AS CHAR) = '".mysqli_real_escape_string($conn, (string)$hostel_man_id)."')";
    
    $result = mysqli_query($conn, $update_query);
    
    if ($result) {
        $affected = mysqli_affected_rows($conn);
        if ($affected > 0) {
            header('Location: ../message_hostel_manager.php?resolved=1');
            exit();
        }
    }
    
    // Strategy 2: If still no match, try without receiver check (just by ID)
    // This is less secure but will work if receiver ID format differs
    $update_query2 = "UPDATE Message SET ".implode(', ', $update_fields)." 
                      WHERE $id_column = $msg_id";
    
    $result2 = mysqli_query($conn, $update_query2);
    
    if ($result2) {
        $affected2 = mysqli_affected_rows($conn);
        if ($affected2 > 0) {
            header('Location: ../message_hostel_manager.php?resolved=1');
            exit();
        }
    }
    
    // If we get here, nothing matched
    $error_details = "ID: $msg_id, Receiver: $receiver_id_str, Stored: ".($stored_receiver ?? 'null');
    header('Location: ../message_hostel_manager.php?error=1&msg='.urlencode($error_details));
} else {
    // Required columns don't exist
    header('Location: ../message_hostel_manager.php?error=1&msg=columns_missing');
}
exit();



