<?php
require 'includes/config.inc.php';

// Ensure Message table exists with correct structure
// First, check what columns exist
$table_check = mysqli_query($conn, "SHOW TABLES LIKE 'Message'");
if (!$table_check || mysqli_num_rows($table_check) == 0) {
    // Table doesn't exist, create it
    mysqli_query($conn, "CREATE TABLE Message (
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
} else {
    // Table exists, check and add missing columns one by one
    $cols_result = mysqli_query($conn, "SHOW COLUMNS FROM Message");
    $existing_cols = [];
    if ($cols_result) {
        while ($col = mysqli_fetch_assoc($cols_result)) {
            $existing_cols[] = $col['Field'];
        }
    }
    
    // Add missing columns
    if (!in_array('sender_id', $existing_cols)) {
        mysqli_query($conn, "ALTER TABLE Message ADD COLUMN sender_id VARCHAR(255) DEFAULT NULL");
    }
    if (!in_array('receiver_id', $existing_cols)) {
        mysqli_query($conn, "ALTER TABLE Message ADD COLUMN receiver_id VARCHAR(255) DEFAULT NULL");
    }
    if (!in_array('status', $existing_cols)) {
        mysqli_query($conn, "ALTER TABLE Message ADD COLUMN status ENUM('pending','resolved') NOT NULL DEFAULT 'pending'");
    }
    if (!in_array('resolved_at', $existing_cols)) {
        mysqli_query($conn, "ALTER TABLE Message ADD COLUMN resolved_at DATETIME NULL");
    }
    if (!in_array('resolved_by', $existing_cols)) {
        mysqli_query($conn, "ALTER TABLE Message ADD COLUMN resolved_by VARCHAR(255) NULL");
    }
}

if (!isset($_SESSION['roll'])) {
    header('Location: index.php');
    exit();
}

$roll_no = $_SESSION['roll'];
$success_msg = '';
$error_msg = '';

// Check for success message
if (isset($_GET['success']) && $_GET['success'] == '1') {
    $success_msg = 'Complaint submitted successfully!';
}

// Handle complaint submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_complaint'])) {
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if ($subject === '' || $message === '') {
        $error_msg = 'Please fill in all fields.';
    } else {
        // Try to get student's hostel manager
        $hostel_id = null;
        $hostel_man_id = null;
        
        // First, check if student has Hostel_id in Student table
        $student_query = "SELECT Hostel_id FROM Student WHERE Student_id = '".mysqli_real_escape_string($conn, $roll_no)."' LIMIT 1";
        $student_result = mysqli_query($conn, $student_query);
        $student_row = $student_result ? mysqli_fetch_assoc($student_result) : null;
        
        if ($student_row && isset($student_row['Hostel_id']) && !is_null($student_row['Hostel_id'])) {
            $hostel_id = (int)$student_row['Hostel_id'];
        }
        
        // If no hostel_id found, check if student has a booking (they might have booked but Hostel_id not updated)
        if (is_null($hostel_id)) {
            $booking_query = "SELECT Type FROM Bed_Booking WHERE Student_id = '".mysqli_real_escape_string($conn, $roll_no)."' LIMIT 1";
            $booking_result = mysqli_query($conn, $booking_query);
            if ($booking_result && mysqli_num_rows($booking_result) > 0) {
                // Student has a booking, but we don't know which specific hostel
                // Assign to first available manager
                $hostel_id = 1; // Default to hostel 1, or we can use NULL
            }
        }
        
        // Find hostel manager (try both Hostel_man_id and Manager_id columns)
        if (!is_null($hostel_id)) {
            // Try Hostel_man_id first (actual column name)
            $hm_query = "SELECT Hostel_man_id FROM Hostel_Manager WHERE Hostel_id = $hostel_id LIMIT 1";
            $hm_result = mysqli_query($conn, $hm_query);
            $hm_row = $hm_result ? mysqli_fetch_assoc($hm_result) : null;
            if ($hm_row && isset($hm_row['Hostel_man_id'])) {
                $hostel_man_id = $hm_row['Hostel_man_id'];
            } else {
                // Try Manager_id as fallback (if column exists)
                $hm_query2 = "SELECT Manager_id FROM Hostel_Manager WHERE Hostel_id = $hostel_id LIMIT 1";
                $hm_result2 = mysqli_query($conn, $hm_query2);
                $hm_row2 = $hm_result2 ? mysqli_fetch_assoc($hm_result2) : null;
                if ($hm_row2 && isset($hm_row2['Manager_id'])) {
                    $hostel_man_id = $hm_row2['Manager_id'];
                }
            }
        }
        
        // Fallback: assign to any available manager if no specific manager found
        if (is_null($hostel_man_id)) {
            // Try Hostel_man_id first
            $fallback_query = "SELECT Hostel_man_id, Hostel_id FROM Hostel_Manager ORDER BY Hostel_man_id ASC LIMIT 1";
            $fallback_result = mysqli_query($conn, $fallback_query);
            if ($fallback_result && ($fallback_row = mysqli_fetch_assoc($fallback_result))) {
                $hostel_man_id = $fallback_row['Hostel_man_id'];
                if (is_null($hostel_id)) {
                    $hostel_id = (int)$fallback_row['Hostel_id'];
                }
            } else {
                // Try Manager_id as fallback
                $fallback_query2 = "SELECT Manager_id, Hostel_id FROM Hostel_Manager ORDER BY Manager_id ASC LIMIT 1";
                $fallback_result2 = mysqli_query($conn, $fallback_query2);
                if ($fallback_result2 && ($fallback_row2 = mysqli_fetch_assoc($fallback_result2))) {
                    $hostel_man_id = $fallback_row2['Manager_id'];
                    if (is_null($hostel_id)) {
                        $hostel_id = (int)$fallback_row2['Hostel_id'];
                    }
                }
            }
        }
        
        if ($hostel_man_id && $hostel_id) {
            $today_date = date("Y-m-d");
            $time = date("h:i A");
            
            $subject_esc = mysqli_real_escape_string($conn, $subject);
            // Truncate message to 255 characters if needed (Message.message is varchar(255))
            $message_esc = mysqli_real_escape_string($conn, substr($message, 0, 255));
            
            // Convert Hostel_man_id to string for receiver_id (which is varchar)
            $receiver_id = (string)$hostel_man_id;
            
            // Ensure columns exist before inserting
            $cols_result = mysqli_query($conn, "SHOW COLUMNS FROM Message");
            $existing_cols = [];
            if ($cols_result) {
                while ($col = mysqli_fetch_assoc($cols_result)) {
                    $existing_cols[] = $col['Field'];
                }
            }
            
            // Build INSERT query using the actual column names
            $columns = [];
            $values = [];
            
            // Use the correct column names from the table
            if (in_array('Sender_student_id', $existing_cols)) {
                $columns[] = 'Sender_student_id';
                $values[] = "'".mysqli_real_escape_string($conn, $roll_no)."'";
            } elseif (in_array('sender_id', $existing_cols)) {
                $columns[] = 'sender_id';
                $values[] = "'".mysqli_real_escape_string($conn, $roll_no)."'";
            }
            
            if (in_array('Receiver_manager_id', $existing_cols)) {
                $columns[] = 'Receiver_manager_id';
                $values[] = "'".mysqli_real_escape_string($conn, $receiver_id)."'";
            } elseif (in_array('receiver_id', $existing_cols)) {
                $columns[] = 'receiver_id';
                $values[] = "'".mysqli_real_escape_string($conn, $receiver_id)."'";
            }
            
            // Message column (capital M)
            if (in_array('Message', $existing_cols)) {
                $columns[] = 'Message';
                // Combine subject and message
                $full_message = $subject_esc . "\n\n" . $message_esc;
                $values[] = "'".mysqli_real_escape_string($conn, substr($full_message, 0, 255))."'";
            } elseif (in_array('message', $existing_cols)) {
                $columns[] = 'message';
                $values[] = "'".mysqli_real_escape_string($conn, substr($message_esc, 0, 255))."'";
            }
            
            // Created_at timestamp
            if (in_array('Created_at', $existing_cols)) {
                $columns[] = 'Created_at';
                $values[] = "'".date('Y-m-d H:i:s')."'";
            }
            
            // Status
            if (in_array('status', $existing_cols)) {
                $columns[] = 'status';
                $values[] = "'pending'";
            }
            
            // Check if we have essential columns
            if (count($columns) >= 3) { // At least sender, receiver, and message
                $insert_query = "INSERT INTO Message (".implode(', ', $columns).") VALUES (".implode(', ', $values).")";
                $result = mysqli_query($conn, $insert_query);
                
                if ($result) {
                    // Verify the insert worked by checking the last inserted ID
                    $inserted_id = mysqli_insert_id($conn);
                    if ($inserted_id > 0) {
                        // Reload page to show the new complaint
                        header('Location: message_user.php?success=1');
                        exit();
                    } else {
                        $error_msg = 'Complaint submitted but could not verify. Please refresh the page.';
                    }
                } else {
                    $error_msg = 'Error submitting complaint: ' . mysqli_error($conn);
                }
            } else {
                $error_msg = 'Error: Required columns missing. Available columns: ' . implode(', ', $existing_cols);
            }
        } else {
            $error_msg = 'No hostel manager available. Please contact administration.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>Raise Complaint</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta charset="utf-8">
	<link rel="stylesheet" href="web_home/css_home/bootstrap.css">
	<link rel="stylesheet" href="web_home/css_home/style.css" type="text/css" media="all" />
	<link rel="stylesheet" href="web_home/css_home/fontawesome-all.css">
	<style>
	.card-header{padding:15px;font-size:30px}
	.card-body{padding:15px}
	.card-footer{text-align:left;padding:15px}
	.complaint-form{background:#fff;border-radius:12px;box-shadow:0 10px 24px rgba(0,0,0,.08);padding:24px;margin-bottom:30px}
	.status-badge{padding:6px 12px;border-radius:20px;font-size:12px;font-weight:600;display:inline-block}
	.status-pending{background:#fff3cd;color:#856404}
	.status-resolved{background:#d4edda;color:#155724}
	.alert-success{background:#d4edda;color:#155724;padding:12px;border-radius:8px;margin-bottom:20px}
	.alert-error{background:#f8d7da;color:#721c24;padding:12px;border-radius:8px;margin-bottom:20px}
	</style>
</head>
<body>
<div class="inner-page-banner" id="home">
	<header>
		<div class="container agile-banner_nav">
			<?php include 'includes/nav_student.php'; ?>
		</div>
	</header>
</div>

<div class="container py-5">
	<h2 class="heading text-capitalize mb-sm-5 mb-4">Raise Complaint</h2>
	
	<?php if ($success_msg): ?>
		<div class="alert-success"><?php echo htmlspecialchars($success_msg); ?></div>
	<?php endif; ?>
	
	<?php if ($error_msg): ?>
		<div class="alert-error"><?php echo htmlspecialchars($error_msg); ?></div>
	<?php endif; ?>
	
	<!-- Complaint Form -->
	<div class="complaint-form">
		<h4 class="mb-3">Submit New Complaint</h4>
		<form method="post" action="">
			<div class="form-group">
				<label>Subject</label>
				<input type="text" name="subject" class="form-control" required placeholder="Enter complaint subject">
			</div>
			<div class="form-group">
				<label>Complaint Details</label>
				<textarea name="message" class="form-control" rows="5" required placeholder="Describe your complaint in detail..."></textarea>
			</div>
			<button type="submit" name="submit_complaint" class="btn btn-primary">Submit Complaint</button>
		</form>
	</div>
	
	<!-- My Complaints -->
	<h4 class="mb-3 mt-5">My Complaints</h4>
	<?php
	// Query to get all complaints from this student - use correct column names
	$query = "SELECT * FROM Message WHERE Sender_student_id = '".mysqli_real_escape_string($conn, $roll_no)."' OR sender_id = '".mysqli_real_escape_string($conn, $roll_no)."' ORDER BY Created_at DESC, Message_id DESC";
	$result = mysqli_query($conn, $query);
	
	if ($result && mysqli_num_rows($result) > 0) {
		while ($row = mysqli_fetch_assoc($result)) {
			$status = isset($row['status']) ? $row['status'] : 'pending';
			$status_class = $status === 'resolved' ? 'status-resolved' : 'status-pending';
			$status_text = ucfirst($status);
			
			// Get message content - could be in Message column or message column
			$message_content = isset($row['Message']) ? $row['Message'] : (isset($row['message']) ? $row['message'] : '');
			
			// Extract subject if message contains it (format: "Subject\n\nMessage")
			$subject = '';
			if (strpos($message_content, "\n\n") !== false) {
				$parts = explode("\n\n", $message_content, 2);
				$subject = $parts[0];
				$message_content = isset($parts[1]) ? $parts[1] : $message_content;
			}
			
			// Get created date
			$created = isset($row['Created_at']) ? $row['Created_at'] : (isset($row['msg_date']) ? $row['msg_date'] : '');
			?>
			<div class="card mb-3">
				<div class="card-header">
					<b><?php echo htmlspecialchars($subject ? $subject : 'Complaint'); ?></b>
					<span class="status-badge <?php echo $status_class; ?>" style="float:right;">
						<?php echo $status_text; ?>
					</span>
				</div>
				<div class="card-body"><?php echo nl2br(htmlspecialchars($message_content)); ?></div>
				<div class="card-footer">
					Submitted: <?php echo htmlspecialchars($created); ?>
					<?php if ($status === 'resolved' && isset($row['resolved_at'])): ?>
						<span style="float:right;">Resolved: <?php echo htmlspecialchars($row['resolved_at']); ?></span>
					<?php endif; ?>
				</div>
			</div>
			<?php
		}
	} else {
		?>
		<div class="alert alert-info">You haven't submitted any complaints yet.</div>
		<?php
	}
	?>
</div>

<footer class="py-5">
	<div class="container py-md-5">
		<div class="footer-logo mb-5 text-center">
			<a class="navbar-brand" href="https://www.kletech.ac.in/belagavi/" target="_blank">KLE Tech <span class="display"> Belagavi</span></a>
		</div>
	</div>
</footer>

<script type="text/javascript" src="web_home/js/jquery-2.2.3.min.js"></script>
<script type="text/javascript" src="web_home/js/bootstrap.js"></script>
</body>
</html>
