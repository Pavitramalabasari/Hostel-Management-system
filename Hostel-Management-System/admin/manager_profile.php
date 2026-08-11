<?php
		  require '../includes/config.inc.php';
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>User Profile</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="Consultancy Profile Widget Responsive web template, Bootstrap Web Templates, Flat Web Templates, Android Compatible web template,
Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyEricsson, Motorola web design" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false);
		function hideURLbar(){ window.scrollTo(0,1); } </script>
<!-- js -->
<script src="../web_profile/js/jquery-2.1.3.min.js" type="text/javascript"></script>
<script type="text/javascript" src="../web_profile/js/sliding.form.js"></script>
<!-- //js -->
<link href="../web_profile/css/style.css" rel="stylesheet" type="text/css" media="all" />
<link rel="stylesheet" href="../web_profile/css/font-awesome.min.css" />
<link rel="stylesheet" href="../web_profile/css/smoothbox.css" type='text/css' media="all" />
<link href="//fonts.googleapis.com/css?family=Pathway+Gothic+One" rel="stylesheet">
<link href='//fonts.googleapis.com/css?family=Open+Sans:400,300,300italic,400italic,600,600italic,700,700italic,800,800italic' rel='stylesheet' type='text/css'>

<script type="application/x-javascript">
	addEventListener("load", function () {
		setTimeout(hideURLbar, 0);
	}, false);

	function hideURLbar() {
		window.scrollTo(0, 1);
	}
</script>
<!--// Meta tag Keywords -->

<link href="../web_home/css_home/slider.css" type="text/css" rel="stylesheet" media="all">

<!-- css files -->
<link rel="stylesheet" href="../web_home/css_home/bootstrap.css"> <!-- Bootstrap-Core-CSS -->
<link rel="stylesheet" href="../web_home/css_home/style.css" type="text/css" media="all" /> <!-- Style-CSS -->
<link rel="stylesheet" href="../web_home/css_home/fontawesome-all.css"> <!-- Font-Awesome-Icons-CSS -->
<!-- //css files -->

<!-- testimonials css -->
<link rel="stylesheet" href="../web_home/css_home/flexslider.css" type="text/css" media="screen" property="" /><!-- flexslider css -->
<!-- //testimonials css -->

<!-- web-fonts -->
<link href="//fonts.googleapis.com/css?family=Poiret+One&amp;subset=cyrillic,latin-ext" rel="stylesheet">
<!-- //web-fonts -->


</head>
<body>
	<!-- banner -->
		<div class="banner" id="home">
			<div class="cd-radial-slider-wrapper">

	<!--Header-->
	<header>
		<div class="container agile-banner_nav">
			<nav class="navbar navbar-expand-lg navbar-light bg-light">

				<h1><a class="navbar-brand" href="../home_manager.php">KLE Tech <span class="display"></span></a></h1>
				<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
				</button>

				<div class="collapse navbar-collapse justify-content-center" id="navbarSupportedContent">
					<ul class="navbar-nav ml-auto">
						<li class="nav-item">
							<a class="nav-link" href="../home_manager.php">Home <span class="sr-only">(current)</span></a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="../allocated_rooms.php">Booked Rooms</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="../message_hostel_manager.php">Complaints</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="../leave_requests.php">Leave Requests</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="../contact_manager.php">Contact</a>
						</li>
						<li class="dropdown nav-item">
							<a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown"><?php echo htmlspecialchars($_SESSION['username']?:'Manager'); ?>
								<b class="caret"></b>
							</a>
							<ul class="dropdown-menu agile_short_dropdown">
								<li>
									<a href="manager_profile.php">My Profile</a>
								</li>
								<li>
									<a href="../includes/logout.inc.php">Logout</a>
								</li>
							</ul>
						</li>
					</ul>
				</div>

			</nav>
		</div>
	</header>
	<!--Header-->
<br><br><br><br><br>
<section class="py-5" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 80vh;">
	<div class="container">
		<h2 class="heading text-capitalize mb-sm-5 mb-4 text-center" style="color: #2c3e50; font-weight: 700; font-size: 2.5em;"> My Profile </h2>
		<div class="row justify-content-center">
			<!-- Manager Info Card -->
			<div class="col-md-8 mb-4">
				<div class="card shadow-lg" style="border-radius: 20px; border: none; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); overflow: hidden;">
					<div class="card-body p-5" style="color: #fff;">
						<div class="d-flex align-items-center mb-4">
							<div class="rounded-circle d-flex align-items-center justify-content-center mr-4" style="width: 90px; height: 90px; background: rgba(255,255,255,0.2);">
								<i class="fas fa-user-tie fa-3x"></i>
							</div>
							<div>
								<h2 class="mb-0" style="font-weight: 700; font-size: 2.2em;">
									<?php echo htmlspecialchars(trim(($_SESSION['fname']?:'')." ".($_SESSION['lname']?:''))); ?>
								</h2>
								<div class="mt-2" style="opacity: 0.9; font-size: 1.1em;">Hostel Manager</div>
							</div>
						</div>
						<hr style="border-top: 2px solid rgba(255,255,255,0.3);">
						<div class="profile-info mt-4">
							<div class="row">
								<div class="col-md-6 mb-4">
									<div class="d-flex align-items-start">
										<i class="fas fa-user-tie mr-3 mt-1" style="font-size: 1.5em; width: 35px;"></i>
										<div>
											<small style="opacity: 0.8; font-size: 0.9em;">Warden Name</small>
											<div style="font-size: 1.2em; font-weight: 600;">Pavitra malabasri</div>
										</div>
									</div>
								</div>
								<div class="col-md-6 mb-4">
									<div class="d-flex align-items-start">
										<i class="fas fa-phone mr-3 mt-1" style="font-size: 1.5em; width: 35px;"></i>
										<div>
											<small style="opacity: 0.8; font-size: 0.9em;">Phone Number</small>
											<div style="font-size: 1.2em; font-weight: 600;">
												<a href="tel:8296071981" style="color: #fff; text-decoration: none;">8296071981</a>
											</div>
										</div>
									</div>
								</div>
								<div class="col-md-6 mb-4">
									<div class="d-flex align-items-start">
										<i class="fas fa-envelope mr-3 mt-1" style="font-size: 1.5em; width: 35px;"></i>
										<div>
											<small style="opacity: 0.8; font-size: 0.9em;">Email ID</small>
											<div style="font-size: 1.2em; font-weight: 600;">
												<a href="mailto:wardenkle@gmail.com" style="color: #fff; text-decoration: none;">wardenkle@gmail.com</a>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="d-flex justify-content-center pt-4">
			<a class="btn btn-lg" href="../home_manager.php" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: #fff; border: none; border-radius: 50px; padding: 12px 40px; font-weight: 600; box-shadow: 0 4px 15px rgba(245, 87, 108, 0.4); transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
				<i class="fas fa-home mr-2"></i> Back to Home
			</a>
		</div>
	</div>
</section>
	<script type="text/javascript" src="../web_profile/js/smoothbox.jquery2.js"></script>
</body>
</html>
