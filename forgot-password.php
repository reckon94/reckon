<?php
include "admin/action.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Reckon Forgot-Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">

    <!-- Favicons -->
    <link href="assets/img/r.png" rel="icon">

    <!-- Boxicons CDN Link -->
    <!-- <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'> -->

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/style1.css">



    <?php include "admin/style.php"; ?>

</head>

<body>
    <div>
        <!-- Header -->
        <header class="header mb-5">
            <nav class="navbar navbar-expand-lg header-nav">
                <div class="container-fluid">
                    <div>
                        <a href="login.php" class="navbar-brand logo">
                            <img src="./admin/image/<?php echo $gereralsettingdata["DemoLogo"]; ?>" class="img-fluid" alt="Logo">
                        </a>
                    </div>
                    <ul class="nav">
                        <li>
                            <div class="header-contact-detail">
                                <i class="fas fa-phone-alt" style="color: #fff;"></i>
                                <a href="tel:<?php echo $gereralsettingdata["Phone"]; ?>" style="color: #fff;"><?php echo $gereralsettingdata["Phone"]; ?></a>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
        </header>
        <!-- /Header -->
    </div>

    <!-- Main Wrapper -->
    <div class="main-wrapper login-body1">
        <div class="login-wrapper1">
            <div class="container">
                <div class="loginbox1">
                    <div class="login-left1">
                        <img class="img-fluid" src="./admin/image/<?php echo $gereralsettingdata["DemoLogo"]; ?>" alt="Logo">
                        <!-- <img class="img-fluid" src="assets/img/Frame 1953.svg" alt="Logo"> -->
                    </div>
                    <div class="login-right1">
                        <div class="login-right-wrap1">
                            <h5 style="font-size: x-large;">Forgot Password</h5>
                            <p class="account-subtitle">Reset Password</p>
							<!-- Form -->
							<form action="admin/action.php" class="needs-validation" method="POST" novalidate>
								<div class="form-group">
									<input class="form-control" name="resetPassword" id="resetPassword" type="resetPassword" placeholder="Reset Password" required>
                                    <span class="far fa-eye" id="togglePassword" style="float: right; margin-right: 11px;  margin-top: -30px; position: relative; z-index: 2;"></span>
								</div>
								<div class="form-group">
									<button class="btn  btn-block btn-lg login-btn" id="login" style="color:#fff; background:#00D3F3;" type="submit" name="login">Reset Password</button>
								</div>
							</form>
							<!-- /Form -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Main Wrapper -->

	<script>
		/*
		* **************************
		* ? Password Eye Toggle Here
		* **************************
		*/
		const togglePassword = document.querySelector('#togglePassword');
		const password = document.querySelector('#resetPassword');

		togglePassword.addEventListener('click', function(e) {
			// toggle the type attribute
			const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
			password.setAttribute('type', type);
			// toggle the eye slash icon
			this.classList.toggle('fa-eye-slash');
		});
	</script>

    <!-- jQuery -->
    <script src="assets/js/jquery-3.2.1.min.js"></script>

    <!-- Form-Validation js -->
    <script src="admin/assets/js/form-validation.js"></script>

    <!-- Slimscroll JS -->
    <script src="assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>

    <!-- Bootstrap Core JS -->
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>

    <!-- Custom JS -->
    <script src="assets/js/script.js"></script>

</body>

</html>