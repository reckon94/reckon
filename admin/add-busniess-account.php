<?php
include "action.php";
$obj->checkLoggedIn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
	<title>Reckon - Busniess-Account List Page</title>

	<!-- Favicon -->
	<link rel="shortcut icon" type="image/x-icon" href="assets/img/r.png">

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

	<?php include "style.php"; ?>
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
				<div class="row pt-4">
					<div class="col-sm-7 col-auto">
						<h3 class="page-title" style="font-weight:800 ;">Busniess Account</h3>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<?php
						if (isset($_GET["update_request"])) {
							$id = $_GET["ID"] ?? null;
							$where = array("ID" => $id);
							$row = $obj->select_record("request_a_demo", $where);
						?>
							<form action="action.php" method="POST">
								<div class="card">
									<div class="card-body">
										<div class="row">
											<div class="col-sm-7 col-auto">
												<h3 class="page-title" style="font-weight:800 ;">Busniess Account Details</h3>
											</div>
										</div>
										<div class="row">
											<div class="col-md-12">
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputName3" style="font-weight: 800;"><i></i>Busniess Code</label>
														<input type="text" class="form-control" value="<?php echo $row["ID"]; ?>" name="bcode" id="inputName3" placeholder="Busniess Code" required readonly>
													</div>
													<div class="col-sm-6">
														<label for="inputGender3" style="font-weight: 800;"><i></i>Busniess Name</label>
														<input type="text" class="form-control" value="<?php echo $row["BusniessName"]; ?>" name="bname" id="inputGender3" placeholder="Busniess Name" required>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputName3" style="font-weight: 800;"><i></i>Name</label>
														<input type="text" class="form-control" value="<?php echo $row["Name"]; ?>" name="name" id="inputName3" placeholder="Your Name" required>
													</div>
													<div class="col-sm-6">
														<div>
															<label for="inputEmail3" style="font-weight: 800;">Email</label>
															<input type="email" class="form-control" id="inputEmail3" name="email" value="<?php echo $row["Email"]; ?>" placeholder="Email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" required>
														</div>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputPhone3" style="font-weight: 800;">Phone</label>
														<input type="tel" class="form-control" id="txtnumber" maxlength="12" value="<?php echo $row["Phone"]; ?>" name="phone" placeholder="03xx-xxxxxxx" required>
													</div>
													<div class="col-sm-6">
														<label for="inputAddress3" style="font-weight: 800;">Address</label>
														<input type="text" class="form-control" id="inputAddress3" value="" name="address" placeholder="Address" required>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputCnic3" style="font-weight: 800;">CNIC</label>
														<input type="text" class="form-control" id="cnicnumber" maxlength="15" name="cnic" placeholder="CNIC: 3xxxx-xxxxxxx-x" required>
													</div>
													<div class="col-sm-6">
														<label for="inputstatus3" style="font-weight: 800;">Status</label>
														<select name="status" class="form-control select">
															<option aria-readonly="true">Select Status</option>
															<option value="Trial">Trial</option>
															<option value="Active">Active</option>
															<option value="InActive">InActive</option>
															<option value="Suspended">Suspended</option>
														</select>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputCity3" style="font-weight: 800;">City</label>
														<!-- <input type="text" class="form-control" id="inputCity3" value="<?php echo $row["City"]; ?>" name="city" placeholder="City" required> -->
														<!-- <select name="city" class="form-control select">
															<option value="<?php echo $row["City"]; ?>"><?php echo $row["City"]; ?></option>
															<option value="Retail">Lahore</option>
															<option value="Karachi">Karachi</option>
															<option value="Others">Peshawar</option>
														</select> -->
														<?php
														error_reporting(E_ALL);
														ini_set('display_errors', 1);

														$filename = 'pk.txt';
														$eachlines = file($filename, FILE_IGNORE_NEW_LINES);
														?>
														<select class="form-control select" name="city">
															<option value="<?php echo $row["City"]; ?>"><?php echo $row["City"]; ?></option>
															<?php foreach ($eachlines as $lines) { ?>
																<option value="<?php echo $lines; ?>"> <?php echo $lines; ?> </option>
															<?php } ?>
														</select>
													</div>
													<div class="col-sm-6">
														<label for="inputtype3" style="font-weight: 800;">SoftwareTypes</label>
														<select class="form-control select" name="type">
															<option value="<?php echo $row["SoftwareTypes"]; ?>"><?php echo $row["SoftwareTypes"]; ?></option>>
															<option value="Retail Management System">Retail Management System</option>
															<option value="Gym Management System">Gym Management System</option>
															<option value="Salon Management System">Salon Management System</option>
															<option value="Club Management System">Club Management System</option>
															<option value="Practice Management System">Practice Management System</option>
															<option value="Event Management System">Event Management System</option>
														</select>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="card">
									<div class="card-body">
										<div class="row">
											<div class="col-sm-7 col-auto">
												<h3 class="page-title" style="font-weight:800 ;">Busniess Account Rights</h3>
											</div>
										</div>
										<div class="row">
											<div class="col-md-3">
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
											<div class="col-md-3">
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
											<div class="col-md-3">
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
											<div class="col-md-3">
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
										<div class="btn-group shadow-0" role="group">
											<input type="reset" class="btn btn-light" value="Cancel"></input>
											<input class="btn bg-primary" type="submit" style="color:#fff ;" name="add-busniess-trail-account" value="Save"></input>
										</div>
									</div>
								</div>
							</form>
						<?php
						} elseif (isset($_GET["update_BusniessA"])) {
							$id = $_GET["BusniessCode"];
							$where = array("BusniessCode" => $id);
							$row = $obj->select_record("add_busniess_account", $where);
						?>
							<form action="action.php" method="POST">
								<div class="card">
									<div class="card-body">
										<div class="row">
											<div class="col-sm-7 col-auto">
												<h3 class="page-title" style="font-weight:800 ;">Busniess Account Details</h3>
											</div>
										</div>
										<div class="row">
											<div class="col-md-12">
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputName3" style="font-weight: 800;"><i></i>Busniess Code</label>
														<input type="text" class="form-control" name="bcode" value="<?php echo $row["BusniessCode"]; ?>" id="inputName3" placeholder="Busniess Code" required readonly>
													</div>
													<div class="col-sm-6">
														<label for="inputGender3" style="font-weight: 800;"><i></i>Busniess Name</label>
														<input type="text" class="form-control" name="bname" id="inputGender3" value="<?php echo $row["BusniessName"]; ?>" placeholder="Busniess Name" required>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputName3" style="font-weight: 800;"><i></i>Name</label>
														<input type="text" class="form-control" value="<?php echo $row["Name"]; ?>" name="name" id="inputName3" placeholder="Your Name" required>
													</div>
													<div class="col-sm-6">
														<div>
															<label for="inputEmail3" style="font-weight: 800;">Email</label>
															<input type="email" class="form-control" id="inputEmail3" value="<?php echo $row["Email"]; ?>" name="email" placeholder="Email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" required>
														</div>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputPhone3" style="font-weight: 800;">Phone</label>
														<input type="text" class="form-control" id="txtnumber" value="<?php echo $row["Phone"]; ?>" pattern="[0-9]{4}-[0-9]{7}" name="phone" placeholder="03xx-xxxxxxx" required>
													</div>
													<div class="col-sm-6">
														<label for="inputAddress3" style="font-weight: 800;">Address</label>
														<input type="text" class="form-control" id="inputAddress3" value="<?php echo $row["Address"]; ?>" name="address" placeholder="Address" required>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputCnic3" style="font-weight: 800;">CNIC</label>
														<input type="text" class="form-control" id="cnicnumber" value="<?php echo $row["CNIC"]; ?>" pattern="[0-9]{5}-[0-9]{7}-[0-9]{1}" name="cnic" placeholder="CNIC: 3xxxx-xxxxxxx-x" required>
													</div>
													<div class="col-sm-6">
														<div>
															<label for="inputstatus3" style="font-weight: 800;">Status</label>
															<select name="status" class="form-control select">
																<option aria-readonly="true">Select Status</option>
																<option value="Trial">Trial</option>
																<option value="Active">Active</option>
																<option value="InActive">InActive</option>
																<option value="Suspended">Suspended</option>
															</select>
														</div>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<div class="form-group">
															<label style="font-weight: 800;">City</label>
															<!-- <select name="city" class="form-control select">
																<option value="<?php echo $row["City"]; ?>"><?php echo $row["City"]; ?></option>
																<option value="" disabled>Select City</option>
																<option value="Retail">Lahore</option>
																<option value="Karachi">Karachi</option>
																<option value="Others">Peshawar</option>
															</select> -->
															<?php
															error_reporting(E_ALL);
															ini_set('display_errors', 1);

															$filename = 'pk.txt';
															$eachlines = file($filename, FILE_IGNORE_NEW_LINES);
															?>
															<select class="form-control select" name="city">
																<option value="<?php echo $row["City"]; ?>"><?php echo $row["City"]; ?></option>
																<?php foreach ($eachlines as $lines) { ?>
																	<option value="<?php echo $lines; ?>"> <?php echo $lines; ?> </option>
																<?php } ?>
															</select>
														</div>
													</div>
													<div class="col-sm-6">
														<div class="form-group">
															<label style="font-weight: 800;">Type</label>
															<select name="type" class="form-control select">
																<option value="<?php echo $row["Type"]; ?>"><?php echo $row["Type"]; ?></option>
																<option value="Retail Management System">Retail Management System</option>
																<option value="Gym Management System">Gym Management System</option>
																<option value="Salon Management System">Salon Management System</option>
																<option value="Club Management System">Club Management System</option>
																<option value="Practice Management System">Practice Management System</option>
																<option value="Event Management System">Event Management System</option>
															</select>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="card">
									<div class="card-body">
										<div class="row">
											<div class="col-sm-7 col-auto">
												<h3 class="page-title" style="font-weight:800 ;">Busniess Account Rights</h3>
											</div>
										</div>
										<div class="row">
											<div class="col-md-3">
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
											<div class="col-md-3">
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
											<div class="col-md-3">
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
											<div class="col-md-3">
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
										<div class="btn-group shadow-0" role="group">
											<input type="reset" class="btn btn-light" value="Cancel"></input>
											<input class="btn bg-primary" type="submit" style="color:#fff ;" name="edit-busniess-account" value="Update"></input>
										</div>
									</div>
								</div>
							</form>
						<?php
						} else {
						?>
							<form action="action.php" method="POST">
								<div class="card">
									<div class="card-body">
										<div class="row">
											<div class="col-sm-7 col-auto">
												<h3 class="page-title" style="font-weight:800 ;">Busniess Account Details</h3>
											</div>
										</div>
										<div class="row">
											<div class="col-md-12">
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputName3" style="font-weight: 800;"><i></i>Busniess Code</label>
														<input type="text" class="form-control" name="bcode" id="inputName3" placeholder="Busniess Code" required readonly>
													</div>
													<div class="col-sm-6">
														<label for="inputGender3" style="font-weight: 800;"><i></i>Busniess Name</label>
														<input type="text" class="form-control" name="bname" id="inputGender3" placeholder="Busniess Name" required>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputName3" style="font-weight: 800;"><i></i>Name</label>
														<input type="text" class="form-control" name="name" id="inputName3" placeholder="Your Name" required>
													</div>
													<div class="col-sm-6">
														<div>
															<label for="inputEmail3" style="font-weight: 800;">Email</label>
															<input type="email" class="form-control" id="inputEmail3" name="email" placeholder="Email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" required>
														</div>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputPhone3" style="font-weight: 800;">Phone</label>
														<input type="text" class="form-control" id="txtnumber" maxlength="12" name="phone" placeholder="03xx-xxxxxxx" required>
													</div>
													<div class="col-sm-6">
														<label for="inputAddress3" style="font-weight: 800;">Address</label>
														<input type="text" class="form-control" id="inputAddress3" name="address" placeholder="Address" required>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputCnic3" style="font-weight: 800;">CNIC</label>
														<input type="text" class="form-control" id="cnicnumber" maxlength="15" name="cnic" placeholder="CNIC: 3xxxx-xxxxxxx-x" required>
													</div>
													<div class="col-sm-6">
														<label for="inputstatus3" style="font-weight: 800;">Status</label>
														<select name="status" class="form-control select">
															<option aria-readonly="true">Select Status</option>
															<option value="Trial">Trial</option>
															<option value="Active">Active</option>
															<option value="InActive">InActive</option>
															<option value="Suspended">Suspended</option>
														</select>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<div class="form-group">
															<label style="font-weight: 800;">City</label>
															<div class="form-group">
																<?php
																error_reporting(E_ALL);
																ini_set('display_errors', 1);

																$filename = 'pk.txt';
																$eachlines = file($filename, FILE_IGNORE_NEW_LINES);
																?>
																<select class="form-control select" name="city">
																	<option aria-readonly="true">Select City</option>
																	<?php foreach ($eachlines as $lines) { ?>
																		<option value="<?php echo $lines; ?>"> <?php echo $lines; ?> </option>
																	<?php } ?>
																</select>
															</div>
														</div>
													</div>
													<div class="col-sm-6">
														<div class="form-group">
															<label style="font-weight: 800;">Type</label>
															<select name="type" class="form-control select">
																<option aria-readonly="true">Select Type</option>
																<option value="Retail Management System">Retail Management System</option>
																<option value="Gym Management System">Gym Management System</option>
																<option value="Salon Management System">Salon Management System</option>
																<option value="Club Management System">Club Management System</option>
																<option value="Practice Management System">Practice Management System</option>
																<option value="Event Management System">Event Management System</option>
															</select>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="card">
									<div class="card-body">
										<div class="row">
											<div class="col-sm-7 col-auto">
												<h3 class="page-title" style="font-weight:800 ;">Busniess Account Rights</h3>
											</div>
										</div>
										<div class="row">
											<div class="col-md-3">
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
											<div class="col-md-3">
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
											<div class="col-md-3">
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
											<div class="col-md-3">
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
										<div class="btn-group shadow-0" role="group">
											<input type="reset" class="btn btn-light" value="Cancel"></input>
											<input class="btn bg-primary" type="submit" style="color:#fff ;" name="add-busniess-account" value="Save"></input>
										</div>
									</div>
								</div>
							</form>
						<?php
						}
						?>
					</div>
				</div>
			</div>
		</div>
		<!-- /Page Wrapper -->

		<!-- Add Customer Modal -->
		<?php require 'assets/modal/customer-modal.php'; ?>
		<!-- Add Customer Modal-->

	</div>
	<!-- /Main Wrapper -->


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

		$(function() {

			$('#cnicnumber').keydown(function(e) {
				var key = e.charCode || e.keyCode || 0;
				$text = $(this);
				if (key !== 8 && key !== 9) {
					if ($text.val().length === 5) {
						$text.val($text.val() + '-');
					}
					if ($text.val().length === 13) {
						$text.val($text.val() + '-');
					}
				}

				return (key == 8 || key == 9 || key == 46 || (key >= 48 && key <= 57) || (key >= 96 && key <= 105));
			})
		});
	</script>

	<!-- jQuery -->
	<script src="assets/js/jquery-3.2.1.min.js"></script>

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

