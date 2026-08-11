<?php
		  require 'includes/config.inc.php';
		  if (!isset($_SESSION['roll']) || $_SESSION['roll']==='') {
		    header('Location: index.php?error=loginrequired');
		    exit();
		  }
		  $sess_roll = $_SESSION['roll'];
		  $sess_fname = isset($_SESSION['fname']) ? $_SESSION['fname'] : '';
		  $sess_lname = isset($_SESSION['lname']) ? $_SESSION['lname'] : '';
		  $sess_mob = isset($_SESSION['mob_no']) ? $_SESSION['mob_no'] : '';
		  $sess_dept = isset($_SESSION['department']) ? $_SESSION['department'] : '';
		  $sess_year = isset($_SESSION['year_of_study']) ? $_SESSION['year_of_study'] : '';
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
<title> Intrend Interior Category Flat Bootstrap Responsive Website Template | Profile : W3layouts</title>
	
	<!-- Meta tag Keywords -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta charset="utf-8">
	<meta name="keywords" content="Intrend Responsive web template, Bootstrap Web Templates, Flat Web Templates, Android Compatible web template, 
	Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyEricsson, Motorola web design" />
	<script type="application/x-javascript">
		addEventListener("load", function () {
			setTimeout(hideURLbar, 0);
		}, false);

		function hideURLbar() {
			window.scrollTo(0, 1);
		}
	</script>
	<!--// Meta tag Keywords -->
		
	<!-- css files -->
	<link rel="stylesheet" href="web_home/css_home/bootstrap.css"> <!-- Bootstrap-Core-CSS -->
	<link rel="stylesheet" href="web_home/css_home/style.css" type="text/css" media="all" /> <!-- Style-CSS --> 
	<link rel="stylesheet" href="web_home/css_home/fontawesome-all.css"> <!-- Font-Awesome-Icons-CSS -->
	<style>.navbar{position:sticky;top:0;z-index:1030}</style>
	<!-- //css files -->
	
	<!-- web-fonts -->
	<link href="//fonts.googleapis.com/css?family=Poiret+One&amp;subset=cyrillic,latin-ext" rel="stylesheet">
	<!-- //web-fonts -->
	
</head>

<body>

<!-- banner -->
	<div class="inner-page-banner" id="home">
		<!--Header-->
		<header>
			<div class="container agile-banner_nav">
				<?php include 'includes/nav_student.php'; ?>
			</div>
		</header>
		<!--Header-->
	</div>
<br><br><br><br><br>
<section class="py-5" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 80vh;">
	<div class="container">
		<h2 class="heading text-capitalize mb-sm-5 mb-4 text-center" style="color: #2c3e50; font-weight: 700; font-size: 2.5em;"> Your Profile </h2>
		<div class="row justify-content-center">
			<!-- Personal Info Card -->
			<div class="col-md-5 mb-4">
				<div class="card shadow-lg" style="border-radius: 20px; border: none; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); overflow: hidden;">
					<div class="card-body p-4" style="color: #fff;">
						<div class="d-flex align-items-center mb-4">
							<div class="rounded-circle d-flex align-items-center justify-content-center mr-3" style="width: 70px; height: 70px; background: rgba(255,255,255,0.2);">
								<i class="fas fa-user fa-2x"></i>
							</div>
							<div>
								<h3 class="mb-0" style="font-weight: 700; font-size: 1.8em;">
									<?php echo htmlspecialchars(trim(($sess_fname?:'')." ".($sess_lname?:''))); ?>
								</h3>
								<div class="mt-1" style="opacity: 0.9;">Student</div>
							</div>
						</div>
						<hr style="border-top: 2px solid rgba(255,255,255,0.3);">
						<div class="profile-info mt-4">
							<div class="d-flex align-items-center mb-3">
								<i class="fas fa-id-card mr-3" style="font-size: 1.3em; width: 30px;"></i>
								<div>
									<small style="opacity: 0.8;">Roll Number</small>
									<div style="font-size: 1.1em; font-weight: 600;"><?php echo htmlspecialchars($sess_roll); ?></div>
								</div>
							</div>
							<div class="d-flex align-items-center mb-3">
								<i class="fas fa-phone mr-3" style="font-size: 1.3em; width: 30px;"></i>
								<div>
									<small style="opacity: 0.8;">Phone Number</small>
									<div style="font-size: 1.1em; font-weight: 600;"><?php echo htmlspecialchars($sess_mob?:'—'); ?></div>
								</div>
							</div>
							<div class="d-flex align-items-center mb-3">
								<i class="fas fa-graduation-cap mr-3" style="font-size: 1.3em; width: 30px;"></i>
								<div>
									<small style="opacity: 0.8;">Department</small>
									<div style="font-size: 1.1em; font-weight: 600;"><?php echo htmlspecialchars($sess_dept?:'—'); ?></div>
								</div>
							</div>
							<div class="d-flex align-items-center">
								<i class="fas fa-calendar-alt mr-3" style="font-size: 1.3em; width: 30px;"></i>
								<div>
									<small style="opacity: 0.8;">Year of Study</small>
									<div style="font-size: 1.1em; font-weight: 600;"><?php echo htmlspecialchars($sess_year?:'—'); ?></div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Hostel Info Card -->
			<div class="col-md-5 mb-4">
				<div class="card shadow-lg" style="border-radius: 20px; border: none; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); overflow: hidden;">
					<div class="card-body p-4" style="color: #fff;">
						<div class="d-flex align-items-center mb-4">
							<div class="rounded-circle d-flex align-items-center justify-content-center mr-3" style="width: 70px; height: 70px; background: rgba(255,255,255,0.2);">
								<i class="fas fa-bed fa-2x"></i>
							</div>
							<div>
								<h4 class="mb-0" style="font-weight: 700; font-size: 1.8em;">Hostel Information</h4>
								<div class="mt-1" style="opacity: 0.9;">Booking Details</div>
							</div>
						</div>
						<hr style="border-top: 2px solid rgba(255,255,255,0.3);">
						<?php
						  // Fetch student's booking (Type/Floor/Room/Bed)
						  $book = mysqli_query($conn, "SELECT Type, Floor, Room, Bed, Created_at FROM Bed_Booking WHERE Student_id='".mysqli_real_escape_string($conn, $sess_roll)."' LIMIT 1");
						  $type = 'None'; $roomNum = 'None'; $bedLabel = 'None';
						  if ($book && ($b = mysqli_fetch_assoc($book))) {
						    $type = $b['Type'];
						    $roomNum = $b['Floor'] . str_pad($b['Room'], 2, '0', STR_PAD_LEFT);
						    $bed = (int)$b['Bed'];
						    $suffix = 'th';
						    if (!in_array($bed % 100, [11,12,13])) {
						      if ($bed % 10 == 1) $suffix = 'st';
						      elseif ($bed % 10 == 2) $suffix = 'nd';
						      elseif ($bed % 10 == 3) $suffix = 'rd';
						    }
						    $bedLabel = $bed.$suffix.' bed';
						  }
						?>
						<div class="profile-info mt-4">
							<div class="d-flex align-items-center mb-3">
								<i class="fas fa-building mr-3" style="font-size: 1.3em; width: 30px;"></i>
								<div>
									<small style="opacity: 0.8;">Room Type</small>
									<div style="font-size: 1.1em; font-weight: 600;"><?php echo htmlspecialchars($type); ?></div>
								</div>
							</div>
							<div class="d-flex align-items-center mb-3">
								<i class="fas fa-door-open mr-3" style="font-size: 1.3em; width: 30px;"></i>
								<div>
									<small style="opacity: 0.8;">Room Number</small>
									<div style="font-size: 1.1em; font-weight: 600;"><?php echo htmlspecialchars($roomNum); ?></div>
								</div>
							</div>
							<div class="d-flex align-items-center">
								<i class="fas fa-bed mr-3" style="font-size: 1.3em; width: 30px;"></i>
								<div>
									<small style="opacity: 0.8;">Bed</small>
									<div style="font-size: 1.1em; font-weight: 600;"><?php echo htmlspecialchars($bedLabel); ?></div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="d-flex justify-content-center pt-4">
			<a class="btn btn-lg" href="home.php" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #fff; border: none; border-radius: 50px; padding: 12px 40px; font-weight: 600; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4); transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
				<i class="fas fa-home mr-2"></i> Back to Home
			</a>
		</div>
	</div>
</section>
<script type="text/javascript" src="web_profile/js/smoothbox.jquery2.js"></script>
</body>
</html>
