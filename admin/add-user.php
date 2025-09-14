<?php
include "action.php";
$obj->checkLoggedIn();
$showAlert = false;
$showError = false;
$emailError = "";
$checkemail = '';
if (isset($_GET["passwordNotMatch"])) {
	$showError = "Passwords do not match";
}
if (isset($_GET["userExits"])) {
	$showAlert = "User Already Exit With Same Email/Phone/Cnic";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
	<title>Reckon - User List Page</title>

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
	<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.2.1/jquery.min.js"></script> -->

	<!-- Select2 -->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css">

	<?php include "style.php"; ?>

</head>

<body>

	<!-- Main Wrapper -->
	<div class="main-wrapper">

		<!-- Sidebar -->
		<?php require 'assets/sidebar/sidebar.php'; ?>
		<!-- /Sidebar -->


		<!-- Page Wrapper -->
		<div class="page-wrapper">
			<div class="content container-fluid">


				<!--Header-->
				<?php include("upper-header.php"); ?>
				<!-- /Header -->

				<!-- Page Header -->
				<div class="row pt-4">
					<div class="col-sm-7 col-auto">
						<h3 class="page-title" style="font-weight:800 ;">Users</h3>
					</div>
				</div>

				<!-- Password Not Match Error -->
				<?php if ($showAlert) { ?>
					<div class="alert alert-danger alert-dismissible fade show" role="alert">
						<strong>Alert!</strong> <?php echo $showAlert; ?>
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


				<div class="row">
					<div class="col-md-12">
						<?php
						if (isset($_GET["update_user"])) {
							$id = $_GET["ID"];
							$where = array("ID" => $id);
							$row = $obj->select_record("add_user", $where);
							$user_id = array("user_id" => $id);
							$permissionData = $obj->select_record_where("roles_has_permission", $user_id);
							//echo $permissionData["permission_name"];
							$count = count($permissionData);
							$permissionName = [];
							$permissionDec1 = [];
						?>
							<form action="action.php" method="POST">
								<div class="card">
									<div class="card-body">
										<div class="row">
											<div class="col-sm-7 col-auto">
												<h3 class="page-title" style="font-weight:800 ;">Users Details</h3>
											</div>
										</div>
										<div class="row">
											<div class="col-md-12">
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputName3" style="font-weight: 800;"><i></i> Name</label>
														<input type="text" class="form-control" value="<?php echo $row["Name"]; ?>" name="name" id="inputName3" placeholder="Name" required>
													</div>
													<div class="col-sm-6">
														<label for="inputGender3" style="font-weight: 800;"><i></i>Gender</label>
														<select name="gender" class="js-example-basic-single form-control">
															<option value="<?php echo $row["Gender"]; ?>"><?php echo $row["Gender"]; ?></option>
															<option value="Male">Male</option>
															<option value="Female">Female</option>
															<option value="Other">Other</option>
														</select>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputPhone3" style="font-weight: 800;">Phone</label>
														<input type="text" class="txtnumber form-control" id="inputPhone3" value="<?php echo $row["Phone"]; ?>" maxlength="12" name="phone" placeholder="03xx-xxxxxxx" required>
													</div>
													<div class="col-sm-6">
														<label for="inputEmail3" style="font-weight: 800;">Email</label>
														<input type="email" class="form-control" id="inputEmail3" value="<?php echo $row["Email"]; ?>" name="email" placeholder="name@domain.com" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,3}$" required>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputCnic3" style="font-weight: 800;">CNIC#</label>
														<input type="text" class="cnic number form-control" id="inputcnic3" value="<?php echo $row["CNIC"]; ?>" maxlength="15" name="cnic" placeholder="3xxxx-xxxxxxx-x" required>
													</div>
													<div class="col-sm-6">
														<div>
															<label for="inputAddress3" style="font-weight: 800;">Address</label>
															<input type="text" class="form-control" id="inputAddress3" value="<?php echo $row["Address"]; ?>" name="address" placeholder="Address" required>
														</div>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputPassword3" style="font-weight: 800;">Password</label>
														<input type="password" class="form-control" value="<?php echo $row["Password"]; ?>" pattern="/^[a-zA-Z0-9!@#\$%\^\&*_=+-]{8,12}$/g" id="inputPassword3" name="password" placeholder="Password" required>
													</div>
													<div class="col-sm-6">
														<label for="inputConfirmPassword3" style="font-weight: 800;">Confirm Password</label>
														<input type="password" class="form-control" value="<?php echo $row["ConfirmPassword"]; ?>" pattern="/^[a-zA-Z0-9!@#\$%\^\&*_=+-]{8,12}$/g" id="inputConfirmPassword3" name="confirmpassword" placeholder="Confirm Password" required>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<div>
															<label for="inputid3" style="font-weight: 800;">ID</label>
															<input type="text" class="form-control" id="inpuidl3" value="<?php echo $row["ID"]; ?>" name="id" placeholder="UserID" required>
														</div>
													</div>
													<div class="col-sm-6">
														<div class="form-group">
															<label for="inputrole3" style="font-weight: 800;">Role</label>
															<select name="role" class="js-example-basic-single form-control ">
																<option value="<?php echo $row["Role"]; ?>"><?php echo $row["Role"]; ?></option>
																<?php if ($row["Role"] != 'Admin') { ?>
																	<option value="Admin">Admin</option>
																<?php }
																if ($row["Role"] != 'Specialist') { ?>
																	<option value="Specialist">Specialist</option>
																<?php }
																if ($row["Role"] != 'Accountant') { ?>
																	<option value="Accountant">Accountant</option>
																<?php }
																if ($row["Role"] != 'Receptionlist') { ?>
																	<option value="Receptionlist">Receptionlist</option>
																<?php } ?>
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
												<h3 class="page-title" style="font-weight:800 ;">Specialist Users</h3>
											</div>
										</div>
										<div class="row">
											<div class="col-sm-7">
												<div class="form-check form-check-inline">
													<input class="form-check-input" checked type="radio" name="specialuser" id="inlineRadio1" value="Tickets">
													<label class="form-check-label" for="inlineRadio1">Tickets</label>
												</div>
												<div class="form-check form-check-inline">
													<input class="form-check-input" type="radio" name="specialuser" id="inlineRadio2" value="Appointment">
													<label class="form-check-label" for="inlineRadio2">Appointment</label>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="card">
									<div class="card-body">
										<div class="row">
											<div class="col-sm-7 col-auto">
												<h3 class="page-title" style="font-weight:800 ;">Users Rights</h3>
											</div>
										</div>
										<div class="row">
											<table class="table table-boderless table-center mb-0 userRole" id="">
												<tr>
													<th>
														<h3 style="font-weight: 400; padding-left: 14px;"> 
															Specialist Permissions 
															<span>
																<button class="btn bg-primary" id="addUpdatedRows" style="color: #fff;" type="button"> <i class="fa fa-plus"></i> </button>
															</span>
														</h3>
													</th>
													<th class="text-center">
														<div>
															<ul style="display:inline-flex; list-style: none;">
																<li style="padding:0px 15px;">
																	<h3>Create</h3>
																</li>
																<li style="padding:0px 15px;">
																	<h3>Read</h3>
																</li>
																<li style="padding:0px 15px;">
																	<h3>Update</h3>
																</li>
																<li style="padding:0px 15px;">
																	<h3>Delete</h3>
																</li>
															</ul>
														</div>
													</th>
												</tr>
												<?php
												$rowcount = 0;
												for ($i = 0; $i < $count; $i++) {
													$permissionName = (($permissionData[$i]));
													for ($j = 0; $j < $count; $j++) {
														if ($j == $i) {
															$permissionDec1 = (array($permissionData[$j]));
															foreach ($permissionDec1 as $value) {
																$rowcount++;
																//echo $value["permission_name"];
																//echo $value["permission_desc"];

												?>
																<tr id="delete_<?php echo $rowcount ?>" style="box-shadow: 5px 5px 5px lightsteelblue;">
																	<td style="display: none;"><input type="hidden"  class="form-control itemRowPermission_<?php echo $rowcount ?>" name="permissionNo[<?php echo $rowcount ?>]" value="<?php echo $rowcount ?>" ; id="productCode_<?php echo $rowcount ?>" autocomplete="off"></td>
																	<td style="display:flex;">
																		<span><button class="btn bg-danger" id="removeUpdatedRows" style="color: #fff; height:35px;" type="button"> <i class="fa fa-minus"></i> </button></span>
																		<select name="userPermission[<?php echo $rowcount ?>]" id="userPermission_<?php echo $rowcount ?>" class="js-example-basic-single form-control">
																			<option value="<?php echo $value["permission_name"]; ?>"><?php echo $value["permission_name"]; ?></option>
																		</select>
																	</td>
																	<td class="text-center">
																		<ul style="display:inline-flex; list-style: none;">
																			<li style="padding:0px 44px 0px 45px;">
																				<input type="checkbox" name="crud[<?php echo $rowcount ?>]" id="create_<?php echo $rowcount ?>" value="Create" <?php if ($value["permission_desc"] == 'Create') echo "checked='checked'"; ?>>
																			</li>
																			<li style="padding:0px 44px 0px 45px;">
																				<input type="checkbox" name="crud[<?php echo $rowcount ?>]" id="read_<?php echo $rowcount ?>" value="Read" <?php if ($value["permission_desc"] == 'Read') echo "checked='checked'"; ?>>
																			</li>
																			<li style="padding:0px 44px 0px 45px;">
																				<input type="checkbox" name="crud[<?php echo $rowcount ?>]" id="update_<?php echo $rowcount ?>" value="Update" <?php if ($value["permission_desc"] == 'Update') echo "checked='checked'"; ?>>
																			</li>
																			<li style="padding:0px 44px 0px 45px;">
																				<input type="checkbox" name="crud[<?php echo $rowcount ?>]" id="delete_<?php echo $rowcount ?>" value="Delete" <?php if ($value["permission_desc"] == 'Delete') echo "checked='checked'"; ?>>
																			</li>
																		</ul>
																	</td>
																</tr>
												<?php
																//}
															}
														}
													}
												} ?>
											</table>
										</div>
									</div>
								</div>
								<div class="card">
									<div class="card-body">
										<div class="row">
											<div class="col-sm-7 col-auto">
												<h3 class="page-title" style="font-weight:800 ;">Users Rights</h3>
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
										<div class="btn-group shadow-0" role="group">
											<input type="reset" class="btn btn-light" value="Cancel"></input>
											<button class="btn bg-primary btn-block btn-lg login-btn" style="color: #fff;" type="submit" name="edit"> Update </button>
										</div>
									</div>
								</div>

							</form>
						<?php
						} elseif (isset($_GET["change_role"])) {
							$id = $_GET["ID"];
							//$bId = $_POST["converBusniessId"];
							$where = array("ID" => $id);
							$row = $obj->select_record("add_user", $where);
						?>
							<form action="action.php" method="POST">
								<div class="card">
									<div class="card-body">
										<div class="row">
											<div class="col-sm-7 col-auto">
												<h3 class="page-title" style="font-weight:800 ;">Admin Users Details</h3>
											</div>
										</div>
										<div class="row">
											<div class="col-md-12">
												<div class="row pt-4">
													<div class="col-sm-6">
														<input type="hidden" value="<?php echo $bId; ?>">
														<label for="inputName3" style="font-weight: 800;"><i></i> Name</label>
														<input type="text" class="form-control" value="<?php echo $row["Name"]; ?>" name="name" id="inputName3" placeholder="Name" required disabled>
													</div>
													<div class="col-sm-6">
														<label for="inputGender3" style="font-weight: 800;"><i></i>Gender</label>
														<input type="text" class="form-control" value="<?php echo $row["Gender"]; ?>" name="gender" id="inputGender3" placeholder="Gender" required disabled>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputPhone3" style="font-weight: 800;">Phone</label>
														<input type="text" class="txtnumber form-control" id="inputPhone3" value="<?php echo $row["Phone"]; ?>" maxlength="12" name="phone" placeholder="03xx-xxxxxxx" required disabled>
													</div>
													<div class="col-sm-6">
														<label for="inputAddress3" style="font-weight: 800;">Address</label>
														<input type="text" class="form-control" id="inputAddress3" value="<?php echo $row["Address"]; ?>" name="address" placeholder="Address" required disabled>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputCnic3" style="font-weight: 800;">CNIC</label>
														<input type="text" class="cnicnumber form-control" id="inputcnic3" value="<?php echo $row["CNIC"]; ?>" maxlength="15" name="cnic" placeholder="3xxxx-xxxxxxx-x" required disabled>
													</div>
													<div class="col-sm-6">
														<div>
															<label for="inputEmail3" style="font-weight: 800;">Email</label>
															<input type="email" class="form-control" id="inputEmail3" value="<?php echo $row["Email"]; ?>" name="email" placeholder="name@domain.com" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" required disabled>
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
												<h3 class="page-title" style="font-weight:800 ;">Users Rights</h3>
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
										<div class="btn-group shadow-0" role="group">
											<input type="reset" class="btn btn-light" value="Cancel"></input>
											<button class="btn bg-primary btn-block btn-lg login-btn"><a href="action.php?edit_admin=1&ID=<?php echo $row["ID"]; ?>">Update</a></button>
										</div>
									</div>
								</div>

							</form>
						<?php
						} elseif (isset($_GET["change_role_admin"])) {
							$id = $_GET["ID"];
							$where = array("ID" => $id);
							$row = $obj->select_record("add_user", $where);
						?>
							<form action="action.php" method="POST">
								<div class="card">
									<div class="card-body">
										<div class="row">
											<div class="col-sm-7 col-auto">
												<h3 class="page-title" style="font-weight:800 ;">Admin Users Details</h3>
											</div>
										</div>
										<div class="row">
											<div class="col-md-12">
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputName3" style="font-weight: 800;"><i></i> Name</label>
														<input type="text" class="form-control" value="<?php echo $row["Name"]; ?>" name="name" id="inputName3" placeholder="Name" required disabled>
													</div>
													<div class="col-sm-6">
														<label for="inputGender3" style="font-weight: 800;"><i></i>Gender</label>
														<input type="text" class="form-control" value="<?php echo $row["Gender"]; ?>" name="gender" id="inputGender3" placeholder="Gender" required disabled>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputPhone3" style="font-weight: 800;">Phone</label>
														<input type="text" class="txtnumber form-control" id="inputPhone3" value="<?php echo $row["Phone"]; ?>" maxlength="12" name="phone" placeholder="03xx-xxxxxxx" required disabled>
													</div>
													<div class="col-sm-6">
														<label for="inputAddress3" style="font-weight: 800;">Address</label>
														<input type="text" class="form-control" id="inputAddress3" value="<?php echo $row["Address"]; ?>" name="address" placeholder="Address" required disabled>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputCnic3" style="font-weight: 800;">CNIC</label>
														<input type="text" class="cnicnumber form-control" id="inputcnic3" value="<?php echo $row["CNIC"]; ?>" maxlength="15" name="cnic" placeholder="3xxxx-xxxxxxx-x" required disabled>
													</div>
													<div class="col-sm-6">
														<div>
															<label for="inputEmail3" style="font-weight: 800;">Email</label>
															<input type="email" class="form-control" id="inputEmail3" value="<?php echo $row["Email"]; ?>" name="email" placeholder="name@domain.com" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" required disabled>
														</div>
													</div>
												</div>
												<!-- <div class="row pt-4">
														<div class="col-sm-6">
															<div>
																<label for="inputid3" style="font-weight: 800;">ID</label>
																<input type="text" class="form-control" id="inpuidl3" value="<?php echo $row["ID"]; ?>" name="id" placeholder="UserID" required>
															</div>
														</div>
														<div class="col-sm-6">
															<div class="form-group">
																<label for="inputrole3" style="font-weight: 800;">Role</label>
																<select  name="role" class="form-control select">
																	<option value="<?php echo $row["Role"]; ?>"><?php echo $row["Role"]; ?></option>
																	<option value="" disabled>Change Role</option>
																	<option value="Super Admin">Super Admin</option>
                                                            	</select>
															</div>
														</div>
													</div> -->
											</div>
										</div>
									</div>
								</div>
								<div class="card">
									<div class="card-body">
										<div class="row">
											<div class="col-sm-7 col-auto">
												<h3 class="page-title" style="font-weight:800 ;">Users Rights</h3>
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
										<div class="btn-group shadow-0" role="group">
											<input type="reset" class="btn btn-light" value="Cancel"></input>
											<button class="btn bg-primary btn-block btn-lg login-btn" style="color: #fff;"><a href="action.php?edit_admin_role=1&ID=<?php echo $row["ID"]; ?>">Update</a></button>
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
												<h3 class="page-title" style="font-weight:800 ;">Users Details</h3>
												<?php
												$vlaue = "";
												if (isset($_POST["userTab"])) {
													$vlaue = $_POST["userTab"];
													$_SESSION['userRoleValue'] = $vlaue;
												}
												?>
												<input type="hidden" name="role" id="role" onchange="saveValue(this);" value="<?php echo $_SESSION['userRoleValue']; ?>">
											</div>
										</div>
										<div class="row">
											<div class="col-md-12">
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputName3" style="font-weight: 800;"><i></i> Name</label>
														<input type="text" class="form-control" name="name" id="inputName" placeholder="Name" required>
													</div>
													<div class="col-sm-6">
														<label for="inputGender" style="font-weight: 800;"><i></i>Gender</label>
														<select name="gender" class="js-example-basic-single form-control">
															<option value="" placeholder="Select Gender" disabled selected>Select Gender</option>
															<option value="Male">Male</option>
															<option value="Female">Female</option>
															<option value="Other">Other</option>
														</select>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputPhone3" style="font-weight: 800;">Phone</label>
														<input type="text" class="txtnumber form-control" id="inputPhone" maxlength="12" name="phone" placeholder="03xx-xxxxxxx" required>
													</div>
													<div class="col-sm-6">
														<label for="inputEmail3" style="font-weight: 800;">Email</label>
														<input type="email" class="form-control" id="inputEmail" name="email" placeholder="name@domain.com" placeholder="Email" pattern="[A-Z0-9a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" required>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputCnic3" style="font-weight: 800;">CNIC#</label>
														<input type="text" class="cnicnumber form-control" id="inputcnic" maxlength="15" name="cnic" placeholder="3xxxx-xxxxxxx-x" required>
													</div>
													<div class="col-sm-6">
														<div>
															<label for="inputAddress3" style="font-weight: 800;">Address</label>
															<input type="text" class="form-control" id="inputAddress" name="address" placeholder="Address" required>
														</div>
													</div>
												</div>
												<div class="row pt-4">
													<div class="col-sm-6">
														<label for="inputPassword3" style="font-weight: 800;">Password</label>
														<input type="password" class="form-control" pattern="/^[a-zA-Z0-9!@#\$%\^\&*_=+-]{8,12}$/g" id="inputPassword" name="password" placeholder="Password" required>
													</div>
													<div class="col-sm-6">
														<label for="inputConfirmPassword3" style="font-weight: 800;">Confirm Password</label>
														<input type="password" class="form-control" pattern="/^[a-zA-Z0-9!@#\$%\^\&*_=+-]{8,12}$/g" id="inputConfirmPassword" name="confirmpassword" placeholder="Confirm Password" required>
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
												<h3 class="page-title" style="font-weight:800 ;">Users Rights</h3>
											</div>
										</div>
										<div class="row">
											<table class="table table-boderless table-center mb-0 userRole" id="">
												<tr>
													<th>
														<h3 style="font-weight: 400; padding-left: 14px;"> Specialist Permissions <span>
																<button class="btn bg-primary" id="addRows" style="color: #fff;" type="button"> <i class="fa fa-plus"></i> </button>
															</span></h3>
													</th>
													<th class="text-center">
														<div>
															<ul style="display:inline-flex; list-style: none;">
																<li style="padding:0px 15px;">
																	<h3>Create</h3>
																</li>
																<li style="padding:0px 15px;">
																	<h3>Read</h3>
																</li>
																<li style="padding:0px 15px;">
																	<h3>Update</h3>
																</li>
																<li style="padding:0px 15px;">
																	<h3>Delete</h3>
																</li>
															</ul>
														</div>
													</th>
												</tr>
												<!-- <tr id="delete_1" style="box-shadow: 5px 5px 5px lightsteelblue;">
													<td style="display: none;"><input type="hidden" name="permissionNo[]" value="1"; id="productCode_1" class="form-control" autocomplete="off"></td>
													<td style="display:flex;">
														<span><button class="btn bg-danger" id="removeRows_1" style="color: #fff; height:35px;" type="button"> <i class="fa fa-minus"></i> </button></span>
														<select name="userPermission[]" id="userPermission_1" class="js-example-basic-single form-control">
															<option value="" placeholder="Allow Permissions" readonly selected>Allow Permissions</option>
															<option value="Dashboard">Dashboard</option>
															<option value="Users">Users</option>
															<option value="Scheduling">Scheduling</option>
															<option value="Customers">Customers</option>
															<option value="Account-Expenses">Account-Expenses</option>
															<option value="Expenses">Expenses</option>
															<option value="Reports-Financial">Reports-Financial</option>
															<option value="Invoice">Invoice</option>
															<option value="Invoice-Payments">Invoice-Payments</option>
															<option value="Invoice-Payment Date">Invoice-Payment Date</option>
															<option value="Invoice-Refund">Invoice-Refund</option>
															<option value="Settings">Settings</option>
															<option value="Expense Category">Expense Category</option>
															<option value="Admin - Busniess Account">Admin - Busniess Account</option>
															<option value="Admin - Trial Request">Admin - Trial Request</option>
															<option value="Admin - Unlock User">Admin - Unlock User</option>
															<option value="Admin - General Settings">Admin - General Settings</option>
															<option value="Admin - Super Admin">Admin - Super Admin</option>
														</select>
													</td>
													<td class="text-center">
														<ul style="display:inline-flex; list-style: none;">
															<li style="padding-left:20px; padding-right:90px;">
																<input type="checkbox" name="crud[]" id="create_1" value="create">
															</li>
															<li style="padding-right:75px;">
																<input type="checkbox" name="crud[]" id="read_1" value="read">
															</li>
															<li style="padding-right: 65px;">
																<input type="checkbox" name="crud[]" id="update_1" value="update">
															</li>
															<li style="padding:0px 35px;">
																<input type="checkbox" name="crud[]" id="delete_1" value="delete">
															</li>
														</ul>
													</td>
												</tr> -->
											</table>
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-sm-12 text-right mb-4">
										<div class="btn-group shadow-0" role="group">
											<input type="reset" class="btn btn-light" value="Cancel"></input>
											<button class="btn bg-primary btn-block btn-lg login-btn" style="color: #fff;" type="submit" name="add_user"> Save </button>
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

		<!-- Add Customer Modal -->
		<?php require 'assets/modal/customer-modal.php'; ?>
		<!-- Add Customer Modal-->

	</div>
	<!-- /Main Wrapper -->


	<!-- Appened Roles and Permission -->
	<script>
		$(document).ready(function() {
			var count = 0;
			$(document).on('click', '#addRows', function() {
				console.log('be' + count);
				count++;
				// Add Permission In Option Dynamically 
				let formList = [
					'Empty',
					'Dashboard',
					'Scheduling',
					'Customers',
					'Account-Expenses',
					'Expenses',
					'Financial-Reports',
					'Invoice',
					'Invoice-Payments',
					'Invoice-Payment Date',
					'Settings',
					'Setting - Pricing List',
					'Setting - Busniess Settings',
					'Setting - Expenses Category',
					'Invoice-Refund',
					'Expense Category',
					'Accounts',
					'Reports',
					'User',
					'Admin',
					'Admin - Busniess Account',
					'Admin - Trial Request',
					'Admin - Unlock User',
					'Admin - General Settings',
					'Admin - Super Admin'
				];
				let eachTd = "";
				let crudOptionCheckbox = ['Create', 'Read', 'Update', 'Delete'];
				let eachCrudCheckbox = "";

				$.each(formList, function(key, value) {
					if (key == 0) {
						eachTd = '<option value="" placeholder="Select Permission" data-form-name="" readonly selected>Select Permission</option>';
					} else {
						eachTd += '<option value="' + value + '" placeholder="' + value + '" data-form-name="" >' + value + '</option>';
					}
				});

				$.each(crudOptionCheckbox, function(key, value) {
					eachCrudCheckbox += '<li style="padding:0px 44px 0px 45px;"><input type="checkbox" name="crud_' + count + '[]" id="crud_' + value + '_' + count + '" value="' + value + '"></li>';
				});

				// End of Add Permission In Option Dynamically 
				let htmlRows = '<tr id="delete_' + count + '" style="box-shadow: 5px 5px 5px lightsteelblue;" data-crud-id="' + count + '">';
				htmlRows += '<td style="display:none;"><input type="hidden" name="permissionNo[' + count + ']"  value="' + count + '"; id="permissionNo_' + count + '" class="form-control" autocomplete="off" data-permission-no="' + count + '"></td>';
				htmlRows += '<td style="display:flex;"><span><button class="btn bg-danger" id="removeRows_' + count + '" style="color: #fff; height:35px;" type="button"> <i class="fa fa-minus"></i> </button></span><select name="userPermission[' + count + ']" data-permission-id="' + count + '" id="userPermission_' + count + '" class="has-select-options js-example-basic-single_' + count + ' form-control">' + eachTd + '</select></td>';
				//htmlRows += '<td style="display:flex;"><span><button class="btn bg-danger" id="removeRows_' + count + '" style="color: #fff; height:35px;" type="button"> <i class="fa fa-minus"></i> </button></span><select name="userPermission[' + count + ']" data-permission-id="' + count + '" id="userPermission_' + count + '" class="js-example-basic-single_' + count + ' form-control"><option value="" placeholder="Allow Permissions" readonly selected>Allow Permissions</option><option value="Dashboard">Dashboard</option><option value="Scheduling">Scheduling</option><option value="Customers">Customers</option><option value="Account-Expenses">Account-Expenses</option><option value="Expenses">Expenses</option><option value="Reports-Financial">Reports-Financial</option><option value="Invoice">Invoice</option><option value="Invoice-Payments">Invoice-Payments</option><option value="Invoice-Payment Date">Invoice-Payment Date</option><option value="Invoice-Refund">Invoice-Refund</option><option value="Settings">Settings</option><option value="Expense Category">Expense Category</option><option value="Admin - Busniess Account">Admin - Busniess Account</option><option value="Admin - Trial Request">Admin - Trial Request</option><option value="Admin - Unlock User">Admin - Unlock User</option><option value="Admin - General Settings">Admin - General Settings</option><option value="Admin - Super Admin">Admin - Super Admin</option></select></td>';
				htmlRows += '<td class="text-center"><ul style="display:inline-flex; list-style: none;">' + eachCrudCheckbox + '</ul></td>';
				htmlRows += '</tr>';

				$('.userRole').append(htmlRows);
				$('.js-example-basic-single_' + count + '').selectize({
					sortField: 'text'
				});
			});


			$(document).on('click', '#removeRows', function() {
				$(this).closest('tr', '#delete_' + count + '').remove();
				count = count - 1;
			});
		});
	</script>
	<!-- Appened Roles and Permission End-->


	<!-- Updated Appended Permission -->
	<script>
		$(document).ready(function() {
			var count = $(".itemRowPermission").length;
			$(document).on('click', '#addUpdatedRows', function() {
				count++;
				// Add Permission In Option Dynamically 
				let formList = [
					'Empty',
					'Dashboard',
					'Scheduling',
					'Customers',
					'Account-Expenses',
					'Expenses',
					'Financial-Reports',
					'Invoice',
					'Invoice-Payments',
					'Invoice-Payment Date',
					'Settings',
					'Setting - Pricing List',
					'Setting - Busniess Settings',
					'Setting - Expenses Category',
					'Invoice-Refund',
					'Expense Category',
					'Accounts',
					'Reports',
					'User',
					'Admin',
					'Admin - Busniess Account',
					'Admin - Trial Request',
					'Admin - Unlock User',
					'Admin - General Settings',
					'Admin - Super Admin'
				];
				let eachTd = "";
				let crudOptionCheckbox = ['Create', 'Read', 'Update', 'Delete'];
				let eachCrudCheckbox = "";

				$.each(formList, function(key, value) {
					if (key == 0) {
						eachTd = '<option value="" placeholder="Select Permission" data-form-name="" readonly selected>Select Permission</option>';
					} else {
						eachTd += '<option value="' + value + '" placeholder="' + value + '" data-form-name="" >' + value + '</option>';
					}
				});

				$.each(crudOptionCheckbox, function(key, value) {
					eachCrudCheckbox += '<li style="padding:0px 44px 0px 45px;"><input type="checkbox" name="crud_' + count + '[]" id="crud_' + value + '_' + count + '" value="' + value + '"></li>';
				});

				// End of Add Permission In Option Dynamically 
				let htmlRows = '<tr id="deleteUpdated_' + count + '" style="box-shadow: 5px 5px 5px lightsteelblue;" data-crud-id="' + count + '">';
				htmlRows += '<td style="display:none;"><input type="hidden" name="permissionNo[' + count + ']"  value="' + count + '"; id="permissionNo_' + count + '" class="form-control itemRowPermission_' + count + '" autocomplete="off" data-permission-no="' + count + '"></td>';
				htmlRows += '<td style="display:flex;"><span><button class="btn bg-danger" id="removeUpdatedRows" style="color: #fff; height:35px;" type="button"> <i class="fa fa-minus"></i> </button></span><select name="userPermission[' + count + ']" data-permission-id="' + count + '" id="userPermission_' + count + '" class="has-select-options js-example-basic-single_' + count + ' form-control">' + eachTd + '</select></td>';
				//htmlRows += '<td style="display:flex;"><span><button class="btn bg-danger" id="removeRows_' + count + '" style="color: #fff; height:35px;" type="button"> <i class="fa fa-minus"></i> </button></span><select name="userPermission[' + count + ']" data-permission-id="' + count + '" id="userPermission_' + count + '" class="js-example-basic-single_' + count + ' form-control"><option value="" placeholder="Allow Permissions" readonly selected>Allow Permissions</option><option value="Dashboard">Dashboard</option><option value="Scheduling">Scheduling</option><option value="Customers">Customers</option><option value="Account-Expenses">Account-Expenses</option><option value="Expenses">Expenses</option><option value="Reports-Financial">Reports-Financial</option><option value="Invoice">Invoice</option><option value="Invoice-Payments">Invoice-Payments</option><option value="Invoice-Payment Date">Invoice-Payment Date</option><option value="Invoice-Refund">Invoice-Refund</option><option value="Settings">Settings</option><option value="Expense Category">Expense Category</option><option value="Admin - Busniess Account">Admin - Busniess Account</option><option value="Admin - Trial Request">Admin - Trial Request</option><option value="Admin - Unlock User">Admin - Unlock User</option><option value="Admin - General Settings">Admin - General Settings</option><option value="Admin - Super Admin">Admin - Super Admin</option></select></td>';
				htmlRows += '<td class="text-center"><ul style="display:inline-flex; list-style: none;">' + eachCrudCheckbox + '</ul></td>';
				htmlRows += '</tr>';

				$('.userRole').append(htmlRows);
				$('.js-example-basic-single_' + count + '').selectize({
					sortField: 'text'
				});
			});

			$(document).on('click', ' #removeUpdatedRows', function() {
					$('.itemRowPermission_'+ count + '').each(function() {
						$(this).closest('tr').remove();
						count = count - 1;
					});
			});

			// $(document).on('click', '#removeUpdatedRows_' + count + '', function() {
			// 	$(this).closest('tr', '#deleteUpdated_' + count + '').remove();
			// 	count = count - 1;
			// });
		});
	</script>
	<!-- Updated Appended Permission End-->

	<!-- Appened Permission DropDown -->
	<script>
		function showDiv() {
			document.getElementById('showDropDown').style.display = "block";
		}
	</script>


	<!-- Dropdown Selection -->
	<script>
		$(document).ready(function() {
			$('.js-example-basic-single').selectize({
				sortField: 'text'
			});
		});
	</script>


	<!-- Phone and Cnic Validation -->
	<script>
		$(function() {

			$('.txtnumber').keydown(function(e) {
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

			$('.cnicnumber').keydown(function(e) {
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