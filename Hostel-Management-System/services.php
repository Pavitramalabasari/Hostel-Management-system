<?php
 require 'includes/config.inc.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>Hostels</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta charset="utf-8">
	<link rel="stylesheet" href="web_home/css_home/bootstrap.css">
	<link rel="stylesheet" href="web_home/css_home/style.css" type="text/css" media="all" />
	<link rel="stylesheet" href="web_home/css_home/fontawesome-all.css">
	<style>
	.navbar{position:sticky;top:0;z-index:1030}
	.choice-card{border-radius:16px;box-shadow:0 12px 28px rgba(0,0,0,.12);padding:32px;text-align:center;transition:transform .15s ease,box-shadow .15s ease;color:#0b2451}
	.choice-card:hover{transform:translateY(-4px);box-shadow:0 18px 36px rgba(0,0,0,.14)}
	.choice-attached{background:linear-gradient(135deg,#e8f1ff,#ffffff)}
	.choice-non{background:linear-gradient(135deg,#fff0e8,#ffffff)}
	.choice-icon{font-size:52px;margin-bottom:14px}
	.badge-soft{display:inline-block;background:#eef5ff;color:#1a5ddc;border-radius:999px;padding:6px 12px;font-weight:600;font-size:12px}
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
			<h2 class="heading text-capitalize mb-sm-5 mb-4"> Choose Hostel Type </h2>
			<div class="row">
				<div class="col-md-6 mb-4">
					<a href="select_floor.php?type=attached" class="d-block text-decoration-none">
						<div class="choice-card choice-attached">
							<div class="choice-icon"><i class="fas fa-bath"></i></div>
							<h4 class="mb-2">Attached</h4>
							<p class="text-muted mb-2">Rooms with private restrooms</p>
							<div class="mt-3">
								<h3 class="mb-0" style="color:#175bd4;font-weight:700;">₹75,000</h3>
								<small class="text-muted">per year</small>
							</div>
							<span class="badge-soft">Popular</span>
						</div>
					</a>
				</div>
				<div class="col-md-6 mb-4">
					<a href="select_floor.php?type=non-attached" class="d-block text-decoration-none">
						<div class="choice-card choice-non">
							<div class="choice-icon"><i class="fas fa-door-open"></i></div>
							<h4 class="mb-2">Non‑Attached</h4>
							<p class="text-muted mb-2">Budget-friendly with common restrooms</p>
							<div class="mt-3">
								<h3 class="mb-0" style="color:#175bd4;font-weight:700;">₹65,000</h3>
								<small class="text-muted">per year</small>
							</div>
							<span class="badge-soft">Value</span>
						</div>
					</a>
				</div>
			</div>
			<div class="d-flex justify-content-between pt-3">
				<a class="btn btn-outline-secondary" href="home.php">← Previous</a>
				<a class="btn btn-primary" href="select_floor.php?type=attached">Next →</a>
			</div>
		</div>
	</section>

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