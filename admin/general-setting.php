<?php include "action.php";
$obj->checkLoggedIn(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
	<title>Reckon - General-Setting List Page</title>

	<!-- Favicon -->
	<!-- <link rel="shortcut icon" type="image/r" href="assets/img/r.png"> -->
	<link rel="shortcut icon" type="image/r" class="image-fluid" href="./image/<?php echo $gereralsettingdata['ReckonLogo']; ?>">

	<!-- Boxicons CDN Link -->
	<link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.3.1/css/all.min.css">

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">

	<!-- Fontawesome CSS -->
	<link rel="stylesheet" href="assets/css/font-awesome.min.css">

	<!-- Feathericon CSS -->
	<link rel="stylesheet" href="assets/css/feathericon.min.css">

	<!-- Datatables CSS -->
	<link rel="stylesheet" href="assets/plugins/datatables/datatables.min.css">

	<!-- Dropdown Select CSS -->
	<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
	<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
	<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script> -->


	<!-- Main CSS -->
	<link rel="stylesheet" href="assets/css/style.css">

	<!-- Jquery -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.2.1/jquery.min.js"></script>


	<?php include('style.php'); ?>

	<style>
		.file-wrapper {
			width: 100%;
			margin: auto;
			align-items: center;
			justify-content: center;
		}

		.upload-btn-wrapper {
			position: relative;
			display: flex;
			padding: 5px;
			cursor: pointer;
			align-items: center;
			justify-content: center;
		}

		.upload-file {
			border: 2px dashed #888;
			color: #00668D;
			background-color: white;
			width: 300px;
			height: 150px;
			border-radius: 8px;
			font-size: 15px;
			cursor: pointer;
		}

		.upload-btn-wrapper input[type=file] {
			width: 100%;
			position: absolute;
			left: 0;
			right: 0;
			top: 0;
			opacity: 0;
			cursor: pointer;
			min-height: 300px;
		}

		.success {
			display: none;
		}

		.success i {
			font-size: 22px;
			margin-left: 6px;
			margin-top: 10px;
			color: #00668D;
		}

		.font-50 {
			font-size: 50px;
		}

		.d-block {
			display: block;
		}

		.btn .upload-file {
			font-size: 13px;
		}

		.upload-btn {
			display: block;
			font-size: 18px;
			color: #00668D;
		}

		input[type="color"] {
			-webkit-appearance: none;
			border: none;
			width: 34px;
			height: 32px;
		}

		input[type="color"]::-webkit-color-swatch-wrapper {
			padding: 0;
		}

		input[type="color"]::-webkit-color-swatch {
			border: none;
		}
	</style>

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

				<!--Header-->
				<?php include("upper-header.php"); ?>
				<!-- /Header -->

				<!-- Page Header -->
				<!-- <div class="row">
					<div class="col-sm-7 col-auto">
						<h3 class="page-title" style="font-weight:600 ;">Admin</h3>
					</div>
				</div> -->
				<div class="row">
					<div class="col-md-12">
						<form action="" method="POST" enctype="multipart/form-data">
							<div class="card" style="box-shadow: 10px 10px 5px lightblue;">
								<div class="card-body">
									<div class="row pb-1">
										<div class="col-sm-7 col-auto">
											<h3 class="page-title" style="font-weight:600 ;">General Setting</h2>
										</div>
									</div>
									<div class="row text-center">
										<div class="col-sm-6 col-md-3">
											<div class="file-wrapper" style="box-shadow: 10px 10px 5px lightblue;">
												<label for="" style="font-weight:900;">Reckon Logo</label>
												<div class="upload-btn-wrapper">
													<button class="btn upload-file font-weight-500">
														<span class="upload-btn">
															<i class="fas fa-cloud-upload-alt d-block font-50 pb-2"></i>
															Upload File
														</span>
														<span class="upload-select-button" id="blankFile">
															Max 2MB, Png.
														</span>
														<span class="success">
															<i class="far fa-check-circle text-success"></i>
														</span>
														<br>
														<span>
															<?php echo $gereralsettingdata["ReckonLogo"]; ?>
														</span>
													</button>
													<input type="file" name="reckonlogo" value="<?php echo $gereralsettingdata["ReckonLogo"]; ?>" id="selectfile">
													<span></span>
												</div>
											</div>
										</div>
										<div class="col-sm-6 col-md-3">
											<div class="file-wrapper" style="box-shadow: 10px 10px 5px lightblue;">
												<label for="" style="font-weight:900;">Login</label>
												<div class="upload-btn-wrapper">
													<button class="btn upload-file font-weight-500">
														<span class="upload-btn">
															<i class="fas fa-cloud-upload-alt d-block font-50 pb-2"></i>
															Upload File
														</span>
														<span class="upload-select-button" id="blankFile">
															Max 2MB, Png.
														</span>
														<span class="success">
															<i class="far fa-check-circle text-success"></i>
														</span>
														<br>
														<span>
															<?php echo $gereralsettingdata["LoginLogo"]; ?>
														</span>
													</button>
													<input type="file" name="login" value="<?php echo $gereralsettingdata["LoginLogo"]; ?>" id="selectfile">
												</div>
											</div>
										</div>
										<div class="col-sm-6 col-md-3">
											<div class="file-wrapper" style="box-shadow: 10px 10px 5px lightblue;">
												<label for="" style="font-weight:900;">Demo</label>
												<div class="upload-btn-wrapper">
													<button class="btn upload-file font-weight-500">
														<span class="upload-btn">
															<i class="fas fa-cloud-upload-alt d-block font-50 pb-2"></i>
															Upload File
														</span>
														<span class="upload-select-button" id="blankFile">
															Max 2MB, Png.
														</span>
														<span class="success">
															<i class="far fa-check-circle text-success"></i>
														</span>
														<br>
														<span>
															<?php echo $gereralsettingdata["DemoLogo"]; ?>
														</span>
													</button>
													<input type="file" name="demo" value="<?php echo $gereralsettingdata["DemoLogo"]; ?>" id="selectfile">
												</div>
											</div>
										</div>
										<div class="col-sm-6 col-md-3">
											<div class="file-wrapper" style="box-shadow: 10px 10px 5px lightblue;">
												<label for="" style="font-weight:900;">Favicon</label>
												<div class="upload-btn-wrapper">
													<button class="btn upload-file font-weight-500">
														<span class="upload-btn">
															<i class="fas fa-cloud-upload-alt d-block font-50 pb-2"></i>
															Upload File
														</span>
														<span class="upload-select-button" id="blankFile">
															Max 2MB, Png, Ico.
														</span>
														<span class="success">
															<i class="far fa-check-circle text-success"></i>
														</span>
														<br>
														<span>
															<?php echo $gereralsettingdata["FaviconLogo"]; ?>
														</span>
													</button>
													<input type="file" name="favicon" value="<?php echo $gereralsettingdata["FaviconLogo"]; ?>" id="selectfile">
												</div>
											</div>
										</div>
									</div>
									<div class="row pt-4">
										<div class="col-sm-7 auto">
											<h6 class="page-title" style="font-weight:900 ;">Colors</h6>
										</div>
									</div>
									<div class="row pt-1">
										<div class="col-sm-6 mb-3">
											<div class="row">
												<div class="col-xs-2 col-sm-6 col-md-5 col-lg-4">
													<div class="form-group">
														<label style="font-weight:900;"> Primary Color </label>
													</div>
												</div>
												<div class="col-xs-1 col-sm-4 col-md-2 col-lg-2">
													<div class="form-group">
														<input type="color" name="primarycolor" value="<?php echo $gereralsettingdata["PrimaryColor"]; ?>">
													</div>
												</div>
											</div>
										</div>
										<div class="col-sm-6 mb-3">
											<div class="row">
												<div class="col-xs-2 col-sm-6 col-md-5 col-lg-4">
													<div class="form-group">
														<label style="font-weight:900;" class="justify-content-center"> Secondary Color </label>
													</div>
												</div>
												<div class="col-xs-1 col-sm-4 col-md-2 col-lg-2">
													<div class="form-group">
														<input type="color" name="secondarycolor" value="<?php echo $gereralsettingdata["SecondaryColor"]; ?>">
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="row pt-3">
										<div class="col-md-6">
											<label style="font-weight: 800;">Font Size</label>
											<div class="form-group">
												<select name="fsize" class="form-control">
													<option value="<?php echo $gereralsettingdata["FontSize"]; ?>"><?php echo $gereralsettingdata["FontSize"]; ?></option>
													<option value="8px">10px</option>
													<option value="12px">12px</option>
													<option value="14px">14px</option>
													<option value="15px">15px</option>
													<option value="16px">16px</option>
													<option value="18px">18px</option>
												</select>
											</div>
										</div>
										<div class="col-md-6">
											<label style="font-weight: 800;">Font Style</label>
											<div class="form-group">
												<select name="fstyle" class="form-control">
													<option value="<?php echo $gereralsettingdata["FontStye"]; ?>"><?php echo $gereralsettingdata["FontStye"]; ?></option>
													<option value="Poppins">Poppins</option>
													<option value="Arial Black">Arial Black</option>
													<option value="Calibri Light">Calibri Light</option>
													<option value="Times New Roman">Times New Roman</option>
												</select>
											</div>
										</div>
									</div>
									<div class="row pt-2">
										<div class="col-sm-6">
											<label for="inputPhone3" style="font-weight: 800;">Phone</label>
											<input type="text" class="form-control" id="txtnumber" value="<?php echo $gereralsettingdata["Phone"]; ?>" maxlength="12" name="phone" placeholder="0344-5944533" required>
										</div>
										<div class="col-sm-6">
											<label for="inputAddress3" style="font-weight: 800;">Address</label>
											<input type="text" class="form-control" id="inputAddress3" value="<?php echo $gereralsettingdata["Address"]; ?>" name="address" placeholder="ABCD, Lahore" required>
										</div>
									</div>
								</div>
							</div>
							<div class="card" style="box-shadow: 10px 10px 5px lightblue;">
								<div class="card-body">
									<div class="row">
										<div class="col-sm-7 col-auto">
											<h3 class="page-title" style="font-weight:600 ;">Feature Settings</h3>
										</div>
									</div>
									<div class="row">
										<div class="col-md-4">
											<fieldset class="form-group">
												<div class="row">
													<div class="col-sm-10">
														<legend class="col-form-label  pt-0" style="font-weight: 700;">For User</legend>
														<!-- Default checkbox -->
														<div class="form-check">
															<input class="form-check-input" type="checkbox" name="gridRadios" value="View User" id="flexViewUser" />
															<label class="form-check-label" for="flexViewUser">View User</label>
														</div>

														<!-- Checked checkbox -->
														<div class="form-check">
															<input class="form-check-input" type="checkbox" name="gridRadios" value="Edit User" id="flexEditUser" />
															<label class="form-check-label" for="flexEditUser">Edit User</label>
														</div>
														<div class="form-check">
															<input class="form-check-input" type="checkbox" name="gridRadios" value="Add User" id="flexAddUser" />
															<label class="form-check-label" for="flexAdd User">Add User</label>
														</div>
														<div class="form-check">
															<input class="form-check-input" type="checkbox" name="gridRadios" value="Delete User" id="flexDeleteUser" />
															<label class="form-check-label" for="flexDelete User">Delete User</label>
														</div>
													</div>
												</div>
											</fieldset>
										</div>
										<div class="col-md-4">
											<fieldset class="form-group">
												<div class="row">
													<div class="col-sm-10">
														<legend class="col-form-label  pt-0" style="font-weight: 700;">For Customers</legend>
														<!-- Checked checkbox -->
														<div class="form-check">
															<input class="form-check-input" type="checkbox" value="View Customer" id="flexViewCustomer" />
															<label class="form-check-label" for="flexViewCustomer">View Customer</label>
														</div>
														<!-- Checked checkbox -->
														<div class="form-check">
															<input class="form-check-input" type="checkbox" value="Edit Customer" id="flexEditCustomer" />
															<label class="form-check-label" for="flexEditCustomer">Edit Customer</label>
														</div>
														<!-- Checked checkbox -->
														<div class="form-check">
															<input class="form-check-input" type="checkbox" value="Delete Customer" id="flexDelete Customer" />
															<label class="form-check-label" for="flexDelete Customer">Delete Customer</label>
														</div>
														<!-- Checked checkbox -->
														<div class="form-check">
															<input class="form-check-input" type="checkbox" value="Add Customer" id="flexAddCustomer" />
															<label class="form-check-label" for="flexAddCustomer">Add Customer</label>
														</div>
														<!-- Checked checkbox -->
														<div class="form-check">
															<input class="form-check-input" type="checkbox" value="View Profile" id="flexViewProfile" />
															<label class="form-check-label" for="flexViewProfile">View Profile</label>
														</div>
													</div>
												</div>
											</fieldset>
										</div>
										<div class="col-md-4">
											<fieldset class="form-group">
												<div class="row">
													<div class="col-sm-10">
														<legend class="col-form-label  pt-0" style="font-weight: 700;">For Admin</legend>
														<!-- Checked checkbox -->
														<div class="form-check">
															<input class="form-check-input" type="checkbox" value=" ViewAdminSettings" id="flexViewAdminSettings" />
															<label class="form-check-label" for="flexViewAdminSettings">View Admin Settings</label>
														</div>
														<!-- Checked checkbox -->
														<div class="form-check">
															<input class="form-check-input" type="checkbox" value=" View Dashboard" id="flexViewDashboard" />
															<label class="form-check-label" for="flexViewDashboard">View Dashboard</label>
														</div>
														<!-- Checked checkbox -->
														<div class="form-check">
															<input class="form-check-input" type="checkbox" value="View Reports" id="flexViewReports" />
															<label class="form-check-label" for="flexViewReports">View Reports</label>
														</div>
														<!-- Checked checkbox -->
														<div class="form-check">
															<input class="form-check-input" type="checkbox" value="View Scheduling" id="flexViewScheduling" />
															<label class="form-check-label" for="flexViewScheduling">View Scheduling</label>
														</div>
													</div>
												</div>
											</fieldset>
										</div>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-sm-12 text-right mb-4">
									<div class="btn-group shadow-0" role="group" style="box-shadow: 10px 10px 5px lightblue;">
										<input type="hidden" value="<?php echo $gereralsettingdata["ID"]; ?>" name="generalsettingid">
										<?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("Admin - General Settings", "Create") == true) { ?>
											<input type="reset" class="btn btn-light" value="Cancel"></input>
											<input class="btn bg-primary" type="submit" style="color:#fff ;" name="generalsetting" value="Save"></input>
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
		$("#selectfile").bind('change', function() {
			var filename = $("#selectfile").val();
			if (/^s*$/.test(filename)) {
				$("#blankFile").text("No File Chosen..");
				$(".success").hide();
			} else {
				$("#blankFile").text(filename.replace("C:\\fakepath\\", ""));
				$(".success").show();
			}
		})
	</script>

	<!-- <script>
		$(document).ready(function() {
			$(".select").select2();
		});
	</script> -->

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

</html>