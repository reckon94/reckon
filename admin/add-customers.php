<?php
include "action.php";
$obj->checkLoggedIn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
	<title>Reckon - Customers List Page</title>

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

				<!--Header-->
				<?php include("upper-header.php"); ?>
				<!-- /Header -->


				<!-- Page Header -->
				<div class="row pt-4">
					<div class="col-sm-7 col-auto">
						<h3 class="page-title" style="font-weight:800 ;">Customers</h3>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<?php
						if (isset($_GET["update_customer"])) {
							$id = $_GET["CustomerID"];
							$where = array("CustomerID" => $id);
							$row = $obj->select_record("add_customers", $where);
						?>
							<form action="action.php" method="POST">
								<div class="card">
									<div class="card-body">
										<div class="row">
											<div class="col-sm-7 col-auto">
												<h3 class="page-title" style="font-weight:800 ;">Customers Details</h3>
											</div>
										</div>
										<div class="row">
											<div class="col-md-12">
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputName3" style="font-weight: 800;"><i></i>Customer ID</label>
														<input type="text" class="form-control" name="cid" value="<?php echo $row["CustomerID"]; ?>" id="inputName3" placeholder="Name" required>
													</div>
													<div class="col-sm-6">
														<label for="inputName3" style="font-weight: 800;"><i></i>Customer Name</label>
														<input type="text" class="form-control" name="name" id="inputName3" value="<?php echo $row["CustomerName"]; ?>" placeholder="Name" required>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<div class="form-group">
															<label>Gender</label>
															<select name="gender" class="form-control">
																<option value="<?php echo $row["Gender"]; ?>"><?php echo $row["Gender"]; ?></option>
																<option value="" disabled>Select Gender</option>
																<option value="Male">Male</option>
																<option value="Female">Female</option>
																<option value="Others">Others</option>
															</select>
														</div>
													</div>
													<div class="col-sm-6">
														<label for="inputdob3" style="font-weight: 800;"><i></i>Date of Birth</label>
														<input type="date" class="form-control" name="dob" value="<?php echo $row["DateofBirth"]; ?>" id="inputdob3" placeholder="DOB" required>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputPhone3" style="font-weight: 800;">Phone</label>
														<input type="tel" class="form-control" id="inputPhone3" value="<?php echo $row["Phone"]; ?>" pattern="[0-9]{4}-[0-9]{7}" name="phone" placeholder="03xx-xxxxxxx" required>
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
														<label for="inputCnic3" style="font-weight: 800;">CNIC</label>
														<input type="cnic" class="form-control" id="inputcnic3" value="<?php echo $row["Cnic"]; ?>" pattern="[0-9]{5}-[0-9]{7}-[0-9]{1}" name="cnic" placeholder="CNIC: 3xxxx-xxxxxxx-x" required>
													</div>
													<div class="col-sm-6">
														<label for="inputAddress3" style="font-weight: 800;">Address</label>
														<input type="text" class="form-control" id="inputAddress3" value="<?php echo $row["Address"]; ?>" name="address" placeholder="Address" required>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputSpecialist3" style="font-weight: 800;">Specialist</label>
														<input type="text" class="form-control" id="inputSpecialist3" value="<?php echo $row["Speciallist"]; ?>" name="Specialist" placeholder="Specialist" required>
													</div>
													<div class="col-sm-6">
														<label for="inputRefferedby3" style="font-weight: 800;">Reffered by</label>
														<input type="text" class="form-control" id="inputRefferedby3" value="<?php echo $row["Referredby"]; ?>" name="Refferedby" placeholder="Reffered by" required>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputTag3" style="font-weight: 800;">Tag</label>
														<input type="text" class="form-control" id="inputTag3" value="<?php echo $row["Tag"]; ?>" name="Tag" placeholder="Tag" required>
													</div>
													<div class="col-sm-6">
														<label for="inputage3" style="font-weight: 800;">Age</label>
														<input type="text" class="form-control" id="inputage3" value="<?php echo $row["Age"]; ?>" name="age" placeholder="Age" required>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-12">
														<div class="upload-img">
															<div class="change-photo-btn">
																<span><i class="fe fe-upload"></i> Upload Photo</span>
																<input type="file" class="upload">
															</div>
															<small class="form-text text-muted">Allowed JPG, GIF or PNG. Max size of 2MB</small>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-sm-12 text-right mb-4">
										<div class="btn-group shadow-0" role="group">
											<input type="reset" class="btn btn-light" value="Cancel"></input>
											<input class="btn bg-primary" type="submit" style="color:#fff ;" value="Update" name="edit_customer"></input>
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
												<h3 class="page-title" style="font-weight:800 ;">Customers Details</h3>
											</div>
										</div>
										<div class="row">
											<div class="col-md-12">
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputName3" style="font-weight: 800;"><i></i>Customer ID</label>
														<input type="text" class="form-control" name="cid" id="inputName3" placeholder="CustomerID" disabled>
													</div>
													<div class="col-sm-6">
														<label for="inputName3" style="font-weight: 800;"><i></i>Customer Name</label>
														<input type="text" class="form-control" name="name" id="inputName3" placeholder="Name" required>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<div class="form-group">
															<label style="font-weight: 800;">Gender</label>
															<select name="gender" class="form-control select">
																<option value="Male">Male</option>
																<option value="Female">Female</option>
																<option value="Others">Others</option>
															</select>
														</div>
													</div>
													<div class="col-sm-6">
														<label for="inputdob3" style="font-weight: 800;"><i></i>Date of Birth</label>
														<input type="date" class="form-control" name="dob" id="inputdob3" placeholder="DOB" required>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputage3" style="font-weight: 800;">Age</label>
														<input type="text" class="form-control" id="inputage3" name="age" placeholder="Age" required>
													</div>
													<div class="col-sm-6">
														<label for="inputPhone3" style="font-weight: 800;">Contact Number</label>
														<input type="tel" class="form-control" id="inputPhone3" pattern="[0-9]{4}-[0-9]{7}" name="phone" placeholder="03xx-xxxxxxx" required>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<div>
															<label for="inputEmail3" style="font-weight: 800;">Email</label>
															<input type="email" class="form-control" id="inputEmail3" name="email" placeholder="Email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" required>
														</div>
													</div>
													<div class="col-sm-6">
														<label for="inputAddress3" style="font-weight: 800;">Address</label>
														<input type="text" class="form-control" id="inputAddress3" name="address" placeholder="Address" required>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputCnic3" style="font-weight: 800;">CNIC</label>
														<input type="cnic" class="form-control" id="inputcnic3" pattern="[0-9]{5}-[0-9]{7}-[0-9]{1}" name="cnic" placeholder="CNIC: 3xxxx-xxxxxxx-x" required>
													</div>
													<div class="col-sm-6">
														<label for="inputSpecialist3" style="font-weight: 800;">Specialist</label>
														<input type="text" class="form-control" id="inputSpecialist3" name="Specialist" placeholder="Specialist" required>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputRefferedby3" style="font-weight: 800;">Reffered by</label>
														<input type="text" class="form-control" id="inputRefferedby3" name="Refferedby" placeholder="Reffered by" required>
													</div>
													<div class="col-sm-6">
														<label for="inputTag3" style="font-weight: 800;">Tag</label>
														<input type="text" class="form-control" id="inputTag3" name="Tag" placeholder="Tag" required>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-12">
														<div class="upload-img">
															<div class="change-photo-btn">
																<span><i class="fe fe-upload"></i> Upload Photo</span>
																<input type="file" class="upload">
															</div>
															<small class="form-text text-muted">Allowed JPG, GIF or PNG. Max size of 2MB</small>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-sm-12 text-right mb-4">
										<div class="btn-group shadow-0" role="group">
											<input type="reset" class="btn btn-light" value="Cancel"></input>
											<input class="btn bg-primary" type="submit" style="color:#fff ;" name="add-customer" value="Save"></input>
										</div>
									</div>
								</div>
							</form>
						<?php } ?>
					</div>
				</div>
			</div>
		</div>
		<!-- /Page Wrapper -->

	</div>
	<!-- /Main Wrapper -->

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

<!-- Mirrored from dreamguys.co.in/demo/doccure/admin/appointment-list.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 30 Nov 2019 04:12:49 GMT -->

</html>