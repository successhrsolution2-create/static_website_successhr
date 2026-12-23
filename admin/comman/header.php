<!doctype html>
<html lang="en">


<!-- Mirrored from codervent.com/syndron/demo/horizontal/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 17 Jul 2025 05:57:56 GMT -->

<head>
	<!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!--favicon-->
	<link rel="icon" href="assets/images/favicon-32x32.png" type="image/png" />
	<!--plugins-->
	<link href="assets/plugins/simplebar/css/simplebar.css" rel="stylesheet" />
	<link href="assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet" />
	<link href="assets/plugins/metismenu/css/metisMenu.min.css" rel="stylesheet" />
	<link href="assets/plugins/datatable/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
	<!-- loader-->
	<!-- Bootstrap CSS -->
	<link href="assets/css/bootstrap.min.css" rel="stylesheet">
	<link href="assets/css/bootstrap-extended.css" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&amp;display=swap" rel="stylesheet">
	


	<link href="assets/css/app.css" rel="stylesheet">
	<link href="assets/css/icons.css" rel="stylesheet">
	<!-- Theme Style CSS -->
	<link rel="stylesheet" href="assets/css/dark-theme.css" />
	<link rel="stylesheet" href="assets/css/semi-dark.css" />
	<link rel="stylesheet" href="assets/css/header-colors.css" />
	<title>Success - Dashboard </title>
	<style>
		.custom-alert {
			position: fixed;
			top: 150px;
			right: 30px;
			z-index: 9999;
			min-width: 250px;
			text-align: center;
			padding: 12px 20px;
			border-radius: 5px;
			box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
		}
	</style>

</head>

<body>
	<!--wrapper-->
	<div class="wrapper">
		<!--start header wrapper-->
		<div class="header-wrapper">
			<!--start header -->
			<header>
				<div class="topbar d-flex align-items-center">
					<nav class="navbar navbar-expand gap-3">
						<div class="topbar-logo-header d-none d-lg-flex">
							<div class="">
								<img src="assets/images/favicon-32x32.png" class="logo-icon" style="width: 100px;"
									alt="logo icon">
							</div>
							<!-- <div class="">
								<h4 class="logo-text">Success</h4>
							</div> -->
						</div>
						<div class="mobile-toggle-menu d-block d-lg-none" data-bs-toggle="offcanvas"
							data-bs-target="#offcanvasNavbar"><i class='bx bx-menu'></i></div>
						<!-- <div class="search-bar d-lg-block d-none" data-bs-toggle="modal" data-bs-target="#SearchModal">
							<a href="avascript:;" class="btn d-flex align-items-center"><i class="bx bx-search"></i>Search</a>
						</div> -->
						<div class="ms-auto"></div>
<div class="user-box dropdown px-3">
							<a class="d-flex align-items-center nav-link dropdown-toggle gap-3 dropdown-toggle-nocaret"
								href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">

								<!-- Profile Image -->
								<?php if (!empty($user['image'])) { ?>
									<img src="assets/images/<?php echo htmlspecialchars($user['image']); ?>"
										class="user-img" alt="user avatar" style="object-fit:cover;">
								<?php } else { ?>
									<img src="/assets/img/logo.png" class="user-img" alt="user avatar" style="object-fit:cover;">
								<?php } ?>

								<div class="user-info">
									<p class="user-name mb-0"><?php echo htmlspecialchars($user['name']); ?></p>
									<p class="designattion mb-0"><?php echo htmlspecialchars($user['number']); ?></p>
								</div>
							</a>

							<ul class="dropdown-menu dropdown-menu-end">
								
								<li>
									<a class="dropdown-item d-flex align-items-center" href="register.php">
										<i class="bx bx-cog fs-5"></i><span>User Register</span>
									</a>
								</li>
								<li>
									<a class="dropdown-item d-flex align-items-center" href="dashboard.php">
										<i class="bx bx-home-circle fs-5"></i><span>Dashboard</span>
									</a>
								</li>
								<li>
									<div class="dropdown-divider mb-0"></div>
								</li>
								<li>
									<form method="post" action="logout.php"><?= csrfInput() ?><button class="dropdown-item" type="submit">Logout</button></form>
								</li>
							</ul>
						</div>

					</nav>
				</div>
			</header>
			<!--end header -->
			<!--navigation-->
			<div class="primary-menu">
				<nav class="navbar navbar-expand-lg align-items-center">
					<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar"
						aria-labelledby="offcanvasNavbarLabel">
						<div class="offcanvas-header border-bottom">
							<div class="d-flex align-items-center">
								<div class="">
									<img src="assets/images/favicon-32x32.png" class="logo-icon" alt="logo icon">
								</div>
								<!-- <div class="">
									<h4 class="logo-text">Success</h4>
								</div> -->
							</div>
							<button type="button" class="btn-close" data-bs-dismiss="offcanvas"
								aria-label="Close"></button>
						</div>
						<div class="offcanvas-body">
							<ul class="navbar-nav align-items-center flex-grow-1">

								<!-- Dashboard -->
								<li class="nav-item">
									<a class="nav-link" href="dashboard.php">
										<div class="parent-icon"><i class='bx bx-tachometer'></i></div>
										<div class="menu-title d-flex align-items-center">Dashboard</div>
									</a>
								</li>

								<!-- Gallery -->
								<li class="nav-item">
									<a class="nav-link" href="gallery.php">
										<div class="parent-icon"><i class='bx bx-image'></i></div>
										<div class="menu-title d-flex align-items-center">Gallery</div>
									</a>
								</li>

								<!-- Career -->
								<li class="nav-item">
									<a class="nav-link" href="career.php">
										<div class="parent-icon"><i class='bx bx-briefcase'></i></div>
										<div class="menu-title d-flex align-items-center">Career</div>
									</a>
								</li>
								<!-- Team (NEW) -->
								<li class="nav-item">
									<a class="nav-link" href="team.php">
										<div class="parent-icon"><i class='bx bx-group'></i></div>
										<div class="menu-title d-flex align-items-center">Team</div>
									</a>
								</li>
								<!-- Contact Form Submissions -->
								<li class="nav-item"><a class="nav-link" href="form.php">Job Applications</a></li>
<li class="nav-item">
									<a class="nav-link" href="view_form.php">
										<div class="parent-icon"><i class='bx bx-mail-send'></i></div>
										<div class="menu-title d-flex align-items-center">Contact Submissions</div>
									</a>
								</li>

								<!-- Feedback Form -->
								<li class="nav-item">
									<a class="nav-link" href="feedback.php">
										<div class="parent-icon"><i class='bx bx-message-detail'></i></div>
										<div class="menu-title d-flex align-items-center">Feedback Form</div>
									</a>
								</li>

							</ul>
						</div>



					</div>
				</nav>
			</div>
			<!--end navigation-->
		</div>
		<!--end header wrapper-->