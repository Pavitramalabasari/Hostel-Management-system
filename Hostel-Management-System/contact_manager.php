
<!--
	Author: W3layouts
	Author URL: http://w3layouts.com
	License: Creative Commons Attribution 3.0 Unported
	License URL: http://creativecommons.org/licenses/by/3.0/
-->

<?php

 require 'includes/config.inc.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title> Intrend Interior Category Flat Bootstrap Responsive Website Template | Contact : W3layouts</title>
	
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
		<link href="web_home/css_home/slider.css" type="text/css" rel="stylesheet" media="all">
	<!-- css files -->
	<link rel="stylesheet" href="web_home/css_home/bootstrap.css"> <!-- Bootstrap-Core-CSS -->
	<link rel="stylesheet" href="web_home/css_home/style.css" type="text/css" media="all" /> <!-- Style-CSS --> 
	<link rel="stylesheet" href="web_home/css_home/fontawesome-all.css"> <!-- Font-Awesome-Icons-CSS -->
	<!-- //css files -->
	<link rel="stylesheet" href="web_home/css_home/flexslider.css" type="text/css" media="screen" property="" />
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
			<nav class="navbar navbar-expand-lg navbar-light bg-light">
				
				<h1><a class="navbar-brand" href="home_manager.php">KLE Tech <span class="display"></span></a></h1>
				<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
				</button>

				<div class="collapse navbar-collapse justify-content-center" id="navbarSupportedContent">
					<ul class="navbar-nav ml-auto">
						<li class="nav-item">
							<a class="nav-link" href="home_manager.php">Home <span class="sr-only">(current)</span></a>
						</li>
						
						<li class="nav-item"><a class="nav-link" href="allocated_rooms.php">Booked Rooms</a></li>
					<li class="nav-item">
						<a class="nav-link" href="message_hostel_manager.php">Messages Received</a>
					</li>
					<li class="dropdown nav-item">
						<a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">Rooms
							<b class="caret"></b>
						</a>
						<ul class="dropdown-menu agile_short_dropdown">
							<li>
								<a href="allocated_rooms.php">Allocated Rooms</a>
							</li>
							<li>
								<a href="empty_rooms.php">Empty Rooms</a>
							</li>
						</ul>
					</li>
						<li class="nav-item active">
							<a class="nav-link" href="contact.php">Contact</a>
						</li>
						<li class="dropdown nav-item">
						<a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown"><?php echo $_SESSION['username']; ?>
							<b class="caret"></b>
						</a>
						<ul class="dropdown-menu agile_short_dropdown">
							<li>
								<a href="admin/manager_profile.php">My Profile</a>
							</li>
							<li>
								<a href="includes/logout.inc.php">Logout</a>
							</li>
						</ul>
					</li>
					</ul>
				</div>
			  
			</nav>
		</div>
	</header>
	<!--Header-->
</div>
<!-- //banner --> 
<!-- contact -->
<section class="contact py-5" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 80vh;">
	<div class="container">
		<h2 class="heading text-capitalize mb-sm-5 mb-4 text-center" style="color: #2c3e50; font-weight: 700;"> Contact Information </h2>
		
		<!-- Warden Information Card -->
		<div class="row justify-content-center">
			<div class="col-md-10">
				<div class="card p-4 shadow-lg" style="border-radius: 15px; border: none; background: #fff;">
					<div class="d-flex align-items-center mb-3">
						<i class="fas fa-user-tie fa-2x mr-3" style="color: #3498db;"></i>
						<h4 class="mb-0" style="color: #2c3e50; font-weight: 600;">Warden Information</h4>
					</div>
					<hr style="border-top: 2px solid #ecf0f1;">
					<div class="row">
						<div class="col-md-6">
							<div class="contact-item mb-3">
								<div class="d-flex align-items-start">
									<i class="fas fa-user-tie mr-3 mt-1" style="color: #3498db; font-size: 1.2em;"></i>
									<div>
										<strong style="color: #34495e;">Warden Name:</strong>
										<p class="mb-0" style="color: #7f8c8d;">Pavitra malabasri</p>
									</div>
								</div>
							</div>
							<div class="contact-item mb-3">
								<div class="d-flex align-items-start">
									<i class="fas fa-phone mr-3 mt-1" style="color: #3498db; font-size: 1.2em;"></i>
									<div>
										<strong style="color: #34495e;">Phone Number:</strong>
										<p class="mb-0" style="color: #7f8c8d;"><a href="tel:8296071981" style="color: #3498db; text-decoration: none;">8296071981</a></p>
									</div>
								</div>
							</div>
							<div class="contact-item mb-3">
								<div class="d-flex align-items-start">
									<i class="fas fa-envelope mr-3 mt-1" style="color: #3498db; font-size: 1.2em;"></i>
									<div>
										<strong style="color: #34495e;">Email ID:</strong>
										<p class="mb-0" style="color: #7f8c8d;"><a href="mailto:wardenkle@gmail.com" style="color: #3498db; text-decoration: none;">wardenkle@gmail.com</a></p>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-6">
							<div class="contact-item mb-3">
								<div class="d-flex align-items-start">
									<i class="fas fa-map-marker-alt mr-3 mt-1" style="color: #3498db; font-size: 1.2em;"></i>
									<div>
										<strong style="color: #34495e;">Office Address:</strong>
										<p class="mb-0" style="color: #7f8c8d;">Ground floor of Sharada Hostel</p>
									</div>
								</div>
							</div>
							<div class="contact-item mb-3">
								<div class="d-flex align-items-start">
									<i class="fas fa-clock mr-3 mt-1" style="color: #3498db; font-size: 1.2em;"></i>
									<div>
										<strong style="color: #34495e;">Office Timings:</strong>
										<p class="mb-0" style="color: #7f8c8d;">10:00 AM - 5:00 PM</p>
									</div>
								</div>
							</div>
							<div class="contact-item mb-3">
								<div class="d-flex align-items-start">
									<i class="fas fa-bed mr-3 mt-1" style="color: #3498db; font-size: 1.2em;"></i>
									<div>
										<strong style="color: #34495e;">Hostel Timings:</strong>
										<p class="mb-0" style="color: #7f8c8d;">Up to 9:00 PM</p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- //contact -->


<!-- footer -->
<footer class="py-5">
	<div class="container py-md-5">
		<div class="footer-logo mb-5 text-center">
			<a class="navbar-brand" href="https://www.kletech.ac.in/belagavi/" target="_blank">KLE Tech <span class="display"> Belagavi</span></a>
		</div>
		<div class="footer-grid">
			
			<div class="list-footer">
				<ul class="footer-nav text-center">
					<li>
						<a href="home_manager.php">Home</a>
					</li>
					<li>
						<a href="allocate_room.php">Allocate</a>
					</li>
					
					<li>
						<a href="contact_manager.php">Contact</a>
					</li>
					<li>
						<a href="admin/manager_profile.php">Profile</a>
					</li>
				</ul>
			</div>
			
		</div>
	</div>
</footer>
<!-- footer -->

<!-- js-scripts -->		

	<!-- js -->
	<script type="text/javascript" src="web_home/js/jquery-2.2.3.min.js"></script>
	<script type="text/javascript" src="web_home/js/bootstrap.js"></script> <!-- Necessary-JavaScript-File-For-Bootstrap --> 
	<!-- //js -->

	<!-- start-smoth-scrolling -->
	<script src="web_home/js/SmoothScroll.min.js"></script>
	<script type="text/javascript" src="web_home/js/move-top.js"></script>
	<script type="text/javascript" src="web_home/js/easing.js"></script>
	<script type="text/javascript">
		jQuery(document).ready(function($) {
			$(".scroll").click(function(event){		
				event.preventDefault();
				$('html,body').animate({scrollTop:$(this.hash).offset().top},1000);
			});
		});
	</script>
	<!-- here stars scrolling icon -->
	<script type="text/javascript">
		$(document).ready(function() {
			/*
				var defaults = {
				containerID: 'toTop', // fading element id
				containerHoverID: 'toTopHover', // fading element hover id
				scrollSpeed: 1200,
				easingType: 'linear' 
				};
			*/
								
			$().UItoTop({ easingType: 'easeOutQuart' });
								
			});
	</script>
	<!-- //here ends scrolling icon -->
	<!-- start-smoth-scrolling -->
	
<!-- //js-scripts -->

</body>
</html>

<?php // Static contact page: no form submission handling required ?>