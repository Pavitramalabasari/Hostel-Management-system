<?php
require 'includes/config.inc.php';

// Ensure Message table exists - check if it exists first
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
    // Table exists, add missing columns
    $cols_check = mysqli_query($conn, "SHOW COLUMNS FROM Message LIKE 'sender_id'");
    if (!$cols_check || mysqli_num_rows($cols_check) == 0) {
        mysqli_query($conn, "ALTER TABLE Message ADD COLUMN sender_id VARCHAR(255) DEFAULT NULL AFTER msg_id");
    }
    $cols_check2 = mysqli_query($conn, "SHOW COLUMNS FROM Message LIKE 'receiver_id'");
    if (!$cols_check2 || mysqli_num_rows($cols_check2) == 0) {
        mysqli_query($conn, "ALTER TABLE Message ADD COLUMN receiver_id VARCHAR(255) DEFAULT NULL AFTER sender_id");
    }
    $cols_check3 = mysqli_query($conn, "SHOW COLUMNS FROM Message LIKE 'status'");
    if (!$cols_check3 || mysqli_num_rows($cols_check3) == 0) {
        mysqli_query($conn, "ALTER TABLE Message ADD COLUMN status ENUM('pending','resolved') NOT NULL DEFAULT 'pending'");
    }
    $cols_check4 = mysqli_query($conn, "SHOW COLUMNS FROM Message LIKE 'resolved_at'");
    if (!$cols_check4 || mysqli_num_rows($cols_check4) == 0) {
        mysqli_query($conn, "ALTER TABLE Message ADD COLUMN resolved_at DATETIME NULL");
    }
    $cols_check5 = mysqli_query($conn, "SHOW COLUMNS FROM Message LIKE 'resolved_by'");
    if (!$cols_check5 || mysqli_num_rows($cols_check5) == 0) {
        mysqli_query($conn, "ALTER TABLE Message ADD COLUMN resolved_by VARCHAR(255) NULL");
    }
}

if (!isset($_SESSION['hostel_man_id']) && !isset($_SESSION['Manager_id'])) {
    header('Location: login-hostel_manager.php');
    exit();
}

$hostel_man_id = isset($_SESSION['hostel_man_id']) ? $_SESSION['hostel_man_id'] : $_SESSION['Manager_id'];
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Manager';
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>Complaints</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta charset="utf-8">
	<link rel="stylesheet" href="web_home/css_home/bootstrap.css">
	<link rel="stylesheet" href="web_home/css_home/style.css" type="text/css" media="all" />
	<link rel="stylesheet" href="web_home/css_home/fontawesome-all.css">
	<style>
	.card-header{padding:15px;font-size:30px}
	.card-body{padding:15px}
	.card-footer{text-align:left;padding:15px}
	.status-badge{padding:6px 12px;border-radius:20px;font-size:12px;font-weight:600;display:inline-block}
	.status-pending{background:#fff3cd;color:#856404}
	.status-resolved{background:#d4edda;color:#155724}
	.btn-resolve{margin-top:10px}
	</style>
</head>
<body>
<div class="inner-page-banner" id="home">
	<header>
		<div class="container agile-banner_nav">
			<nav class="navbar navbar-expand-lg navbar-light bg-light">
				<h1><a class="navbar-brand" href="home_manager.php">KLE Tech <span class="display"></span></a></h1>
				<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
					<span class="navbar-toggler-icon"></span>
				</button>
				<div class="collapse navbar-collapse justify-content-center" id="navbarSupportedContent">
					<ul class="navbar-nav ml-auto">
						<li class="nav-item"><a class="nav-link" href="home_manager.php">Home</a></li>
						<li class="nav-item"><a class="nav-link" href="allocated_rooms.php">Booked Rooms</a></li>
						<li class="nav-item"><a class="nav-link" href="message_hostel_manager.php">Complaints</a></li>
						<li class="nav-item"><a class="nav-link" href="leave_requests.php">Leave Requests</a></li>
						<li class="dropdown nav-item">
							<a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown"><?php echo htmlspecialchars($username); ?><b class="caret"></b></a>
							<ul class="dropdown-menu agile_short_dropdown">
								<li><a href="admin/manager_profile.php">My Profile</a></li>
								<li><a href="includes/logout.inc.php">Logout</a></li>
							</ul>
						</li>
					</ul>
				</div>
			</nav>
		</div>
	</header>
</div>

<div class="container py-5">
	<h2 class="heading text-capitalize mb-sm-5 mb-4">Complaints</h2>
	
	<?php if (isset($_GET['resolved']) && $_GET['resolved'] == '1'): ?>
		<div class="alert alert-success">Complaint marked as resolved successfully!</div>
	<?php endif; ?>
	
	<?php if (isset($_GET['error']) && $_GET['error'] == '1'): ?>
		<div class="alert alert-danger">
			Error resolving complaint. Please try again.
			<?php if (isset($_GET['msg'])): ?>
				<br><small>Details: <?php echo htmlspecialchars($_GET['msg']); ?></small>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	
	<?php
	// Convert hostel_man_id to string for comparison
	$receiver_id_str = (string)$hostel_man_id;
	
	// Query using correct column names
	$query = "SELECT * FROM Message WHERE Receiver_manager_id = '".mysqli_real_escape_string($conn, $receiver_id_str)."' OR receiver_id = '".mysqli_real_escape_string($conn, $receiver_id_str)."' OR Receiver_manager_id = ".intval($hostel_man_id)." ORDER BY COALESCE(status, 'pending') ASC, Created_at DESC, Message_id DESC";
	$result = mysqli_query($conn, $query);
	
	if ($result && mysqli_num_rows($result) > 0) {
		while ($row = mysqli_fetch_assoc($result)) {
			$status = isset($row['status']) && $row['status'] ? $row['status'] : 'pending';
			$status_class = $status === 'resolved' ? 'status-resolved' : 'status-pending';
			$status_text = ucfirst($status);
			$msg_id = isset($row['Message_id']) ? (int)$row['Message_id'] : (isset($row['msg_id']) ? (int)$row['msg_id'] : 0);
			
			// Get sender ID from correct column
			$sender_id = isset($row['Sender_student_id']) ? htmlspecialchars($row['Sender_student_id']) : (isset($row['sender_id']) ? htmlspecialchars($row['sender_id']) : '');
			
			// Get message content
			$message_content = isset($row['Message']) ? $row['Message'] : (isset($row['message']) ? $row['message'] : '');
			
			// Extract subject if message contains it
			$subject = '';
			if (strpos($message_content, "\n\n") !== false) {
				$parts = explode("\n\n", $message_content, 2);
				$subject = $parts[0];
				$message_content = isset($parts[1]) ? $parts[1] : $message_content;
			}
			
			// Get student details from Student table (signup details)
			$student_name = $sender_id; // Default to roll number
			$student_dept = '';
			$student_year = '';
			$student_phone = '';
			
			if ($sender_id) {
				$student_query = "SELECT Fname, Lname, Dept, Year_of_study, Mob_no FROM Student WHERE Student_id = '".mysqli_real_escape_string($conn, $sender_id)."' LIMIT 1";
				$student_result = mysqli_query($conn, $student_query);
				if ($student_result && ($student_row = mysqli_fetch_assoc($student_result))) {
					$student_name = htmlspecialchars(trim($student_row['Fname'].' '.$student_row['Lname']));
					$student_dept = isset($student_row['Dept']) ? htmlspecialchars($student_row['Dept']) : '';
					$student_year = isset($student_row['Year_of_study']) ? htmlspecialchars($student_row['Year_of_study']) : '';
					$student_phone = isset($student_row['Mob_no']) ? htmlspecialchars($student_row['Mob_no']) : '';
				}
			}
			?>
			<div class="card mb-3">
				<div class="card-header">
					<b><?php echo htmlspecialchars($subject ? $subject : (isset($row['subject_h']) ? htmlspecialchars($row['subject_h']) : 'Complaint')); ?></b>
					<span class="status-badge <?php echo $status_class; ?>" style="float:right;">
						<?php echo $status_text; ?>
					</span>
				</div>
				<div class="card-body">
					<?php echo nl2br(htmlspecialchars($message_content)); ?>
				</div>
				<div class="card-footer">
					<strong>Student:</strong> <?php echo $student_name; ?><br>
					<strong>Roll No:</strong> <?php echo $sender_id; ?><br>
					<?php if ($student_dept): ?><strong>Department:</strong> <?php echo $student_dept; ?><br><?php endif; ?>
					<?php if ($student_year): ?><strong>Year:</strong> <?php echo $student_year; ?><br><?php endif; ?>
					<?php if ($student_phone): ?><strong>Phone:</strong> <?php echo $student_phone; ?><br><?php endif; ?>
					<strong>Submitted:</strong> <?php echo htmlspecialchars(isset($row['Created_at']) ? $row['Created_at'] : (isset($row['msg_date']) ? $row['msg_date'].' '.$row['msg_time'] : '')); ?>
					<?php if ($status === 'resolved' && isset($row['resolved_at'])): ?>
						<br><strong>Resolved:</strong> <?php echo htmlspecialchars($row['resolved_at']); ?>
						<?php if (isset($row['resolved_by'])): ?>
							by <?php echo htmlspecialchars($row['resolved_by']); ?>
						<?php endif; ?>
					<?php else: ?>
						<form method="post" action="includes/resolve_complaint.php" style="display:inline;">
							<input type="hidden" name="msg_id" value="<?php echo $msg_id; ?>">
							<button type="submit" class="btn btn-success btn-resolve">Mark as Resolved</button>
						</form>
					<?php endif; ?>
				</div>
			</div>
			<?php
		}
	} else {
		?>
		<div class="alert alert-info">No complaints received yet.</div>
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
