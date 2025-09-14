<?php
include "action.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
	<title>Reckon - Invoice List Page</title>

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

	<!-- Include Style -->
	<?php include "style.php"; ?>

</head>

<body>

	<!-- Main Wrapper -->
	<div class="main-wrapper">


		<?php if ($_SESSION['UserRole'] == 'Super Admin') { ?>
			<!-- Sidebar -->
			<div class="sidebar" id="sidebar">
				<div class="side-left">
					<a href="index.html" class="logo">
						<img class="img-fluid" src="./image/<?php echo $gereralsettingdata['ReckonLogo']; ?>" alt="Logo">
					</a>

					<!--<i class='bx bx-menu' id="btn" ></i>-->

					<!-- Mobile Menu Toggle -->
					<a class="mobile_btn" id="toggle_btn">
						<i class="fa fa-align-right"></i>
					</a>
					<!-- /Mobile Menu Toggle -->

					<!-- <a href="index.html" class="logo logo-small">
						<img src="assets/img/r.png" alt="Logo" width="30" height="30">
					</a> -->
				</div>
				<div class="sidebar-inner slimscroll">
					<div id="sidebar-menu" class="sidebar-menu">
						<ul>
							<li>
								<a href="index.php"><i class="fe fe-home"></i> <span>Dashboard</span></a>
							</li>
							<li>
								<a href="user.php"><i class="fe fe-user"></i> <span>User</span></a>
							</li>
							<li>
								<a href="scheduling.php"><i class="fe fe-calendar"></i> <span>Scheduling</span></a>
							</li>
							<li>
								<a href="customers.php"><i class="fe fe-user-plus"></i> <span>Customers</span></a>
							</li>
							<li class="submenu">
                                <a href="#"><i class="fe fe-money"></i> <span> Accounts </span> <span class="menu-arrow"></span></a>
                                <ul style="display: none;">
                                    <li><a href="expenses.php"> Expenses </a></li>
                                </ul>
                            </li>
                            <li class="submenu">
                                <a href="#"><i class="fe fe-file"></i> <span> Reports </span> <span class="menu-arrow"></span></a>
                                <ul style="display: none;">
                                    <li><a href="financial-reports.php"> Financial </a></li>
                                </ul>
                            </li>
							<li class="submenu">
								<a href="#"><i class="fe fe-user"></i> <span> Admin </span> <span class="menu-arrow"></span></a>
								<ul style="display: none;">
									<li><a href="busniess-account.php"> Busniess Account </a></li>
									<li><a href="trail-request.php"> Trail Request </a></li>
									<li><a href="unlock-user.php"> Unlock User </a></li>
									<li><a href="general-setting.php"> General Settings </a></li>
									<li><a href="super-admin.php"> Super Admin </a></li>
								</ul>
							</li>
							<hr>
                            <li class="submenu">
                                <a href="#"><i class="fe fe-unlock"></i> <span> Setting </span> <span class="menu-arrow"></span></a>
                                <ul style="display: none;">
                                    <li><a href="busniess-setting.php"> Busniess Setting </a></li>
									<li><a href="pricing-list.php">Pricing List</a></li>
                                    <li><a href="expenses-category.php"> Expenses Category </a></li>
                                </ul>
                            </li>
						</ul>
					</div>
				</div>
			</div>
		<?php
		} else {
		?>
			<!-- Sidebar -->
			<div class="sidebar" id="sidebar">
				<div class="side-left">
					<a href="index.html" class="logo">
						<img class="img-fluid" src="./image/<?php echo $gereralsettingdata['ReckonLogo']; ?>" alt="Logo">
					</a>

					<!--<i class='bx bx-menu' id="btn" ></i>-->

					<!-- Mobile Menu Toggle -->
					<a class="mobile_btn" id="toggle_btn">
						<i class="fa fa-aligh-right"></i>
					</a>
					<!-- /Mobile Menu Toggle -->

					<!-- <a href="index.html" class="logo logo-small">
							<img src="assets/img/r.png" alt="Logo" width="30" height="30">
						</a> -->
				</div>
				<div class="sidebar-inner slimscroll">
					<div id="sidebar-menu" class="sidebar-menu">
						<ul>
							<li>
								<a href="index.php"><i class="fe fe-home"></i> <span>Dashboard</span></a>
							</li>
							<li>
								<a href="user.php"><i class="fe fe-user"></i> <span>User</span></a>
							</li>
							<?php if ($_SESSION['UserRole'] == 'Admin') { ?>
								<li>
									<a href="pricing-list.php"><i class="fe fe-credit-card"></i> <span>Pricing List</span></a>
								</li>
								<li>
									<a href="scheduling.php"><i class="fe fe-calendar"></i> <span>Scheduling</span></a>
								</li>
							<?php } ?>
							<li>
								<a href="customers.php"><i class="fe fe-user-plus"></i> <span>Customers</span></a>
							</li>
							<hr>
							<li>
								<a href="blank-page.html"><i class="fe fe-logout"></i> <span>Setting</span></a>
							</li>
						</ul>
					</div>
				</div>
			</div>
			<!-- /Sidebar -->
		<?php } ?>
		<!-- /Sidebar -->
		<!-- Page Wrapper -->
		<div class="page-wrapper">
			<div class="content container-fluid">

				<!--Header-->
				<?php include("upper-header.php"); ?>
				<!-- /Header -->
				<div>
					<!-- Page Header -->
					<div class="page-header">
						<div class="row">
							<div class="col-sm-7 col-auto">
								<h3 class="page-title" style="font-weight:800 ;">Users Invoice list </h3>
							</div>
						</div>
					</div>
					<!-- /Page Header -->


					<!--Main Tab-->
					<div class="row">
						<div class="col-sm-12">
							<div class="card">
								<div class="card-body">
									<div class="table-responsive">
										<table id="example" class="datatable table table-hover table-center mb-0">
											<thead>
												<tr>
													<th>Invoice No.</th>
													<th>Create Date</th>
													<th>Customer Name</th>
													<th>Invoice Total</th>
													<th>Action</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$myrow = $obj->fetch_record_c("service_order");
												foreach ($myrow as $row) {
													$invoiceDate = date("d/M/Y, H:i:s", strtotime($row["service_date"]));
												?>
													<tr>
														<td><?php echo $row["invoice_id"]; ?></td>
														<td><?php echo $invoiceDate; ?></td>
														<td><?php echo $row["service_receiver_name"]; ?></td>
														<td><?php echo $row["service_total_after_tax"]; ?></td>
														<td>
															<div class="dropdown dropdown-action">
																<a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
																<div class="dropdown-menu dropdown-menu-right">
																	<a class="dropdown-item" href="invoice.php?update_invoice_list=1&ID=<?php echo $row["invoice_id"]; ?>"><i class="fa fa-pencil m-r-5"></i> Edit</a>
																	<a class="dropdown-item" href="print-invoice.php?invoice_id=<?php echo $row["invoice_id"]; ?>" target="_blank"><i class="fa fa-print m-r-5"></i>Print</a>
																	<a class="dropdown-item" data-toggle="modal" href="#delete_modal"><i class="fa fa-trash-o m-r-5"></i>Delete</a>
																</div>
															</div>
														</td>
													</tr>
												<?php } ?>
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>
					<!--Main Tab-->


					<!-- Delete Modal -->
					<div class="modal fade" id="delete_modal" aria-hidden="true" role="dialog">
						<div class="modal-dialog modal-dialog-centered" role="document">
							<div class="modal-content">
								<div class="modal-header">
									<h5 class="modal-title">Delete Invoice</h5>
									<button type="button" class="close" data-dismiss="modal" aria-label="Close">
										<span aria-hidden="true">&times;</span>
									</button>
								</div>
								<div class="modal-body">
									<div class="form-content p-2">
										<h4 class="modal-title">Delete</h4>
										<p class="mb-4">Are you sure want to delete?</p>
										<button class="btn btn-primary"><a href="action.php?delete_user_invoice=1&ID=<?php echo $row["invoice_id"]; ?>" style="color: #fff;"><i class="fa fa-trash-o m-r-5" style="color: #fff;"></i>Delete</a></button>
										<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
									</div>
								</div>
							</div>
						</div>
					</div>
					<!-- /Delete Modal-->

					<!-- Add Customer Modal -->
					<div class="modal fade" id="add_customer_modal" aria-hidden="true" role="dialog">
						<div class="modal-dialog modal-dialog-centered" role="document">
							<div class="modal-content">
								<div class="modal-header">
									<button type="button" class="close" data-dismiss="modal" aria-label="Close">
										<span aria-hidden="true">&times;</span>
									</button>
								</div>
								<div class="modal-body">
									<div class="form-content p-2">
										<h4 class="modal-title">Add Customer</h4>
										<form action="action.php" method="POST">
											<div class="">
												<div class="">
													<div class="row">
														<div class="col-md-12">
															<div class="row pt-4">
																<div class="col-sm-6">
																	<label for="inputName3" style="font-weight: 600;"><i></i>Customer ID</label>
																	<input type="text" class="form-control" name="cid" id="inputName3" placeholder="CustomerID" disabled>
																</div>
																<div class="col-sm-6">
																	<label for="inputName3" style="font-weight: 600;"><i></i>Customer Name</label>
																	<input type="text" class="form-control" name="name" id="inputName3" placeholder="Name" required>
																</div>
															</div>
															<div class="row pt-4">
																<div class="col-sm-6">
																	<div class="form-group">
																		<label style="font-weight: 600;">Gender</label>
																		<select name="gender" class="form-control">
																			<option value="Male">Male</option>
																			<option value="Female">Female</option>
																			<option value="Others">Others</option>
																		</select>
																	</div>
																</div>
																<div class="col-sm-6">
																	<label for="inputdob3" style="font-weight: 600;">Date of Birth</label>
																	<input type="date" class="form-control " name="dob" id="inputdob3" placeholder="DOB" required>
																</div>
															</div>
															<div class="row pt-4">
																<div class="col-sm-6">
																	<label for="inputage3" style="font-weight: 600;">Age</label>
																	<input type="text" class="form-control" id="inputage3" name="age" placeholder="Age" required>
																</div>
																<div class="col-sm-6">
																	<label for="inputPhone3" style="font-weight: 600;">Contact Number</label>
																	<input type="tel" class="form-control" id="inputPhone3" pattern="[0-9]{4}-[0-9]{7}" name="phone" placeholder="03xx-xxxxxxx" required>
																</div>
															</div>
															<div class="row pt-4">
																<div class="col-sm-6">
																	<div>
																		<label for="inputEmail3" style="font-weight: 600;">Email</label>
																		<input type="email" class="form-control" id="inputEmail3" name="email" placeholder="Email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" required>
																	</div>
																</div>
																<div class="col-sm-6">
																	<label for="inputAddress3" style="font-weight: 600;">Address</label>
																	<input type="text" class="form-control" id="inputAddress3" name="address" placeholder="Address" required>
																</div>
															</div>
															<div class="row pt-4">
																<div class="col-sm-6">
																	<label for="inputCnic3" style="font-weight: 600;">CNIC</label>
																	<input type="cnic" class="form-control" id="inputcnic3" pattern="[0-9]{5}-[0-9]{7}-[0-9]{1}" name="cnic" placeholder="CNIC: 3xxxx-xxxxxxx-x" required>
																</div>
																<div class="col-sm-6">
																	<label for="inputSpecialist3" style="font-weight: 600;">Specialist</label>
																	<input type="text" class="form-control" id="inputSpecialist3" name="Specialist" placeholder="Specialist" required>
																</div>
															</div>
															<div class="row pt-4">
																<div class="col-sm-6">
																	<label for="inputRefferedby3" style="font-weight: 600;">Reffered by</label>
																	<input type="text" class="form-control" id="inputRefferedby3" name="Refferedby" placeholder="Reffered by" required>
																</div>
																<div class="col-sm-6">
																	<label for="inputTag3" style="font-weight: 600;">Tag</label>
																	<input type="text" class="form-control" id="inputTag3" name="Tag" placeholder="Tag" required>
																</div>
															</div>
															<div class="row pt-4">
																<div class="col-sm-12">
																	<label for="inputTag3" style="font-weight: 600;">Add Attachment</label>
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
									</div>
								</div>
							</div>
						</div>
					</div>
					<!-- Add Customer-->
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