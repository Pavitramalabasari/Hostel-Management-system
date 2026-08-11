<?php
require 'includes/config.inc.php';
$type = isset($_GET['type']) ? $_GET['type'] : 'attached';
$floor = isset($_GET['floor']) ? (int)$_GET['floor'] : 1;
$room = isset($_GET['room']) ? (int)$_GET['room'] : 1;
$label = $type === 'non-attached' ? 'Non-Attached' : 'Attached';

// Ensure tables exist as in rooms.php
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

// Initialize room if needed
$beds = $room <= 5 ? 2 : 3;
$t = mysqli_real_escape_string($conn, $type);
$exists = mysqli_query($conn, "SELECT 1 FROM Room_State WHERE Type='$t' AND Floor=$floor AND Room=$room");
if ($exists && mysqli_num_rows($exists) === 0) {
  $unlocked = ($room === 1 || $room === 6) ? 1 : 0;
  mysqli_query($conn, "INSERT INTO Room_State (Type, Floor, Room, Total_beds, Unlocked) VALUES ('$t', $floor, $room, $beds, $unlocked)");
}

// Fetch state
$rs = mysqli_query($conn, "SELECT Total_beds, Unlocked FROM Room_State WHERE Type='$t' AND Floor=$floor AND Room=$room LIMIT 1");
$state = $rs ? mysqli_fetch_assoc($rs) : ['Total_beds'=>$beds,'Unlocked'=>0];
$total = (int)$state['Total_beds'];
$unlocked = (int)$state['Unlocked'];

// Bed statuses
$booked = [];
$bb = mysqli_query($conn, "SELECT Bed FROM Bed_Booking WHERE Type='$t' AND Floor=$floor AND Room=$room");
while ($bb && ($rowb = mysqli_fetch_assoc($bb))) { $booked[(int)$rowb['Bed']] = true; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>Room <?php echo $floor . str_pad($room,2,'0',STR_PAD_LEFT); ?></title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta charset="utf-8">
	<link rel="stylesheet" href="web_home/css_home/bootstrap.css">
	<link rel="stylesheet" href="web_home/css_home/style.css" type="text/css" media="all" />
	<link rel="stylesheet" href="web_home/css_home/fontawesome-all.css">
	<style>
	.bed-card{background:#fff;border-radius:12px;box-shadow:0 10px 24px rgba(0,0,0,.1);padding:20px;display:flex;align-items:center;justify-content:space-between;margin-bottom:14px}
	.badge-vacant{background:#e8fff1;color:#218838;border-radius:999px;padding:6px 12px;font-weight:600}
	.badge-booked{background:#ffecec;color:#c82333;border-radius:999px;padding:6px 12px;font-weight:600}
	</style>
	<script>
	function askBook(url){
		if(confirm('Do you want to book this bed?')){ window.location = url; }
	}
	</script>
</head>
<body>
	<div class="inner-page-banner" id="home">
		<header>
			<div class="container agile-banner_nav">
				<nav class="navbar navbar-expand-lg navbar-light bg-light">
					<h1><a class="navbar-brand" href="home.php">KLE Tech<span class="display"></span></a></h1>
					<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
					<span class="navbar-toggler-icon"></span>
					</button>
					<div class="collapse navbar-collapse justify-content-center" id="navbarSupportedContent">
						<ul class="navbar-nav ml-auto">
							<li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
							<li class="nav-item"><a class="nav-link" href="services.php">Hostels</a></li>
							<li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
							<li class="dropdown nav-item">
								<a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown"><?php echo $_SESSION['roll']; ?><b class="caret"></b></a>
								<ul class="dropdown-menu agile_short_dropdown">
									<li><a href="profile.php">My Profile</a></li>
									<li><a href="includes/logout.inc.php">Logout</a></li>
								</ul>
							</li>
						</ul>
					</div>
				</nav>
			</div>
		</header>
	</div>

	<section class="py-5">
		<div class="container">
			<h2 class="heading text-capitalize mb-sm-3 mb-3"> Floor <?php echo $floor; ?> — <?php echo htmlspecialchars($label); ?> </h2>
<?php if (isset($_GET['ok']) && (int)$_GET['ok']===1): ?>
			<div class="alert alert-success">Successfully booked your bed. An SMS notification will be sent to your parent if enabled.</div>
<?php endif; ?>
<?php if (isset($_GET['err'])): $e=$_GET['err']; $msg='';
	if($e==='alreadybooked') $msg='You have already booked a bed.';
	elseif($e==='already') $msg='This bed has already been booked.';
	elseif($e==='locked') $msg='This room is currently locked.';
	elseif($e==='invalidbed') $msg='Invalid bed selection.';
	elseif($e==='fail') $msg='Booking failed. Please try again.';
	if($msg!==''): ?>
			<div class="alert alert-danger"><?php echo htmlspecialchars($msg); ?></div>
<?php endif; endif; ?>
<?php if (isset($_GET['email'])): $s=(int)$_GET['email']; if($s===1): ?>
			<div class="alert alert-info">A confirmation email was sent to the parent (Gmail).</div>
<?php elseif($s===0): ?>
			<div class="alert alert-warning">Booking confirmed. Email could not be sent (disabled or failed).</div>
<?php endif; endif; ?>
			<h2 class="heading text-capitalize mb-sm-5 mb-4"> Room <?php echo $floor . str_pad($room,2,'0',STR_PAD_LEFT); ?> — <?php echo htmlspecialchars($label); ?> </h2>
<?php if(!$unlocked): ?>
			<div class="alert alert-secondary">This room is locked.</div>
<?php endif; ?>
<?php for ($b=1;$b<=$total;$b++): $isBooked = isset($booked[$b]); ?>
			<div class="bed-card">
				<div><i class="fas fa-procedures mr-2"></i> Bed <?php echo $b; ?></div>
				<div>
					<?php if ($isBooked): ?>
						<span class="badge-booked">Booked</span>
					<?php elseif ($unlocked): ?>
						<span class="badge-vacant mr-2">Vacant</span>
						<a class="btn btn-sm btn-success" href="parents_details.php?type=<?php echo urlencode($type); ?>&floor=<?php echo $floor; ?>&room=<?php echo $room; ?>&bed=<?php echo $b; ?>">Book</a>
					<?php else: ?>
						<span class="badge-locked">Locked</span>
					<?php endif; ?>
				</div>
			</div>
<?php endfor; ?>
			<div class="d-flex justify-content-between pt-3">
				<a class="btn btn-outline-secondary" href="rooms.php?type=<?php echo urlencode($type); ?>&floor=<?php echo $floor; ?>">← Previous</a>
				<a class="btn btn-primary" href="rooms.php?type=<?php echo urlencode($type); ?>&floor=<?php echo $floor; ?>">Finish →</a>
			</div>
		</div>
	</section>

	<script type="text/javascript" src="web_home/js/jquery-2.2.3.min.js"></script>
	<script type="text/javascript" src="web_home/js/bootstrap.js"></script>
</body>
</html>


