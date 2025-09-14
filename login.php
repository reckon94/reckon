<?php
include "admin/action.php";
$loginError = '';
if (isset($_GET["wrong_input"])) {
	$loginError = "You Enter wrong Password";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<title>Reckon Login Page</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">

	<!-- Favicons -->
	<link href="assets/img/r.png" rel="icon">

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">

	<!-- Fontawesome CSS -->
	<link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
	<link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">

	<!-- Main CSS -->
	<link rel="stylesheet" href="assets/css/style1.css">
	<link rel="stylesheet" href="assets/css/style.css">


	<?php include "admin/style.php"; ?>

	<style>
		.error{
			color: red;
		}
	</style>

</head>

<body class="account-page">

	<!-- Main Wrapper -->
	<div class="main-wrapper">
		<!-- Header -->
		<header class="header">
			<nav class="navbar navbar-expand-lg header-nav">
				<div class="container-fluid">
					<div>
						<a href="login.php" class="navbar-brand logo">
							<!-- <img src="assets/img/Frame 1953.svg" class="img-fluid" alt="Logo"> -->
							<img src="./admin/image/<?php echo $gereralsettingdata["LoginLogo"]; ?>" class="img-fluid" alt="Logo">
						</a>
					</div>
					<ul class="nav">
						<li>
							<div class="header-contact-detail">
								<i class="fas fa-phone-alt" style="color: #fff;"></i>
								<a href="tel:<?php echo $gereralsettingdata["Phone"]; ?>" style="color: #fff;"><?php echo $gereralsettingdata["Phone"]; ?></a>
								<!-- <a href="tel:03445944533" style="color: #fff;">03445944533</a> -->
							</div>
						</li>
					</ul>
				</div>
			</nav>
		</header>
		<!-- /Header -->


		<!-- Main Wrapper -->
		<div class="main-wrapper login-body pt-3">
			<div class="login-wrapper">
				<div class="container">
					<div class="loginbox">
						<div class="login-left">
							<!-- <img class="img-fluid" src="assets/img/Frame 1953.svg" alt="Logo"> -->
							<img class="img-fluid" src="./admin/image/<?php echo $gereralsettingdata["LoginLogo"]; ?>" alt="Logo">
						</div>
						<div class="login-right">
							<div class="login-right-wrap">
								<?php if ($loginError) { ?>
									<div class="alert alert-danger alert-dismissible fade show" role="alert">
										<strong>Error!</strong> <?php echo $loginError; ?>
										<button type="button" class="close" data-dismiss="alert" aria-label="Close">
											<span aria-hidden="true">x</span>
										</button>
									</div>
								<?php } ?>
								<h1>Login</h1>
								<p class="account-subtitle">Access to our dashboard</p>

								<!-- Form -->
								<form action="admin/action.php" id="loginForm" class="needs-validation" method="POST" novalidate>
									<div class="form-group">
										<input class="form-control" name="email" id="email" type="email" placeholder="Email" required>
									</div>
									<div class="form-group">
										<input class="form-control" name="password" id="password" type="password" placeholder="Password" required />
										<span class="far fa-eye" id="togglePassword" style="float: right; margin-right: 11px;  margin-top: -30px; position: relative; z-index: 2;"></span>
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
	</div>

	<!-- <script>
		$("#login").click(function() {
			var email = $("#email").val();
			if (email == '') {
				echo("invalid");
			}
		})
	</script> -->

	<script>
		/*
		 * **************************
		 * ? Password Eye Toggle Here
		 * **************************
		 */
		const togglePassword = document.querySelector('#togglePassword');
		const password = document.querySelector('#password');

		togglePassword.addEventListener('click', function(e) {
			// toggle the type attribute
			const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
			password.setAttribute('type', type);
			// toggle the eye slash icon
			this.classList.toggle('fa-eye-slash');
		});
	</script>


	<!-- jQuery -->
	<!-- <script src="assets/js/jquery.min.js"></script> -->
	<script src="https://code.jquery.com/jquery-3.4.1.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>

	
	<!-- Form-Validation -->
	<!-- <script src="admin/assets/js/form-validation.js"></script> -->

	<!-- Bootstrap Core JS -->
	<script src="assets/js/popper.min.js"></script>
	<script src="assets/js/bootstrap.min.js"></script>

	<!-- Custom JS -->
	<script src="assets/js/script.js"></script>



	<script>
		$("#loginForm").validate({
		/**
		 * *********************************
		 * !Showing Error Below Select2 Dropdown
		 * *********************************
		 */
		// errorPlacement: function(error, element) {
		// 	if (element.hasClass('show-error-below')) {
		// 		error.insertAfter(element.next('.select2-container'));
		// 	} else {
		// 		error.insertAfter(element);
		// 	}
		// },
		rules: {
			/**
			 * *********************************
			 * ? Login Validation Rules
			 * *********************************
			 */
			email: {
				required: true,
				email: true
			},
			password:{
				required: true,
				password: true
			}
		},
		/**
		 * *********************************
		 * ? Validation Errpor Messages
		 * *********************************
		 */
		messages: {
			email: {
				required: "Email is requied",
			},
			password: {
				required: "password is requied",
			}
		}
		});
	</script>

</body>

</html>