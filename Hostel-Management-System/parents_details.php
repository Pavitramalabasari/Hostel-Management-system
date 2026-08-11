<?php
require 'includes/config.inc.php';
$type = isset($_GET['type']) ? $_GET['type'] : 'attached';
$floor = isset($_GET['floor']) ? (int)$_GET['floor'] : 1;
$room = isset($_GET['room']) ? (int)$_GET['room'] : 1;
$bed = isset($_GET['bed']) ? (int)$_GET['bed'] : 1;

// Ensure Parent_Details table exists and has Parent_email column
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
// Attempt to add Parent_email if missing (ignore error if exists)
mysqli_query($conn, "ALTER TABLE Parent_Details ADD COLUMN Parent_email VARCHAR(150) NULL");
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>Parent Details</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta charset="utf-8">
	<link rel="stylesheet" href="web_home/css_home/bootstrap.css">
	<link rel="stylesheet" href="web_home/css_home/style.css" type="text/css" media="all" />
	<link rel="stylesheet" href="web_home/css_home/fontawesome-all.css">
	<style>
	.form-card{background:#fff;border-radius:12px;box-shadow:0 10px 24px rgba(0,0,0,.08);padding:24px}
	.payment-card{background:linear-gradient(135deg,#e8f1ff,#ffffff);border-radius:12px;padding:24px;margin-top:24px;text-align:center}
	.amount-display{font-size:32px;font-weight:700;color:#175bd4;margin:12px 0}
	.qr-placeholder{width:200px;height:200px;background:#f0f0f0;border:2px dashed #ccc;border-radius:8px;margin:16px auto;display:flex;align-items:center;justify-content:center;color:#666;font-size:14px}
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
	<section class="py-5">
		<div class="container">
			<h2 class="heading text-capitalize mb-sm-5 mb-4"> Parent / Guardian Details </h2>
			<div class="row">
				<div class="col-md-8">
					<div class="form-card">
						<form method="post" action="includes/submit_parent_booking.php">
							<input type="hidden" name="type" value="<?php echo htmlspecialchars($type); ?>">
							<input type="hidden" name="floor" value="<?php echo (int)$floor; ?>">
							<input type="hidden" name="room" value="<?php echo (int)$room; ?>">
							<input type="hidden" name="bed" value="<?php echo (int)$bed; ?>">
							<div class="form-group">
								<label>Parent's Name</label>
								<input type="text" name="parent_name" class="form-control" required pattern="^[A-Z][a-zA-Z ]+$" title="Start with capital letter, letters/spaces only">
							</div>
							<div class="form-group">
								<label>Parent's Email (Gmail only)</label>
								<input type="email" name="parent_email" class="form-control" required pattern="^[A-Za-z0-9._%+-]+@gmail\.com$" title="Must be a Gmail address ending with @gmail.com">
							</div>
							<div class="form-group">
								<label>Address</label>
								<textarea name="address" class="form-control" rows="4" required></textarea>
							</div>
							<div class="d-flex justify-content-between">
								<a class="btn btn-outline-secondary" href="room.php?type=<?php echo urlencode($type); ?>&floor=<?php echo (int)$floor; ?>&room=<?php echo (int)$room; ?>">← Back</a>
								<button type="submit" class="btn btn-primary">Submit & Confirm Booking</button>
							</div>
						</form>
					</div>
					<div class="payment-card">
						<h4 class="mb-2">Payment Required</h4>
						<p class="text-muted mb-0">Hostel Fee: <strong><?php echo $type === 'attached' ? 'Attached' : 'Non-Attached'; ?> Room</strong></p>
						<div class="amount-display">
							₹<?php echo $type === 'attached' ? '75,000' : '65,000'; ?>
						</div>
						<p class="text-muted mb-3">Scan the QR code to make payment</p>
						<div class="qr-placeholder">
							<div>
								<i class="fas fa-qrcode" style="font-size:48px;margin-bottom:8px;display:block;color:#175bd4;"></i>
								<div>QR Code<br/><small>Scan to Pay</small></div>
							</div>
						</div>
						<p class="text-muted mt-3" style="font-size:12px;">Payment confirmation will be sent to parent's email</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<script type="text/javascript" src="web_home/js/jquery-2.2.3.min.js"></script>
	<script type="text/javascript" src="web_home/js/bootstrap.js"></script>
</body>
</html>


