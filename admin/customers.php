<?php
include "action.php";
$obj->checkLoggedIn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
	<title>Reckon - Customer List Page</title>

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

	<!-- Select2 -->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css">

	<?php include("style.php"); ?>

	<style>
		input:focus::placeholder {
			color: transparent;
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
				<!-- <div class="page-header">
						<div class="row pt-1">
							<div class="col-sm-7 col-auto">
								<h3 class="page-title" style="font-weight:800 ;">Customers</h3>
							</div>
						</div>
					</div> -->
				<!-- /Page Header -->

				<!---Card Info--->
				<div class="row">
					<div class="col-xl-3 col-md-6 col-sm-6 col-12">
						<div class="card" style="box-shadow: 10px 10px 5px lightblue;">
							<div class="card-body">
								<div class="dash-widget-header">
									<span class="dash-widget-icon text-primary">
										<i class="fe fe-user"></i>
									</span>
									<div class="dash-count">
										<span class="text-muted">Customers:</span>
										<span style="font-weight:bold;">
											<?php
											$where = array("is_deleted" =>  '0');
											$totalCustomer = $obj->count_record_for_all("add_customers", $where);
											?>
											<span><?php echo $totalCustomer ?></span>
										</span>
									</div>
								</div>
								<br>
								<h1></h1>
								<div class="dash-widget-info">
									<h6 class="text-muted">Customers</h6>
									<div class="progress progress-sm">
										<div class="progress-bar  bg-primary w-50"></div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-3 col-md-6 col-sm-6 col-12">
						<div class="card" style="box-shadow: 10px 10px 5px lightblue;">
							<div class="card-body">
								<div class="dash-widget-header">
									<span class="dash-widget-icon text-success">
										<i class="fe fe-user"></i>
									</span>
									<div class="dash-count">
										<span class="text-muted">Male:</span>
										<span style="font-weight:bold;">
											<?php
											$where = array("Gender" => 'male');
											$where1 = array("is_deleted" => '0');
											$row = $obj->count_record_for_all_2("add_customers", $where, $where1);
											?>
											<span><?php echo $row ?></span>
										</span>
										<br>
										<span class="text-muted">Female:</span>
										<span style="font-weight:bold;">
											<?php
											$where = array("Gender" => 'Female');
											$where1 = array("is_deleted" => 0);
											$row = $obj->count_record_for_all_2("add_customers", $where, $where1);
											?>
											<span><?php echo $row ?></span>
										</span>
										<br>
										<span class="text-muted">Others:</span>
										<span style="font-weight:bold;">
											<?php
											$where = array("Gender" => 'Others');
											$where1 = array("is_deleted" => 0);
											$row = $obj->count_record_for_all_2("add_customers", $where, $where1);
											?>
											<span><?php echo $row ?></span>
										</span>
									</div>
								</div>
								<h1></h1>
								<div class="dash-widget-info">
									<h6 class="text-muted">Gender</h6>
									<div class="progress progress-sm">
										<div class="progress-bar bg-success w-50"></div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-3 col-md-6 col-sm-6 col-12">
						<div class="card" style="box-shadow: 10px 10px 5px lightblue;">
							<div class="card-body">
								<div class="dash-widget-header">
									<span class="dash-widget-icon text-danger border-danger">
										<i class="fe fe-user"></i>
									</span>
									<div class="dash-count">
										<?php
										$where = array("BusniessId" => $_SESSION['User']);
										$ageRow = $obj->count_customers_ageBetween("add_customers", $where);
										?>
										<span class="text-muted">1-15 years:</span>
										<span style="font-weight:bold;"><?php echo $ageRow; ?></span>
										<br>
										<?php
										$where1 = array("BusniessId" => $_SESSION['User']);
										$ageRow1 = $obj->count_customers_ageBetween1("add_customers", $where1);
										?>
										<span class="text-muted">16-30 years:</span>
										<span style="font-weight:bold;"><?php echo $ageRow1; ?></span>
										<br>
										<?php
										$where2 = array("BusniessId" => $_SESSION['User']);
										$ageRow2 = $obj->count_customers_ageBetween2("add_customers", $where2);
										?>
										<span class="text-muted">31-45 years:</span>
										<span style="font-weight:bold;"><?php echo $ageRow2; ?></span>
									</div>
								</div>
								<!-- <div class="dash-widget-header">
										<div class="dash-count">
											<span class="text-muted">1-15 years:</span>
											<span>487</span>
										</div>
									</div> -->
								<div class="dash-widget-info">
									<h6 class="text-muted">Age Groups</h6>
									<div class="progress progress-sm">
										<div class="progress-bar bg-danger w-50"></div>
										<div class="progress-bar bg-primary w-10"></div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-3 col-md-6 col-sm-6 col-12">
						<div class="card" style="box-shadow: 10px 10px 5px lightblue;">
							<div class="card-body">
								<div class="dash-widget-header">
									<span class="dash-widget-icon text-warning border-warning">
										<i class="fe fe-money"></i>
									</span>
									<div class="dash-count">
										<span class="text-muted">Revenue:</span>
										<span style="font-weight:bold;"><?php $invoiceTotal = $obj->count_invoiceTotalToday("service_order");
																		echo $invoiceTotal; ?></span>
										<br>
										<span class="text-muted">Expenses:</span>
										<span style="font-weight:bold;" value="0"><?php $expensesTotal = $obj->count_expensesTotalToday("expenses_report_list");
																					echo $expensesTotal; ?></span>
										<br>
										<span class="text-muted">Net profit:</span>
										<span style="font-weight:bold;"><?php echo $invoiceTotal - $expensesTotal ?></span>
									</div>
								</div>
								<div class="dash-widget-info">

									<h6 class="text-muted">Today's Financial</h6>
									<div class="progress progress-sm">
										<div class="progress-bar bg-warning w-50"></div>
									</div>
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
									<?php
									$where = array("is_deleted" =>  '0');
									$row = $obj->select_record_where("add_customers", $where);
									?>
									<div class="col-sm-4 col-md-3">
										<div class="form-outline mb-4 input-icons">
											<i class="fa fa-search icon">
											</i>
											<input type="search" class="input-field form-control" style="height: 35px;" onkeyup="myFunction1()" placeholder="Search by Customer" id="datatable-search-input">
										</div>
									</div>
									<div class="col-sm-4 col-md-2">
										<div class="form-outline mb-4">
											<input type="date" class="form-control" style="height: 35px;" onchange="myFunction3()" name="dob" id="inputdob3" placeholder="This Month">
										</div>
									</div>
									<div class="col-sm-4 col-md-2">
										<div class="form-group">
											<select class="js-example-basic-single form-control" style="height: 35px;" id="search_speciallist" onchange="myFunction()" name="search_speciallist">
												<option value="">All Speciallist</option>
												<?php
												$where = array("is_deleted" =>  '0');
												$myrow = $obj->select_record_where("add_customers", $where);
												//$myrow = $obj->fetch_record_c("add_customers");
												foreach ($myrow as $row) {
												?>
													<option value="<?php echo $row["Speciallist"]; ?>"><?php echo $row["Speciallist"]; ?></option>
												<?php
												}
												?>
											</select>
										</div>
									</div>
									<div class="col-sm-4 col-md-2">
										<div class="form-group">
											<select class="js-example-basic-single form-control" style="height: 35px;" name="search_refferd_by" id="search_refferd_by" onchange="myFunction2()">
												<option value="">All Reffered by</option>
												<?php
												$where = array("is_deleted" =>  '0');
												$myrow = $obj->select_record_where("add_customers", $where);
												//$myrow = $obj->fetch_record_c("add_customers");
												foreach ($myrow as $row) {
												?>
													<option value="<?php echo $row["Referredby"]; ?>"><?php echo $row["Referredby"]; ?></option>
												<?php
												}
												?>
											</select>
										</div>
									</div>
									<div class="col-sm-2 col-md-3 d-none d-xl-block text-right">
									<?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("Customers", "Create") == true) { ?>
										<a class="" data-toggle="modal" href="#add_customer_modal"><button type="button" style="color:#fff; width:63%; height:35px;" class="btn bg-primary"><i class="fe fe-plus"> Add Customers </i></button></a>
									<?php } ?>
									</div>
								</div>
								<div class="row">
									<div class="col-lg-10 col-md-10 col-sm-8 d-none d-xl-block">
										<div id="card">
											<div class="row justify-content-center">
												<div class="col-lg-2 col-md-2 col-sm-6" style="padding-top:3px;">
													<button type="button" onclick="myFunctionTag()" id="hairTransplant" name="Hair Transplant" value="Hair Transplant" class="btn btn-rounded btn-sm btn-light">H-Transplant</button>
												</div>
												<div class="col-lg-2 col-md-2 col-sm-6" style="padding-top:3px;">
													<button type="button" onclick="myFunctionTag1()" id="nailPolishing" name="Nail Polishing" value="Nail Polishing" class="btn btn-rounded btn-sm btn-light">Nail Polishing</button>
												</div>
												<!-- <div class="col-md-2 col-sm-6" style="padding-top:3px;">
													<button type="button" onclick="myFunctionTag2()" id="kneeRapiacement" name="Knee Rapiacement" value="Knee Rapiacement" class="btn btn-rounded btn-sm btn-light">Knee Rapiacement</button>
												</div> -->
												<div class="col-lg-2 col-md-2 col-sm-6" style="padding-top:3px;">
													<button type="button" onclick="myFunctionTag3()" id="hairRemover" name="Hair Remover" value="Hair Remover" class="btn btn-rounded btn-sm btn-light">Hair Remover</button>
												</div>
												<div class="col-lg-2 col-md-2 col-sm-6" style="padding-top:3px;">
													<button type="button" onclick="myFunctionTag4()" id="hydraFacial" name="Hydra Facial" value="Hydra Facial" class="btn btn-rounded btn-sm btn-light">Hydra Facial</button>
												</div>
												<div class="col-lg-2 col-md-2 col-sm-6" style="padding-top:3px;">
													<button type="button" onclick="myFunctionTag5()" id="hairColor" name="Hair Color" value="Hair Color" class="btn btn-rounded btn-sm btn-light">Hair Color</button>
												</div>
											</div>
										</div>
									</div>
									<div class="col-lg-2 col-md-2">
										<div class="btn-group" style="height: 43px; padding-top:6px;" role="group" aria-label="Basic example">
											<a href="#Add_Specialities_details" class="btn bg-primary btn-sm" style="color:#fff ;"><i class="fe fe-download"></i> Download</a>
											<a href="#Add_Specialities_details" class="btn bg-primary btn-sm" style="color:#fff ;"><i class="fe fe-print"></i> Print</a>
											<!-- <a id="myLink" href="customer-modal.php" data-toggle="modal" data-target="#add_customer_modal">link</a> -->
											<!-- <a id="myLink" href="process.php&data=3" data-toggle="modal"data-target="#modal-view">link</a> -->
										</div>
									</div>
									<!-- <div class="col-sm-2 col-md-1 d-none d-xl-block text-right">
										<a href="#Add_Specialities_details" class="btn bg-primary " style="color:#fff ;"><i class="fe fe-download">Download</i></a>
									</div>
									<div class="col-sm-2 col-md-1 d-none d-xl-block text-right">
										<a href="#Add_Specialities_details" class="btn bg-primary" style="color:#fff ;"><i class="fe fe-print"> Print</i></a>
									</div> -->
								</div>
								<div class="row">
									<div class="col-md-12">
										<div class="row pt-4">
											<div class="col-sm-12">
												<div class="">
													<div class="">
														<div class="table-responsive">
															<table id="example" class="datatable table table-hover table-center mb-0">
																<thead>
																	<tr>
																		<th>Customer ID</th>
																		<th>Customer Name</th>
																		<th>Gender</th>
																		<th>Date of Birth</th>
																		<th>Age</th>
																		<th>Phone</th>
																		<th>Email</th>
																		<th>Cnic</th>
																		<th>Address</th>
																		<th>Specialist</th>
																		<th>Referred by</th>
																		<th>Tag</th>
																		<th class="text-right">Action</th>
																	</tr>
																</thead>
																<tbody id="exapmle">
																	<?php
																	$where = array("is_deleted" =>  '0');
																	$myrow = $obj->select_record_where("add_customers", $where);
																	//$myrow = $obj->fetch_record_c("add_customers");
																	foreach ($myrow as $row) {
																		//$count = $count + 1;
																		//echo $count;
																		//if ($row["is_deleted"] != '1') {
																	?>
																		<tr>
																			<td><?php echo $row["CustomerID"]; ?></td>
																			<td><?php echo $row["CustomerName"]; ?></td>
																			<td><?php echo $row["Gender"]; ?></td>
																			<td><?php echo $row["DateofBirth"]; ?></td>
																			<td><?php echo $row["Age"]; ?></td>
																			<td><?php echo $row["Phone"]; ?></td>
																			<td><?php echo $row["Email"]; ?></td>
																			<td><?php echo $row["Cnic"]; ?></td>
																			<td><?php echo $row["Address"]; ?></td>
																			<td><?php echo $row["Speciallist"]; ?></td>
																			<td><?php echo $row["Referredby"]; ?></td>
																			<td><?php echo $row["Tag"]; ?></td>
																			<td class="text-right">
																				<div class="dropdown dropdown-action">
																					<!-- Modal -->
																					<div class="modal fade" id="exampleModal-<?php echo $row['CustomerID']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel-<?php echo $row['CustomerID']; ?>" aria-hidden="true">
																						<div class="modal-dialog modal-dialog-centered text-center" role="document">
																							<div class="modal-content">
																								<div class="modal-header">
																									<h5 class="modal-title" id="exampleModalLabel-<?php echo $row['CustomerID']; ?>">Delete</h5>
																									<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																										<span aria-hidden="true">&times;</span>
																									</button>
																								</div>
																								<div class="modal-body">
																									<div class="form-content p-2">
																										<input type="hidden" value="<?php echo $row['CustomerID']; ?>">
																										<h4 class="modal-title">Delete</h4>
																										<p class="mb-4">Are you sure want to delete?</p>
																										<button class="btn btn-primary"><a href="action.php?delete_customer=1&CustomerID=<?php echo $row["CustomerID"]; ?>" style="color: #fff;"><i class="fa fa-trash-o m-r-5" style="color: #fff;"></i>Delete</a></button>
																										<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
																									</div>
																								</div>
																							</div>
																						</div>
																					</div>

																					<a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
																					<div class="dropdown-menu dropdown-menu-right">
																					<?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("Customers", "Update") == true) { ?>
																						<a class="dropdown-item" href="add-customers.php?update_customer=1&CustomerID=<?php echo $row["CustomerID"]; ?>"><i class="fa fa-pencil m-r-5"></i> Edit</a>
																					<?php } ?>
																					<?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("Customers", "Delete") == true) { ?>
																						<a href="#" class="dropdown-item" data-toggle="modal" data-target="#exampleModal-<?php echo $row['CustomerID']; ?>"><i class="fa fa-trash-o m-r-5"></i> Delete</a>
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
							</div>
						</div>
					</div>
				</div>
				<!--User Tabs-->

				<!-- Add Customer Modal -->
				<?php require 'assets/modal/customer-modal.php'; ?>
				<!-- Add Customer Modal -->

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

	<!-- Table Name Searching -->
	<script>
		function myFunction1() {
			var input, filter, table, tr, td, i, txtValue;
			input = document.getElementById("datatable-search-input");
			filter = input.value.toUpperCase();
			table = document.getElementById("example");
			tr = table.getElementsByTagName("tr");
			for (i = 0; i < tr.length; i++) {
				td = tr[i].getElementsByTagName("td")[1];
				if (td) {
					txtValue = td.textContent || td.innerText;
					if (txtValue.toUpperCase().indexOf(filter) > -1) {
						tr[i].style.display = "";
					} else {
						tr[i].style.display = "none";
					}
				}
			}
		}
	</script>

	<!-- Dropdown Selection -->
	<script>
		function myFunction() {
			var input, filter, table, tr, td, i, txtValue;
			input = document.getElementById("search_speciallist");
			filter = input.value.toUpperCase();
			table = document.getElementById("example");
			tr = table.getElementsByTagName("tr");
			for (i = 0; i < tr.length; i++) {
				td = tr[i].getElementsByTagName("td")[9];
				if (td) {
					txtValue = td.textContent || td.innerText;
					if (txtValue.toUpperCase().indexOf(filter) > -1) {
						tr[i].style.display = "";
					} else {
						tr[i].style.display = "none";
					}
				}
			}
		}
	</script>

	<script>
		function myFunction2() {
			var input, filter, table, tr, td, i, txtValue;
			input = document.getElementById("search_refferd_by");
			filter = input.value.toUpperCase();
			table = document.getElementById("example");
			tr = table.getElementsByTagName("tr");
			for (i = 0; i < tr.length; i++) {
				td = tr[i].getElementsByTagName("td")[10];
				if (td) {
					txtValue = td.textContent || td.innerText;
					if (txtValue.toUpperCase().indexOf(filter) > -1) {
						tr[i].style.display = "";
					} else {
						tr[i].style.display = "none";
					}
				}
			}
		}
	</script>

	<script>
		function myFunction3() {
			var input, filter, table, tr, td, i, txtValue;
			input = document.getElementById("inputdob3");
			filter = input.value.toUpperCase();
			table = document.getElementById("example");
			tr = table.getElementsByTagName("tr");
			for (i = 0; i < tr.length; i++) {
				td = tr[i].getElementsByTagName("td")[3];
				if (td) {
					txtValue = td.textContent || td.innerText;
					if (txtValue.toUpperCase().indexOf(filter) > -1) {
						tr[i].style.display = "";
					} else {
						tr[i].style.display = "none";
					}
				}
			}
		}
	</script>


	<script>
		function myFunctionTag() {
			var input, filter, table, tr, td, i, txtValue;
			input = document.getElementById("hairTransplant");
			filter = input.value.toUpperCase();
			table = document.getElementById("example");
			tr = table.getElementsByTagName("tr");
			for (i = 0; i < tr.length; i++) {
				td = tr[i].getElementsByTagName("td")[11];
				if (td) {
					txtValue = td.textContent || td.innerText;
					if (txtValue.toUpperCase().indexOf(filter) > -1) {
						tr[i].style.display = "";
					} else {
						tr[i].style.display = "none";
					}
				}
			}
		}
	</script>

	<script>
		function myFunctionTag1() {
			var input, filter, table, tr, td, i, txtValue;
			input = document.getElementById("nailPolishing");
			filter = input.value.toUpperCase();
			table = document.getElementById("example");
			tr = table.getElementsByTagName("tr");
			for (i = 0; i < tr.length; i++) {
				td = tr[i].getElementsByTagName("td")[11];
				if (td) {
					txtValue = td.textContent || td.innerText;
					if (txtValue.toUpperCase().indexOf(filter) > -1) {
						tr[i].style.display = "";
					} else {
						tr[i].style.display = "none";
					}
				}
			}
		}
	</script>


	<!-- <script>
		function myFunctionTag2() {
			var input, filter, table, tr, td, i, txtValue;
			input = document.getElementById("kneeRapiacement");
			filter = input.value.toUpperCase();
			table = document.getElementById("example");
			tr = table.getElementsByTagName("tr");
			for (i = 0; i < tr.length; i++) {
				td = tr[i].getElementsByTagName("td")[11];
				if (td) {
					txtValue = td.textContent || td.innerText;
					if (txtValue.toUpperCase().indexOf(filter) > -1) {
						tr[i].style.display = "";
					} else {
						tr[i].style.display = "none";
					}
				}
			}
		}
	</script> -->


	<script>
		function myFunctionTag3() {
			var input, filter, table, tr, td, i, txtValue;
			input = document.getElementById("hairRemover");
			filter = input.value.toUpperCase();
			table = document.getElementById("example");
			tr = table.getElementsByTagName("tr");
			for (i = 0; i < tr.length; i++) {
				td = tr[i].getElementsByTagName("td")[11];
				if (td) {
					txtValue = td.textContent || td.innerText;
					if (txtValue.toUpperCase().indexOf(filter) > -1) {
						tr[i].style.display = "";
					} else {
						tr[i].style.display = "none";
					}
				}
			}
		}
	</script>

	<script>
		function myFunctionTag4() {
			var input, filter, table, tr, td, i, txtValue;
			input = document.getElementById("hydraFacial");
			filter = input.value.toUpperCase();
			table = document.getElementById("example");
			tr = table.getElementsByTagName("tr");
			for (i = 0; i < tr.length; i++) {
				td = tr[i].getElementsByTagName("td")[11];
				if (td) {
					txtValue = td.textContent || td.innerText;
					if (txtValue.toUpperCase().indexOf(filter) > -1) {
						tr[i].style.display = "";
					} else {
						tr[i].style.display = "none";
					}
				}
			}
		}
	</script>


	<script>
		function myFunctionTag5() {
			var input, filter, table, tr, td, i, txtValue;
			input = document.getElementById("hairColor");
			filter = input.value.toUpperCase();
			table = document.getElementById("example");
			tr = table.getElementsByTagName("tr");
			for (i = 0; i < tr.length; i++) {
				td = tr[i].getElementsByTagName("td")[11];
				if (td) {
					txtValue = td.textContent || td.innerText;
					if (txtValue.toUpperCase().indexOf(filter) > -1) {
						tr[i].style.display = "";
					} else {
						tr[i].style.display = "none";
					}
				}
			}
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