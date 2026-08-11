<?php
require 'includes/config.inc.php';
$type = isset($_GET['type']) ? $_GET['type'] : 'attached';
$label = $type === 'non-attached' ? 'Non-Attached' : 'Attached';
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>Select Floor</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta charset="utf-8">
	<link rel="stylesheet" href="web_home/css_home/bootstrap.css">
	<link rel="stylesheet" href="web_home/css_home/style.css" type="text/css" media="all" />
	<link rel="stylesheet" href="web_home/css_home/fontawesome-all.css">
	<style>
	.navbar{position:sticky;top:0;z-index:1030}
	.floor-card{background:#fff;border-radius:12px;box-shadow:0 10px 24px rgba(0,0,0,.1);padding:24px;text-align:center;transition:transform .15s ease,box-shadow .15s ease}
	.floor-card:hover{transform:translateY(-3px);box-shadow:0 16px 32px rgba(0,0,0,.12)}
	.floor-num{width:64px;height:64px;line-height:64px;margin:0 auto 8px;border-radius:50%;background:#f1f5ff;color:#175bd4;font-weight:700;font-size:24px}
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
			<h2 class="heading text-capitalize mb-sm-5 mb-4"> Select Floor - <?php echo htmlspecialchars($label); ?> </h2>
			<div class="row">
<?php for ($i=1;$i<=5;$i++): ?>
				<div class="col-md-4 mb-4">
					<a class="d-block text-decoration-none" href="rooms.php?type=<?php echo urlencode($type); ?>&floor=<?php echo $i; ?>">
						<div class="floor-card">
							<div class="floor-num"><?php echo $i; ?></div>
							<h5 class="mb-1">Floor <?php echo $i; ?></h5>
							<p class="text-muted mb-0">View rooms and sharing</p>
						</div>
					</a>
				</div>
<?php endfor; ?>
			</div>
			<div class="d-flex justify-content-between pt-3">
				<a class="btn btn-outline-secondary" href="services.php">← Previous</a>
				<a class="btn btn-primary" href="rooms.php?type=<?php echo urlencode($type); ?>&floor=1">Next →</a>
			</div>
		</div>
	</section>

	<script type="text/javascript" src="web_home/js/jquery-2.2.3.min.js"></script>
	<script type="text/javascript" src="web_home/js/bootstrap.js"></script>
</body>
</html>


