<?php

use Shuchkin\SimpleXLSXEx;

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
				<!-- <div class="page-header">
					<div class="row pt-1">
						<div class="col-sm-7 col-auto">
							<h3 class="page-title" style="font-weight:800 ;">Admin</h3>
						</div>
					</div>
				</div> -->
				<!-- /Page Header -->

				<!---Card Info--->
				<div class="row">
					<div class="col-xl-3 col-sm-6 col-12">
						<div class="card" style="box-shadow: 10px 10px 5px lightblue;">
							<div class="card-body">
								<div>
									<div>
										<h6 class="text-muted">Trail</h6>
									</div>
								</div>
								<div class="dash-widget-info">
									<?php
									$trail = $obj->count_record_all("request_a_demo");
									?>
									<h2><?php echo $trail; ?></h2>
								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-3 col-sm-6 col-12">
						<div class="card" style="box-shadow: 10px 10px 5px lightblue;">
							<div class="card-body">
								<div>
									<div>
										<h6 class="text-muted">Active</h6>
									</div>
								</div>
								<div class="dash-widget-info">
									<?php
									$active = $obj->count_record_all("add_busniess_account");
									?>
									<h2><?php echo $active; ?></h2>
								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-3 col-sm-6 col-12">
						<div class="card" style="box-shadow: 10px 10px 5px lightblue;">
							<div class="card-body">
								<div>
									<div>
										<h6 class="text-muted">Inactive</h6>
									</div>
								</div>
								<div class="dash-widget-info">
									<h2>0</h2>
								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-3 col-sm-6 col-12">
						<div class="card" style="box-shadow: 10px 10px 5px lightblue;">
							<div class="card-body">
								<div>
									<div>
										<h6 class="text-muted">Suspended</h6>
									</div>
								</div>
								<div class="dash-widget-info">
									<h2>0</h2>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!---Card Info--->



				<!--User Tabs-->
				<div class="row">
					<div class="col-md-12 col-xs-6">
						<div class="card" style="box-shadow: 10px 10px 5px lightblue;">
							<div class="card-body">
								<div class="row">
									<div class="col-sm-7 col-auto">
										<h3 class="page-title" style="font-weight:800 ;">Busniess Account</h3>
									</div>
									<div class="col-sm-5 d-none d-xl-block">
									<?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("Admin - Busniess Account", "Create") == true) { ?>
										<a href="add-busniess-account.php" class="btn bg-primary float-right" style="color:#fff ;"><i class="fe fe-plus"> Add Busniess Account</i></a>
									<?php } ?>
									</div>
								</div>
								<!-- <div class="row mt-4">
									<div class="col-sm-8 col-md-4">
										<div class="form-outline mb-4">
											<input type="search" class="form-control" placeholder="Search by Busniess Name" id="datatable-search-input">
										</div>
									</div>
								</div> -->
								<div class="row pt-2">
									<div class="col-md-12">
										<div class="table-responsive">
											<table id="example" class="datatable table table-hover table-center mb-0">
												<thead>
													<tr>
														<th>Status</th>
														<th>BusniessCode</th>
														<th>BusniessName</th>
														<th>Phone</th>
														<th>Email</th>
														<th>Cnic</th>
														<th>Address</th>
														<th>City</th>
														<th>Type</th>
														<th class=text-right>Action</th>
													</tr>
												</thead>
												<tbody>
													<?php
													$myrow = $obj->fetch_record_b("add_busniess_account");
													foreach ($myrow as $row) {
														//$count = $count + 1;
														//echo $count;
													?>
														<tr>
															<td>
																<div class=status-toggle>
																	<input type=checkbox id=<?php echo $row["BusniessCode"]; ?> class=check checked>
																	<label for=<?php echo $row["BusniessCode"]; ?> class=checktoggle>checkbox</label>
																</div>
															</td>
															<td><?php echo $row["BusniessCode"]; ?></td>
															<td><?php echo $row["BusniessName"]; ?></td>
															<td><?php echo $row["Phone"]; ?></td>
															<td><?php echo $row["Email"]; ?></td>
															<td><?php echo $row["CNIC"]; ?></td>
															<td><?php echo $row["Address"]; ?></td>
															<td><?php echo $row["City"]; ?></td>
															<td><?php echo $row["Type"]; ?></td>
															<td class="text-right">
																<div class="dropdown dropdown-action">
																	<a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
																	<div class="dropdown-menu dropdown-menu-right">
																	<?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("Admin - Busniess Account", "Update") == true) { ?>
																		<a class="dropdown-item" href="add-busniess-account.php?update_BusniessA=1&BusniessCode=<?php echo $row["BusniessCode"]; ?>"><i class="fa fa-pencil m-r-5"></i> Edit</a>
																	<?php } ?>
																	<?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("Admin - Busniess Account", "Delete") == true) { ?>
																		<a class="dropdown-item" data-toggle="modal" href="#delete_modal"><i class="fa fa-trash-o m-r-5"></i> Delete</a>
																	<?php } ?>
																	</div>
																</div>
															</td>
														</tr>
													<?php
													}
													?>
												</tbody>
											</table>
										</div>

									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!--User Tabs-->
				<!-- Delete Modal -->
				<div class="modal fade" id="delete_modal" aria-hidden="true" role="dialog">
					<div class="modal-dialog modal-dialog-centered" role="document">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title">Delete</h5>
								<button type="button" class="close" data-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-body">
								<div class="form-content p-2">
									<h4 class="modal-title">Delete</h4>
									<p class="mb-4">Are you sure want to delete?</p>
									<button class="btn btn-primary"><a href="action.php?delete_busniess=1&BusniessCode=<?php echo $row["BusniessCode"]; ?>" style="color: #fff;"><i class="fa fa-trash-o m-r-5" style="color: #fff;"></i>Delete</a></button>
									<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- /Delete Modal-->

				<!-- Add Customer Modal -->
				<?php  require 'assets/modal/customer-modal.php'; ?>
				<!-- Add Customer Modal-->

				<!--user table-->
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