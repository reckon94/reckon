<?php
include "action.php";
$obj->checkLoggedIn();
$count = 0;
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
	<title>Reckon - User List Page</title>

	<!-- Favicon -->
	<link rel="shortcut icon" type="image/r" href="assets/img/r.png">

	<!-- Boxicons CDN Link -->
	<link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">

	<!-- DataTimePicker -->
	<link rel="stylesheet" href="assets/css/bootstrap-datetimepicker.min.css">

	<!-- Fontawesome CSS -->
	<link rel="stylesheet" href="assets/css/font-awesome.min.css">

	<!-- Feathericon CSS -->
	<link rel="stylesheet" href="assets/css/feathericon.min.css">

	<!-- Datatables CSS -->
	<link rel="stylesheet" href="assets/plugins/datatables/datatables.min.css">
	<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
	<script src="../assets/js/jquery-3.5.1.js"></script>
	<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>


	<!-- Main CSS -->
	<link rel="stylesheet" href="assets/css/style.css">

	<?php include("style.php"); ?>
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

				<!-- Header -->
				<?php include("upper-header.php"); ?>
				<!-- Header End -->

				<!-- Page Header -->
				<!-- <div class="page-header">
						<div class="row">
								<h3 class="page-title" style="font-weight:800 ;">Users</h3>
							</div>
						</div>
					</div> -->
				<!-- /Page Header -->

				<div class="row pt-2">
					<div class="col-xl-3 col-sm-6 col-12">
						<div class="card" style="box-shadow: 10px 10px 5px lightblue;">
							<div class="card-body">
								<div>
									<div>
										<h6 class="text-muted">Specialist</h6>
									</div>
								</div>
								<div class="dash-widget-info">
									<?php
									$where = array("Role" => 'Specialist');
									$where1 = array("is_deleted" => '0');
									$row = $obj->count_record_for_all_2("add_user", $where,$where1);
									?>
									<h2><?php echo $row ?></h2>
								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-3 col-sm-6 col-12">
						<div class="card" style="box-shadow: 10px 10px 5px lightblue;">
							<div class="card-body">
								<div>
									<div>
										<h6 class="text-muted">Receptionlist</h6>
									</div>
								</div>
								<div class="dash-widget-info">
									<?php
									$where = array("Role" => 'Receptionlist');
									$where1 = array("is_deleted" => '0');
									$row = $obj->count_record_for_all_2("add_user", $where,$where1);
									?>
									<h2><?php echo $row ?></h2>
								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-3 col-sm-6 col-12">
						<div class="card" style="box-shadow: 10px 10px 5px lightblue;">
							<div class="card-body">
								<div>
									<div>
										<h6 class="text-muted">Accountant</h6>
									</div>
								</div>
								<div class="dash-widget-info">
									<?php
									$where = array("Role" => 'Accountant');
									$where1 = array("is_deleted" => '0');
									$row = $obj->count_record_for_all_2("add_user", $where,$where1);
									?>
									<h2><?php echo $row ?></h2>
								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-3 col-sm-6 col-12">
						<div class="card" style="box-shadow: 10px 10px 5px lightblue;">
							<div class="card-body">
								<div>
									<div>
										<h6 class="text-muted">Admin</h6>
									</div>
								</div>
								<div class="dash-widget-info">
									<?php
									$where = array("Role" => 'Admin');
									$where1 = array("is_deleted" => '0');
									$row = $obj->count_record_for_all_2("add_user", $where,$where1);
									?>
									<h2><?php echo $row ?></h2>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!--User Tabs-->
				<div class="row">
					<div class="col-md-12 col-xs-6">
						<div class="card" style="box-shadow: 10px 10px 5px lightblue;">
							<div class="card-body">
								<form action="add-user.php" method="POST">
									<div class="row pb-1">
										<div class="col-md-8 col-xl-6 col-sm-12">
											<ul class="nav nav-tabs nav-tabs-bottom nav-justified" id="userTabs">
												<li class="nav-item"><a class="nav-link active" href="#bottom-Specialist-tab1" data-toggle="tab">Specialist</a></li>
												<li class="nav-item"><a class="nav-link" href="#bottom-Receptionlist-tab2" data-toggle="tab">Receptionlist</a></li>
												<li class="nav-item"><a class="nav-link" href="#bottom-Accountant-tab3" data-toggle="tab">Accountant</a></li>
												<li class="nav-item"><a class="nav-link" href="#bottom-Admin-tab4" data-toggle="tab">Admin</a></li>
											</ul>
										</div>
										<div class="col-md-4 col-xl-6 d-none d-xl-block" style="float:right ;">
											<input type="hidden" name="userTab" id="userTab" value="Specialist">
											<?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("User", "Create") == true) { ?>
												<button class="btn bg-primary float-right mt-2" id="addUserRole" style="color:#fff;" type="submit" name="addUserRole">Add Users</button>
											<?php } ?>
												<!-- <a href="add-user.php" class="" style="color:#fff ;"><i class="fe fe-plus"> Add Users</i></a> -->
										</div>
									</div>
								</form>
								<div class="row">
									<div class="col-md-12">
										<div class="tab-content">
											<div class="tab-pane active" id="bottom-Specialist-tab1">
												<div class="row pt-1">
													<div class="col-sm-12">
														<div class="table-responsive">
															<table id="example" class="table table-hover table-center mb-0">
																<thead>
																	<tr>
																		<th>Status</th>
																		<th>ID</th>
																		<th>Name</th>
																		<th>Gender</th>
																		<th>Email</th>
																		<th>Phone</th>
																		<th>Address</th>
																		<th class="">Action</th>
																	</tr>
																</thead>
																<tbody>
																	<?php
																	$where = array("Role" => 'Specialist');
																	$myrow = $obj->select_user_record_where("add_user", $where);
																	foreach ($myrow as $specialistrow) {
																	?>
																		<tr>
																			<td>
																				<div class=status-toggle>
																					<input type=checkbox id=<?php echo $specialistrow["ID"]; ?> class=check checked>
																					<label for=<?php echo $specialistrow["ID"]; ?> class=checktoggle>checkbox</label>
																				</div>
																			</td>
																			<td><?php echo $specialistrow["ID"]; ?></td>
																			<td><?php echo $specialistrow["Name"]; ?></td>
																			<td><?php echo $specialistrow["Gender"]; ?></td>
																			<td><?php echo $specialistrow["Email"]; ?></td>
																			<td><?php echo $specialistrow["Phone"]; ?></td>
																			<td><?php echo $specialistrow["Address"]; ?></td>
																			<td class="text-right">
																				<div class="dropdown dropdown-action">
																					<!-- Modal -->
																					<div class="modal fade" id="exampleModal-<?php echo $specialistrow["ID"] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel-<?php echo $specialistrow["ID"] ?>" aria-hidden="true">
																						<div class="modal-dialog modal-dialog-centered text-center" role="document">
																							<div class="modal-content">
																								<div class="modal-header">
																									<h5 class="modal-title" id="exampleModalLabel-<?php echo $specialistrow["ID"] ?>">Delete</h5>
																									<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																										<span aria-hidden="true">&times;</span>
																									</button>
																								</div>
																								<div class="modal-body">
																									<div class="form-content p-2">
																										<input type="hidden" value="<?php echo $specialistrow["ID"] ?>">
																										<h4 class="modal-title">Delete</h4>
																										<p class="mb-4">Are you sure want to delete?</p>
																										<button class="btn btn-primary"><a href="action.php?delete_user=1&ID=<?php echo $specialistrow["ID"] ?>" style="color: #fff;"><i class="fa fa-trash-o m-r-5" style="color: #fff;"></i>Delete</a></button>
																										<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
																									</div>
																								</div>
																							</div>
																						</div>
																					</div>
																					<a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
																					<div class="dropdown-menu dropdown-menu-right">
																					<?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("User", "Update") == true) { ?>
																						<a class="dropdown-item" href="add-user.php?update_user=1&ID=<?php echo $specialistrow["ID"]; ?>"><i class="fa fa-pencil m-r-5"></i> Edit</a>
																					<?php } ?>	
																					<?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("User", "Delete") == true) { ?>	
																						<a href="#" class="dropdown-item" data-toggle="modal" data-target="#exampleModal-<?php echo $specialistrow["ID"]; ?>"><i class="fa fa-trash-o m-r-5"></i> Delete</a>
																					<?php } ?>	
																						<!-- <a class="dropdown-item" data-toggle="modal" href="#delete_modal"><i class="fa fa-trash-o m-r-5"></i> Delete</a> -->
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
											<div class="tab-pane" id="bottom-Receptionlist-tab2">
												<div class="row pt-1">
													<div class="col-sm-12">
														<div class="table-responsive">
															<table id="example_2" class="table table-hover table-center mb-0">
																<thead>
																	<tr>
																		<th>Status</th>
																		<th>ID</th>
																		<th>Name</th>
																		<th>Gender</th>
																		<th>Email</th>
																		<th>Phone</th>
																		<th>Address</th>
																		<th class="text-right">Action</th>
																	</tr>
																</thead>
																<tbody>
																	<?php
																	$where = array("Role" => 'Receptionlist');
																	$myrow = $obj->select_user_record_where("add_user", $where);
																	foreach ($myrow as $row) {
																	?>
																		<tr>
																			<td>
																				<div class=status-toggle>
																					<input type=checkbox id=<?php echo $row["ID"]; ?> class=check checked>
																					<label for=<?php echo $row["ID"]; ?> class=checktoggle>checkbox</label>
																				</div>
																			</td>
																			<td><?php echo $row["ID"]; ?></td>
																			<td><?php echo $row["Name"]; ?></td>
																			<td><?php echo $row["Gender"]; ?></td>
																			<td><?php echo $row["Email"]; ?></td>
																			<td><?php echo $row["Phone"]; ?></td>
																			<td><?php echo $row["Address"]; ?></td>
																			<td class="text-right">
																				<div class="dropdown dropdown-action">
																					<!-- Modal -->
																					<div class="modal fade" id="exampleModal1-<?php echo $row["ID"] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel-<?php echo $row["ID"] ?>" aria-hidden="true">
																						<div class="modal-dialog modal-dialog-centered text-center" role="document">
																							<div class="modal-content">
																								<div class="modal-header">
																									<h5 class="modal-title" id="exampleModalLabel-<?php echo $row["ID"] ?>">Delete</h5>
																									<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																										<span aria-hidden="true">&times;</span>
																									</button>
																								</div>
																								<div class="modal-body">
																									<div class="form-content p-2">
																										<input type="hidden" value="<?php echo $row["ID"] ?>">
																										<h4 class="modal-title">Delete</h4>
																										<p class="mb-4">Are you sure want to delete?</p>
																										<button class="btn btn-primary"><a href="action.php?delete_user=1&ID=<?php echo $row["ID"] ?>" style="color: #fff;"><i class="fa fa-trash-o m-r-5" style="color: #fff;"></i>Delete</a></button>
																										<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
																									</div>
																								</div>
																							</div>
																						</div>
																					</div>
																					<a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
																					<div class="dropdown-menu dropdown-menu-right">
																					<?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("User", "Update") == true) { ?>
																						<a class="dropdown-item" href="add-user.php?update_user=1&ID=<?php echo $row["ID"]; ?>"><i class="fa fa-pencil m-r-5"></i> Edit</a>
																					<?php } ?>
																					<?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("User", "Delete") == true) { ?>
																						<a href="#" class="dropdown-item" data-toggle="modal" data-target="#exampleModal1-<?php echo $row["ID"]; ?>"><i class="fa fa-trash-o m-r-5"></i> Delete</a>
																					<?php } ?>	
																						<!-- <a class="dropdown-item" data-toggle="modal" href="#delete_modal2"><i class="fa fa-trash-o m-r-5"></i> Delete</a> -->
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
											<div class="tab-pane" id="bottom-Accountant-tab3">
												<div class="row pt-1">
													<div class="col-sm-12">
														<div class="table-responsive">
															<table id="example_3" class="table table-hover table-center mb-0">
																<thead>
																	<tr>
																		<th>Status</th>
																		<th>ID</th>
																		<th>Name</th>
																		<th>Gender</th>
																		<th>Email</th>
																		<th>Phone</th>
																		<th>Address</th>
																		<th class="text-right">Action</th>
																	</tr>
																</thead>
																<tbody>
																	<?php
																	$where = array("Role" => 'Accountant');
																	$myrow = $obj->select_user_record_where("add_user", $where);
																	foreach ($myrow as $accountantrow) {
																		// $count = $count + 1;
																		// echo $count;
																	?>
																		<tr>
																			<td>
																				<div class=status-toggle>
																					<input type=checkbox id=<?php echo $accountantrow["ID"]; ?> class=check checked>
																					<label for=<?php echo $accountantrow["ID"]; ?> class=checktoggle>checkbox</label>
																				</div>
																			</td>
																			<td><?php echo $accountantrow["ID"]; ?></td>
																			<td><?php echo $accountantrow["Name"]; ?></td>
																			<td><?php echo $accountantrow["Gender"]; ?></td>
																			<td><?php echo $accountantrow["Email"]; ?></td>
																			<td><?php echo $accountantrow["Phone"]; ?></td>
																			<td><?php echo $accountantrow["Address"]; ?></td>
																			<td class="text-right">
																				<div class="dropdown dropdown-action">
																					<!-- Modal -->
																					<div class="modal fade" id="exampleModal2-<?php echo $accountantrow["ID"] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel-<?php echo $accountantrow["ID"] ?>" aria-hidden="true">
																						<div class="modal-dialog modal-dialog-centered text-center" role="document">
																							<div class="modal-content">
																								<div class="modal-header">
																									<h5 class="modal-title" id="exampleModalLabel-<?php echo $accountantrow["ID"] ?>">Delete</h5>
																									<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																										<span aria-hidden="true">&times;</span>
																									</button>
																								</div>
																								<div class="modal-body">
																									<div class="form-content p-2">
																										<input type="hidden" value="<?php echo $accountantrow["ID"] ?>">
																										<h4 class="modal-title">Delete</h4>
																										<p class="mb-4">Are you sure want to delete?</p>
																										<button class="btn btn-primary"><a href="action.php?delete_user=1&ID=<?php echo $accountantrow["ID"] ?>" style="color: #fff;"><i class="fa fa-trash-o m-r-5" style="color: #fff;"></i>Delete</a></button>
																										<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
																									</div>
																								</div>
																							</div>
																						</div>
																					</div>
																					<a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
																					<div class="dropdown-menu dropdown-menu-right">
																					<?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("User", "Update") == true) { ?>
																						<a class="dropdown-item" href="add-user.php?update_user=1&ID=<?php echo $accountantrow["ID"]; ?>"><i class="fa fa-pencil m-r-5"></i> Edit</a>
																					<?php } ?>
																					<?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("User", "Delete") == true) { ?>
																						<a href="#" class="dropdown-item" data-toggle="modal" data-target="#exampleModal2-<?php echo $accountantrow["ID"]; ?>"><i class="fa fa-trash-o m-r-5"></i> Delete</a>
																					<?php } ?>
																						<!-- <a class="dropdown-item" data-toggle="modal" href="#delete_modal"><i class="fa fa-trash-o m-r-5"></i> Delete</a> -->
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
											<div class="tab-pane" id="bottom-Admin-tab4">
												<div class="row pt-1">
													<div class="col-sm-12">
														<div class="table-responsive">
															<table id="example_4" class="table table-hover table-center mb-0">
																<thead>
																	<tr>
																		<th>Status</th>
																		<th>ID</th>
																		<th>Name</th>
																		<th>Gender</th>
																		<th>Email</th>
																		<th>Phone</th>
																		<th>Address</th>
																		<th class="text-right">Action</th>
																	</tr>
																</thead>
																<tbody>
																	<?php
																	$where = array("Role" => 'Admin');
																	$myrow = $obj->select_user_record_where("add_user", $where);
																	foreach ($myrow as $admin) {
																	?>
																		<tr>
																			<td>
																				<div class=status-toggle>
																					<input type=checkbox id=<?php echo $admin["ID"]; ?> class=check checked>
																					<label for=<?php echo $admin["ID"]; ?> class=checktoggle>checkbox</label>
																				</div>
																			</td>
																			<td><?php echo $admin["ID"]; ?></td>
																			<td><?php echo $admin["Name"]; ?></td>
																			<td><?php echo $admin["Gender"]; ?></td>
																			<td><?php echo $admin["Email"]; ?></td>
																			<td><?php echo $admin["Phone"]; ?></td>
																			<td><?php echo $admin["Address"]; ?></td>
																			<td class="text-right">
																				<div class="dropdown dropdown-action">
																					<!-- Modal -->
																					<div class="modal fade" id="exampleModal3-<?php echo $admin["ID"] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel-<?php echo $admin["ID"] ?>" aria-hidden="true">
																						<div class="modal-dialog modal-dialog-centered text-center" role="document">
																							<div class="modal-content">
																								<div class="modal-header">
																									<h5 class="modal-title" id="exampleModalLabel-<?php echo $admin["ID"] ?>">Delete</h5>
																									<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																										<span aria-hidden="true">&times;</span>
																									</button>
																								</div>
																								<div class="modal-body">
																									<div class="form-content p-2">
																										<input type="hidden" value="<?php echo $admin["ID"] ?>">
																										<h4 class="modal-title">Delete</h4>
																										<p class="mb-4">Are you sure want to delete?</p>
																										<button class="btn btn-primary"><a href="action.php?delete_user=1&ID=<?php echo $admin["ID"] ?>" style="color: #fff;"><i class="fa fa-trash-o m-r-5" style="color: #fff;"></i>Delete</a></button>
																										<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
																									</div>
																								</div>
																							</div>
																						</div>
																					</div>
																					<a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
																					<div class="dropdown-menu dropdown-menu-right">
																					<?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("User", "Update") == true) { ?>
																						<a class="dropdown-item" href="add-user.php?update_user=1&ID=<?php echo $admin["ID"]; ?>"><i class="fa fa-pencil m-r-5"></i> Edit</a>
																					<?php } ?>
																					<?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("User", "Update") == true) { ?>
																						<a href="#" class="dropdown-item" data-toggle="modal" data-target="#exampleModal3-<?php echo $admin["ID"]; ?>"><i class="fa fa-trash-o m-r-5"></i> Delete</a>
																					<?php } ?>
																						<!-- <a class="dropdown-item" data-toggle="modal3" href="#delete_modal3"><i class="fa fa-trash-o m-r-5"></i> Delete</a> -->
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
							</div>
						</div>
					</div>
				</div>
				<!--User Tabs-->

				<!-- Add Customer Modal -->
				
				<?php require 'assets/modal/customer-modal.php'; ?>
			
				<!-- Add Customer-->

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

	<script>
		$('#userTabs').on("click", "li", function(event) {
			var activeTab = $(this).find('a').attr('href').split('-')[1];
			//alert(activeTab);
			$('#userTab').val(activeTab);
			//FurtherProcessing(activeTab);
		});
	</script>
	<script>
		$(document).ready(function() {
			$('#example tfoot th').each(function() {
				var title = $(this).text();
				$(this).html('<input type="text" placeholder="Search ' + title + '" />');
			});

			// $('#example').DataTable().search("ali").draw();

			$('#example').DataTable({
				initComplete: function() {
					this.api()
						.columns()
						.every(function() {
							var column = this;
							var select = $('<select ><option value=""></option></select>')
								.appendTo($(column.footer()).empty())
								.on('change', function() {
									var val = $.fn.dataTable.util.escapeRegex($(this).val());

									column.search(val ? '^' + val + '$' : '', true, false).draw();
								});

							column
								.data()
								.unique()
								.sort()
								.each(function(d, j) {
									select.append('<option value="' + d + '">' + d + '</option>');
								});
						});
				},
			});
		});

		$(document).ready(function() {
			$('#example_2').DataTable({
				initComplete: function() {
					this.api()
						.columns()
						.every(function() {
							var column = this;
							var select = $('<select><option value=""></option></select>')
								.appendTo($(column.footer()).empty())
								.on('change', function() {
									var val = $.fn.dataTable.util.escapeRegex($(this).val());

									column.search(val ? '^' + val + '$' : '', true, false).draw();
								});

							column
								.data()
								.unique()
								.sort()
								.each(function(d, j) {
									select.append('<option value="' + d + '">' + d + '</option>');
								});
						});
				},
			});
		});

		$(document).ready(function() {
			$('#example_3').DataTable({
				initComplete: function() {
					this.api()
						.columns()
						.every(function() {
							var column = this;
							var select = $('<select><option value=""></option></select>')
								.appendTo($(column.footer()).empty())
								.on('change', function() {
									var val = $.fn.dataTable.util.escapeRegex($(this).val());

									column.search(val ? '^' + val + '$' : '', true, false).draw();
								});

							column
								.data()
								.unique()
								.sort()
								.each(function(d, j) {
									select.append('<option value="' + d + '">' + d + '</option>');
								});
						});
				},
			});
		});

		$(document).ready(function() {
			$('#example_4').DataTable({
				initComplete: function() {
					this.api()
						.columns()
						.every(function() {
							var column = this;
							var select = $('<select><option value=""></option></select>')
								.appendTo($(column.footer()).empty())
								.on('change', function() {
									var val = $.fn.dataTable.util.escapeRegex($(this).val());

									column.search(val ? '^' + val + '$' : '', true, false).draw();
								});

							column
								.data()
								.unique()
								.sort()
								.each(function(d, j) {
									select.append('<option value="' + d + '">' + d + '</option>');
								});
						});
				},
			});
		});
	</script>

	<!-- jQuery -->
	<!-- <script src="assets/js/jquery-3.2.1.min.js"></script> -->

	<!-- Bootstrap Core JS -->
	<script src="assets/js/popper.min.js"></script>
	<script src="assets/js/bootstrap.min.js"></script>

	<!-- DateTimePicker JS -->
	<script src="assets/js/bootstrap-datetimepicker.min.js"></script>


	<!-- Slimscroll JS -->
	<script src="assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>

	<!-- Datatables JS -->
	<script src="assets/plugins/datatables/jquery.dataTables.min.js"></script>
	<!-- <script src="assets/plugins/datatables/datatables.min.js"></script> -->

	<!-- Custom JS -->
	<script src="assets/js/script.js"></script>

</body>

</html>