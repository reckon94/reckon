<?php
include "admin/action.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
	<title>Reckon - Login</title>

	<!-- Favicon -->
	<link href="assets/img/r.png" rel="icon">

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="admin/assets/css/bootstrap.min.css">

	<!-- Fontawesome CSS -->
	<link rel="stylesheet" href="admin/assets/css/font-awesome.min.css">

	<!-- Main CSS -->
	<link rel="stylesheet" href="admin/assets/css/style.css">
	<!-- <link rel="stylesheet" href="assets/css/style1.css">
	<link rel="stylesheet" href="assets/css/style.css"> -->
	<!-- <link rel="stylesheet" href="assets/css/style.css"> -->
	<!-- <link rel="stylesheet" href="assets/css/style1.css"> -->

	<!--[if lt IE 9]>
			<script src="assets/js/html5shiv.min.js"></script>
			<script src="assets/js/respond.min.js"></script>
		<![endif]-->

</head>

<body>

	<div>
		<!-- Header -->
		<!-- <header class="header1">
				<nav class="navbar navbar-expand-lg header-nav">
					<div class="container-fluid">
						<div>
							<a href="index.hmtl" class="navbar-brand logo">
								<img src="assets/img/Frame 1953.svg" class="img-fluid" alt="Logo">
							</a>
						</div>
						<ul class="nav">
							<li>
								<div class="header1-contact-detail">
									<i class="fas fa-phone-alt" style="color: #fff;"></i>
									<a href="tel:03445944533" style="color: #fff;">03445944533</a>
								</div>
							</li>
						</ul>
					</div>
				</nav>
			</header> -->
		<!-- /Header -->
	</div>
	<!-- Main Wrapper -->
	<div class="main-wrapper login-body">
		<div class="login-wrapper">
			<div class="container">
				<div class="loginbox">
					<div class="login-left">
						<img class="img-fluid" src="assets/img/Frame 1953.svg" alt="Logo">
					</div>
					<div class="login-right">
						<div class="login-right-wrap">
							<h1>Login</h1>
							<p class="account-subtitle">Access to our dashboard</p>

							<!-- Form -->
							<form action="admin/action.php" class="needs-validation" method="POST" novalidate>
								<div class="form-group">
									<input class="form-control" name="email" id="email" type="email" placeholder="Email" required>
								</div>
								<div class="form-group">
									<input class="form-control" name="password" id="password" type="password" placeholder="Password" required>
								</div>
								<div class="form-group">
									<button class="btn  btn-block btn-lg login-btn" id="login" style="color:#fff; background:#00D3F3;" type="submit" name="login">Login</button>
								</div>
							</form>
							<!-- /Form -->


							<div class="text-center forgotpass"><a href="forgot-password.php">Forgot Password?</a></div>
							<div class="login-or">
								<span class="or-line"></span>
								<span class="span-or">or</span>
							</div>

							<div class="text-center dont-have">Don’t have an account? <a href="request-a-demo.php" style="color:#00D3F3;">Request Demo</a></div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- /Main Wrapper -->

	<!-- jQuery -->
	<script src="admin/assets/js/jquery-3.2.1.min.js"></script>

	<!-- Bootstrap Core JS -->
	<script src="admin/assets/js/popper.min.js"></script>
	<script src="admin/assets/js/bootstrap.min.js"></script>

	<!-- Validate Js -->
	<script src="admin/assets/js/form-validation.js"></script>
	<!-- Custom JS -->
	<script src="admin/assets/js/script.js"></script>

</body>
</html>