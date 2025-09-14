<?php
include "action.php";
$obj->checkLoggedIn();
$showAlert = false;
$showError = false;
$emailError = "";
$checkemail = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$username = $_POST["email"];
	$phone = $_POST["phone"];
	$password = $_POST["resetpassword"];
	$cpassword = $_POST["confirmpassword"];

	$exists = false;
	if (($password == $cpassword) && $exists == false) {
		$sql = "SELECT Phone,Email FROM add_user WHERE Phone = '$phone' and Email = '$username'";
		$result = mysqli_query($obj->conn, $sql);
		if ($result) {
			$where = array("Email" => $username);
			$my_array = array(
				'Password' => $_POST["resetpassword"],
				'ConfirmPassword' => $_POST["confirmpassword"]
			);
			if ($obj->update_record("add_user", $where, $my_array)) {
				$showAlert = "Password Reset!";
			} else {
				echo $obj->conn->error;
				$obj->conn->close();
			}
		} else {
			echo $obj->conn->error;
			$obj->conn->close();
		}
	} else {
		$showError = "Passwords do not match";
	}
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
	<title>Reckon - Unlock-User List Page</title>

	<!-- Favicon -->
	<link rel="shortcut icon" type="image/r" href="assets/img/r.png">

	<!-- Boxicons CDN Link -->
	<link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">

	<!-- Fontawesome CSS -->
	<link rel="stylesheet" href="assets/css/font-awesome.min.css">

	<!-- Feathericon CSS -->
	<link rel="stylesheet" href="assets/css/feathericon.min.css">

	<!-- Datatables CSS -->
	<link rel="stylesheet" href="assets/plugins/datatables/datatables.min.css">

	<!-- Main CSS -->
	<link rel="stylesheet" href="assets/css/style.css">

	<!-- Jquery -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.2.1/jquery.min.js"></script>

	<?php include("style.php"); ?>
</head>

<body>

	<!-- Main Wrapper -->
	<div class="main-wrapper">


		<!-- Sidebar Satrt -->
		<?php require 'assets/sidebar/sidebar.php'; ?>
		<!-- Sidebar Satrt End -->

		<!-- Page Wrapper -->
		<div class="page-wrapper">
			<div class="content container-fluid">

				<!-- Header -->
				<?php include("upper-header.php"); ?>
				<!-- Header End -->

				<!-- Page Header -->
				<?php if ($showAlert) { ?>
					<div class="alert alert-success alert-dismissible fade show" role="alert">
						<strong>Success!</strong> <?php echo $showAlert; ?>
						<button type="button" class="close" data-dismiss="alert" aria-label="Close">
							<span aria-hidden="true">×</span>
						</button>
					</div>
				<?php } ?>
				<?php if ($showError) { ?>
					<div class="alert alert-danger alert-dismissible fade show" role="alert">
						<strong>Error!</strong> <?php echo $showError; ?>
						<button type="button" class="close" data-dismiss="alert" aria-label="Close">
							<span aria-hidden="true">×</span>
						</button>
					</div>
				<?php } ?>

				<!-- Page Wraaper -->
				<!-- <div class="row pt-4">
					<div class="col-sm-7 col-auto">
						<h3 class="page-title" style="font-weight:800 ;">Admin</h3>
					</div>
				</div> -->
				<div class="row">
					<div class="col-md-12">
						<form action="" method="POST">
							<div class="card" style="box-shadow: 10px 10px 5px lightblue;">
								<div class="card-body">
									<div class="row">
										<div class="col-sm-7 col-auto">
											<h3 class="page-title" style="font-weight:800 ;">Unlock User</h3>
										</div>
									</div>
									<div class="row">
										<div class="col-md-12">
											<div class="row pt-4">
												<div class="col-sm-6">
													<div>
														<label for="inputEmail3" style="font-weight: 800;">Email</label>
														<input type="email" class="form-control" id="inputEmail3" name="email" placeholder="Email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" required>
													</div>
												</div>
												<div class="col-sm-6">
													<label for="inputPhone3" style="font-weight: 800;">Phone</label>
													<input type="text" class="form-control" id="txtnumber" maxlength="12" name="phone" placeholder="03xx-xxxxxxx" required>
												</div>
											</div>
											<div class="row pt-4">
												<div class="col-sm-6">
													<label for="inputResetPassword3" style="font-weight: 800;">New Password</label>
													<input type="password" class="form-control" pattern="/^[a-zA-Z0-9!@#\$%\^\&*_=+-]{8,12}$/g" id="inputResetPassword3" name="resetpassword" placeholder="New Password" required>
												</div>
												<div class="col-sm-6">
													<label for="inputConfirmPassword3" style="font-weight: 800;">Confirm Password</label>
													<input type="password" class="form-control" pattern="/^[a-zA-Z0-9!@#\$%\^\&*_=+-]{8,12}$/g" id="inputConfirmPassword3" name="confirmpassword" placeholder="Confirm Password" required>
													<small style="font-size:12px; color:lightslategray">Make Sure Enter Correct Password</small>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-sm-12 text-right mb-4">
									<div class="btn-group shadow-0" role="group" style="box-shadow: 10px 10px 5px lightblue;">
									<?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("Admin - Unlock User", "Create") == true) { ?>
										<input class="btn bg-primary" type="submit" style="color:#fff ;" value="Unlock" name="unlockuser"></input>
									<?php } ?>
									</div>
								</div>
							</div>
						</form>
					</div>
				</div>

				<!-- Add Customer Modal -->
				<?php require 'assets/modal/customer-modal.php'; ?>
				<!-- Add Customer Modal-->

			</div>
		</div>
	</div>
	<!-- /Page Wrapper -->

	<script>
		let sidebar = document.querySelector(".sidebar");
		let closeBtn = document.querySelector("#btn");
		let searchBtn = document.querySelector(".bx-search");

		closeBtn.addEventListener("click", () => {
			sidebar.classList.toggle("open");
			menuBtnChange(); //calling the function(optional)
		});

		searchBtn.addEventListener("click", () => { // Sidebar open when you click on the search iocn
			sidebar.classList.toggle("open");
			menuBtnChange(); //calling the function(optional)
		});

		// following are the code to change sidebar button(optional)
		function menuBtnChange() {
			if (sidebar.classList.contains("open")) {
				closeBtn.classList.replace("bx-menu", "bx-menu-alt-right"); //replacing the iocns class
			} else {
				closeBtn.classList.replace("bx-menu-alt-right", "bx-menu"); //replacing the iocns class
			}
		}
	</script>

	<script>
		$(function() {

			$('#txtnumber').keydown(function(e) {
				var key = e.charCode || e.keyCode || 0;
				$text = $(this);
				if (key !== 8 && key !== 9) {
					if ($text.val().length === 4) {
						$text.val($text.val() + '-');
					}

				}

				return (key == 8 || key == 9 || key == 46 || (key >= 48 && key <= 57) || (key >= 96 && key <= 105));
			})
		});
	</script>

	<!-- jQuery -->
	<!-- <script src="assets/js/jquery-3.2.1.min.js"></script> -->

	<!-- Bootstrap Core JS -->
	<script src="assets/js/popper.min.js"></script>
	<script src="assets/js/bootstrap.min.js"></script>

	<!-- Slimscroll JS -->
	<script src="assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>

	<!-- Datatables JS -->
	<script src="assets/plugins/datatables/jquery.dataTables.min.js"></script>
	<script src="assets/plugins/datatables/datatables.min.js"></script>

	<!-- Custom JS -->
	<script src="assets/js/script.js"></script>

</body>

<!-- Mirrored from dreamguys.co.in/demo/doccure/admin/appointment-list.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 30 Nov 2019 04:12:49 GMT -->

</html>