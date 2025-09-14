<?php
include "action.php";
$obj->checkLoggedIn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
	<title>Reckon - Super-Admin List Page</title>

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

	<!--[if lt IE 9]>
			<script src="assets/js/html5shiv.min.js"></script>
			<script src="assets/js/respond.min.js"></script>
		<![endif]-->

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


				<?php if (isset($_SESSION['success'])) : ?>
					<!-- Page Header -->
					<div class="page-header">
						<div class="row">
							<div class="col-sm-7 col-auto">
								<h3 class="page-title" style="font-weight:800 ;">Super Admin</h3>
							</div>
						</div>
					</div>
					<!-- /Page Header -->


					<div class="row">
						<div class="col-md-12 col-xs-6">
							<div class="card" style="box-shadow: 10px 10px 5px lightblue;">
								<div class="card-body">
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
																			<th>Status</th>
																			<th>ID</th>
																			<th>Name</th>
																			<th>Email</th>
																			<th>Phone</th>
																			<th>Address</th>
																			<th style="display: none;">Busniess Code</th>
																			<th class=text-right>Action</th>
																		</tr>
																	</thead>
																	<tbody>
																		<?php
																		$myrow = $obj->fetch_record_super_admin("add_user");
																		foreach ($myrow as $row) {
																			//$count = $count + 1;
																			//echo $count;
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
																				<td><?php echo $row["Email"]; ?></td>
																				<td><?php echo $row["Phone"]; ?></td>
																				<td><?php echo $row["Address"]; ?></td>
																				<td style="display: none;"><?php echo $row["BusniessId"]; ?></td>
																				<td class="text-right">
																				<?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("Admin - Super Admin", "Create") == true) { ?>
																					<?php if ($row['Role'] == 'Admin') { ?>
																						<a href="add-user.php?change_role=1&ID=<?php echo $row["ID"]; ?>" type=submit class="btn bg-primary" ; style="color:#fff;"><input type="hidden" value="<?php echo $row["BusniessId"]; ?>" id="convertBusniessId" name="convertBusniessId"> Convert to Super Admin</a>
																					<?php } else if ($row['Role'] == 'Super Admin') { ?>
																						<a href="add-user.php?change_role_admin=1&ID=<?php echo $row["ID"]; ?>" type=submit class="btn bg-success" ; style="width:183px; color:#fff;">Revert to Admin</a>
																					<?php } ?>
																				<?php } ?>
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

					<!--user table-->
				<?php endif ?>

				<!-- Add Customer Modal -->
				<?php  require 'assets/modal/customer-modal.php'; ?>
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