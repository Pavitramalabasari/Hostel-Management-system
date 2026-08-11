<?php
  require 'includes/config.inc.php';
  // Ensure tables exist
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
  mysqli_query($conn, "CREATE TABLE IF NOT EXISTS Leave_History (
    History_id INT AUTO_INCREMENT PRIMARY KEY,
    Leave_id INT NOT NULL,
    Manager_id INT NULL,
    Action ENUM('APPROVED','REJECTED','CREATED') NOT NULL,
    Note VARCHAR(255) NULL,
    Created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_hist_leave (Leave_id)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

  // Determine current manager id and hostel id
  $managerId = null;
  $managerHostelId = null;
  if (isset($_SESSION['username'])) {
    $u = mysqli_real_escape_string($conn, $_SESSION['username']);
    $r = mysqli_query($conn, "SELECT Manager_id, Hostel_id FROM Hostel_Manager WHERE Username='$u' LIMIT 1");
    if ($r && ($rowu = mysqli_fetch_assoc($r))) {
      $managerId = (int)$rowu['Manager_id'];
      $managerHostelId = isset($rowu['Hostel_id']) ? (int)$rowu['Hostel_id'] : null;
    }
  }
  if (is_null($managerId)) {
    die('Manager session not found. Please login as hostel manager.');
  }

  // Build WHERE
  $conds = [];
  $conds[] = "LR.Manager_id = ".$managerId;
  if (!is_null($managerHostelId)) {
    $conds[] = "(LR.Manager_id IS NULL AND S.Hostel_id = ".$managerHostelId.")";
  }
  $conds[] = "(LR.Manager_id IS NULL AND LR.Status='PENDING')";
  $where = implode(' OR ', $conds);

  $sql = "SELECT LR.Leave_id, LR.Student_id, S.Fname, S.Lname, LR.Title, LR.Body, LR.Status, LR.Created_at, LR.Decision_at
          FROM Leave_Request LR
          LEFT JOIN Student S ON S.Student_id = LR.Student_id
          WHERE $where
          ORDER BY LR.Leave_id DESC";
  $req = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>Leave Requests</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta charset="utf-8">
	<link rel="stylesheet" href="web_home/css_home/bootstrap.css">
	<link rel="stylesheet" href="web_home/css_home/style.css" type="text/css" media="all" />
	<link rel="stylesheet" href="web_home/css_home/fontawesome-all.css">
	<style>
	.card-req{background:#fff;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,0.08);padding:16px;margin-bottom:16px}
	.badge-status{font-size:12px;padding:4px 8px;border-radius:12px}
	.small-muted{color:#6c757d;font-size:12px}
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
							<li class="nav-item"><a class="nav-link" href="allocate_room.php">Allocate Rooms</a></li>
							<li class="nav-item"><a class="nav-link" href="message_hostel_manager.php">Messages Received</a></li>
							<li class="nav-item active"><a class="nav-link" href="leave_requests.php">Leave Requests</a></li>
							<li class="dropdown nav-item">
								<a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown"><?php echo $_SESSION['username']; ?><b class="caret"></b></a>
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

	<section class="contact py-5">
		<div class="container">
			<h2 class="heading text-capitalize mb-sm-5 mb-4"> Leave Requests </h2>
			<div class="row">
				<div class="col-md-12">
<?php
  $hasAny = false;
  if ($req) {
    while (($row = mysqli_fetch_assoc($req))) {
      $hasAny = true;
      $badge = isset($row['Status']) ? $row['Status'] : 'PENDING';
      echo '<div class="card-req">'
          . '<div class="d-flex justify-content-between align-items-center">'
          . '<h5 class="mb-1">'.htmlspecialchars($row['Title']).'</h5>'
          . '<span class="badge-status badge ' . ($badge==='APPROVED'?'badge-success':($badge==='REJECTED'?'badge-danger':'badge-warning')) . '">' . htmlspecialchars($badge) . '</span>'
          . '</div>'
          . '<div class="text-muted mb-2">From: '.htmlspecialchars(($row['Fname']??'').' '.($row['Lname']??'')) .' ('.htmlspecialchars($row['Student_id']).') • '.htmlspecialchars($row['Created_at']).'</div>'
          . '<pre style="white-space:pre-wrap">'.htmlspecialchars($row['Body']).'</pre>';

      if (!empty($row['Decision_at'])) {
        echo '<div class="small-muted">Last decision at '.htmlspecialchars($row['Decision_at']).'</div>';
      }

      // History
      $hid = (int)$row['Leave_id'];
      $hist = mysqli_query($conn, "SELECT Action, Note, Created_at FROM Leave_History WHERE Leave_id=".$hid." ORDER BY History_id DESC");
      if ($hist && mysqli_num_rows($hist) > 0) {
        echo '<details class="mt-2"><summary>View history</summary><ul class="mt-2">';
        while (($hrow = mysqli_fetch_assoc($hist))) {
          echo '<li class="small-muted">'.htmlspecialchars($hrow['Created_at']).' — '.htmlspecialchars($hrow['Action']).(empty($hrow['Note'])?'':' ('.htmlspecialchars($hrow['Note']).')').'</li>';
        }
        echo '</ul></details>';
      }

      if ($badge === 'PENDING') {
        echo '<div class="mt-2">'
           . '<a class="btn btn-sm btn-success mr-2" href="includes/leave_action.php?id='.(int)$row['Leave_id'].'&action=approve">Approve</a>'
           . '<a class="btn btn-sm btn-danger" href="includes/leave_action.php?id='.(int)$row['Leave_id'].'&action=reject">Reject</a>'
           . '</div>';
      }
      echo '</div>';
    }
  }
  if (!$hasAny) {
    echo '<div class="text-muted">No leave requests available.</div>';
  }
?>
				</div>
			</div>
		</div>
	</section>

	<script type="text/javascript" src="web_home/js/jquery-2.2.3.min.js"></script>
	<script type="text/javascript" src="web_home/js/bootstrap.js"></script>
</body>
</html>
