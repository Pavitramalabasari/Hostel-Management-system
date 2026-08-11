<?php
require 'includes/config.inc.php';
$type = isset($_GET['type']) ? $_GET['type'] : 'attached';
$floor = isset($_GET['floor']) ? (int)$_GET['floor'] : 1;
$label = $type === 'non-attached' ? 'Non-Attached' : 'Attached';

// Ensure tables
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

// Initialize rooms 1..10
for ($r=1;$r<=10;$r++) {
  $beds = $r <= 5 ? 2 : 3;
  $t = mysqli_real_escape_string($conn, $type);
  $exists = mysqli_query($conn, "SELECT 1 FROM Room_State WHERE Type='$t' AND Floor=$floor AND Room=$r");
  if ($exists && mysqli_num_rows($exists) === 0) {
    // Unlocked only rooms 1 and 6 initially
    $unlocked = ($r === 1 || $r === 6) ? 1 : 0;
    mysqli_query($conn, "INSERT INTO Room_State (Type, Floor, Room, Total_beds, Unlocked) VALUES ('$t', $floor, $r, $beds, $unlocked)");
  }
}

// Compute occupancy and status
$rooms = [];
for ($r=1;$r<=10;$r++) {
  $t = mysqli_real_escape_string($conn, $type);
  $rs = mysqli_query($conn, "SELECT Total_beds, Unlocked FROM Room_State WHERE Type='$t' AND Floor=$floor AND Room=$r LIMIT 1");
  $row = $rs ? mysqli_fetch_assoc($rs) : null;
  $total = $row ? (int)$row['Total_beds'] : ($r<=5?2:3);
  $unlocked = $row ? (int)$row['Unlocked'] : 0;
  $ocq = mysqli_query($conn, "SELECT COUNT(*) c FROM Bed_Booking WHERE Type='$t' AND Floor=$floor AND Room=$r");
  $occRow = $ocq ? mysqli_fetch_assoc($ocq) : ['c'=>0];
  $occ = (int)$occRow['c'];
  $full = $occ >= $total;
  $rooms[$r] = [ 'total'=>$total, 'occ'=>$occ, 'unlocked'=>$unlocked, 'full'=>$full ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>Rooms - Floor <?php echo $floor; ?></title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta charset="utf-8">
	<link rel="stylesheet" href="web_home/css_home/bootstrap.css">
	<link rel="stylesheet" href="web_home/css_home/style.css" type="text/css" media="all" />
	<link rel="stylesheet" href="web_home/css_home/fontawesome-all.css">
	<style>
	.navbar{position:sticky;top:0;z-index:1030}
	.room-card{background:#fff;border-radius:12px;box-shadow:0 10px 24px rgba(0,0,0,.1);padding:20px;display:flex;align-items:center;justify-content:space-between;margin-bottom:16px}
	.room-id{font-weight:700;font-size:18px}
	.badge-share{background:#eef5ff;color:#1a5ddc;border-radius:999px;padding:6px 12px;font-weight:600}
	.badge-locked{background:#f5f5f5;color:#888;border-radius:999px;padding:6px 12px;font-weight:600}
	.badge-full{background:#ffecec;color:#c82333;border-radius:999px;padding:6px 12px;font-weight:600}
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
			<h2 class="heading text-capitalize mb-sm-5 mb-4"> Floor <?php echo $floor; ?> — <?php echo htmlspecialchars($label); ?> </h2>
<?php for ($n=1;$n<=10;$n++): $s=$rooms[$n]; $share = $n<=5?2:3; $locked = !$s['unlocked']; $full=$s['full']; ?>
			<div class="room-card">
				<div class="room-id"><i class="fas fa-bed mr-2"></i> Room <?php echo $floor . str_pad($n, 2, '0', STR_PAD_LEFT); ?></div>
				<div>
					<span class="badge-share mr-2"><?php echo $share; ?>-Sharing</span>
					<?php if ($locked): ?>
						<span class="badge-locked">Locked</span>
					<?php elseif ($full): ?>
						<span class="badge-full">Full</span>
					<?php else: ?>
						<a class="btn btn-sm btn-primary" href="room.php?type=<?php echo urlencode($type); ?>&floor=<?php echo $floor; ?>&room=<?php echo $n; ?>">View & Book</a>
					<?php endif; ?>
				</div>
			</div>
<?php endfor; ?>
			<div class="d-flex justify-content-between pt-3">
				<a class="btn btn-outline-secondary" href="select_floor.php?type=<?php echo urlencode($type); ?>">← Previous</a>
				<a class="btn btn-primary" href="<?php echo 'rooms.php?type='.urlencode($type).'&floor='.min(5,$floor+1); ?>">Next →</a>
			</div>
		</div>
	</section>

	<script type="text/javascript" src="web_home/js/jquery-2.2.3.min.js"></script>
	<script type="text/javascript" src="web_home/js/bootstrap.js"></script>
</body>
</html>


