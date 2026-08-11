<?php
  require 'includes/config.inc.php';
  // Ensure Leave_Request table exists
  $createSql = "CREATE TABLE IF NOT EXISTS Leave_Request (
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
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
  mysqli_query($conn, $createSql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>Leave Generator</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta charset="utf-8">
	<link rel="stylesheet" href="web_home/css_home/bootstrap.css">
	<link rel="stylesheet" href="web_home/css_home/style.css" type="text/css" media="all" />
	<link rel="stylesheet" href="web_home/css_home/fontawesome-all.css">
	<style>
	.form-card{background:#fff;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,0.08);padding:24px}
	.btn-primary{background:#007bff;border-color:#007bff}
	.badge-status{font-size:12px;padding:4px 8px;border-radius:12px}
	</style>
	<script>
	function generateLetter(){
	  var name = ("<?php echo isset($_SESSION['fname'])?$_SESSION['fname']:''; ?>"+" "+"<?php echo isset($_SESSION['lname'])?$_SESSION['lname']:''; ?>").trim();
	  var roll = "<?php echo isset($_SESSION['roll'])?$_SESSION['roll']:''; ?>";
	  var reason = document.getElementById('reason').value.trim();
	  var days = document.getElementById('days').value.trim();
	  var from = document.getElementById('from').value;
	  var to = document.getElementById('to').value;
	  if(!reason || !days || !from || !to){ alert('Please fill reason, days, from and to dates'); return; }
	  var title = `Leave request for ${days} day(s)`;
	  var today = new Date().toLocaleDateString();
	  var body = `Date: ${today}\n\nTo,\nHostel Manager\n\nSubject: ${title}\n\nRespected Sir/Madam,\n\nI, ${name} (Roll: ${roll}), hereby request leave for ${days} day(s) from ${from} to ${to}.\n\nReason: ${reason}.\n\nI assure you that I will abide by the hostel rules and resume on time.\n\nKindly approve my request.\n\nThank you.\n\nSincerely,\n${name}\nRoll: ${roll}`;
	  document.getElementById('title').value = title;
	  document.getElementById('body').value = body;
	}
	</script>
</head>
<body>
	<div class="inner-page-banner" id="home">
		<header>
			<div class="container agile-banner_nav">
				<?php include 'includes/nav_student.php'; ?>
			</div>
		</header>
	</div>

	<section class="contact py-5">
		<div class="container">
			<h2 class="heading text-capitalize mb-sm-5 mb-4"> Leave Generator </h2>
			<div class="row">
				<div class="col-md-8">
					<div class="form-card">
						<form method="post" action="includes/leave_submit.php">
							<div class="form-group">
								<label>Reason or prompt</label>
								<textarea id="reason" class="form-control" rows="3" placeholder="e.g., Family function in hometown" required></textarea>
							</div>
							<div class="form-row">
								<div class="form-group col-md-4">
									<label>Number of days</label>
									<input id="days" type="number" min="1" class="form-control" required>
								</div>
								<div class="form-group col-md-4">
									<label>From</label>
									<input id="from" type="date" class="form-control" required>
								</div>
								<div class="form-group col-md-4">
									<label>To</label>
									<input id="to" type="date" class="form-control" required>
								</div>
							</div>
							<div class="form-group">
								<button type="button" class="btn btn-secondary" onclick="generateLetter()">Generate Letter</button>
							</div>
							<div class="form-group">
								<label>Title</label>
								<input id="title" name="title" type="text" class="form-control" placeholder="Leave request for 2 day(s)" required>
							</div>
							<div class="form-group">
								<label>Letter</label>
								<textarea id="body" name="body" class="form-control" rows="10" placeholder="Generated letter will appear here" required></textarea>
							</div>
							<div class="form-group">
								<button type="submit" class="btn btn-primary">Send to Hostel Manager</button>
							</div>
						</form>
					</div>
				</div>
				<div class="col-md-4">
					<div class="form-card">
						<h5>Your last requests</h5>
<?php
  $lr = mysqli_query($conn, "SELECT Leave_id, Title, Status, Created_at FROM Leave_Request WHERE Student_id='".mysqli_real_escape_string($conn, $_SESSION['roll'])."' ORDER BY Leave_id DESC LIMIT 10");
  if ($lr) {
    while (($row = mysqli_fetch_assoc($lr))) {
      $badge = isset($row['Status']) ? $row['Status'] : 'PENDING';
      echo '<div class="d-flex justify-content-between align-items-center mb-2">'
         . '<div>'.htmlspecialchars($row['Title']).'<br><small>'.htmlspecialchars($row['Created_at']).'</small></div>'
         . '<span class="badge-status badge ' . ($badge==='APPROVED'?'badge-success':($badge==='REJECTED'?'badge-danger':'badge-warning')) . '">' . htmlspecialchars($badge) . '</span>'
         . '</div>';
    }
  } else {
    echo '<div class="text-muted">No requests to display.</div>';
  }
?>
					</div>
				</div>
			</div>
		</div>
	</section>

	<script type="text/javascript" src="web_home/js/jquery-2.2.3.min.js"></script>
	<script type="text/javascript" src="web_home/js/bootstrap.js"></script>
</body>
</html>
