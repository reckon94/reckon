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
	<title>Reckon - Trail-Request List Page</title>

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
				<!-- Header End-->

				<!-- Page Header -->
				<!-- <div class="page-header">
					<div class="row pt-1">
						<div class="col-sm-7 col-auto">
							<h3 class="page-title" style="font-weight:800 ;">Admin</h3>
						</div>
					</div>
				</div> -->
				<!-- /Page Header -->


				<!--User Tabs-->
				<div class="row">
					<div class="col-md-12 col-xs-6">
						<div class="card" style="box-shadow: 10px 10px 5px lightblue;">
							<div class="card-body">
								<div class="row">
									<div class="col-sm-7 col-auto">
										<h3 class="page-title" style="font-weight:800 ;">Trail Request</h3>
									</div>
								</div>
								<div class="row">
									<div class="col-md-12">
										<div class="row pt-2">
											<div class="col-sm-12">
												<div class="table-responsive">
													<table id="example" class="datatable table table-hover table-center mb-0">
														<thead>
															<tr>
																<th>ID</th>
																<th>Name</th>
																<th>BusniessName</th>
																<th>Phone</th>
																<th>Email</th>
																<th>City</th>
																<th>Type</th>
																<th>RequestDate</th>
																<th>Action</th>
															</tr>
														</thead>
														<tbody>
															<?php
															$myrow = $obj->fetch_trail_record("request_a_demo");
															foreach ($myrow as $row) {
																$requestDate = date("d/M/Y, H:i:s", strtotime(($row["requesttime"])));
																$where = array("BusniessCode" => $row["ID"]);
																$busniessRecord = $obj->select_record("add_busniess_account", $where);
															?>
																<tr>
																	<!-- <td>
																		<div class=status-toggle>
																			<input type=checkbox id=<?php echo $row["ID"]; ?> class=check checked>
																			<label for=<?php echo $row["ID"]; ?> class=checktoggle>checkbox</label>
																		</div>
																	</td> -->
																	<td><?php echo $row["ID"]; ?></td>
																	<td><?php echo $row["Name"]; ?></td>
																	<td><?php echo $row["BusniessName"]; ?></td>
																	<td><?php echo $row["Phone"]; ?></td>
																	<td><?php echo $row["Email"]; ?></td>
																	<td><?php echo $row["City"]; ?></td>
																	<td><?php echo $row["SoftwareTypes"]; ?></td>
																	<td><?php echo $requestDate; ?></td>

																	<?php
																	if ($row["ID"] != $busniessRecord["BusniessCode"]) {
																	?>
																		<td>
																		<?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("Admin - Trail Request", "Create") == true) { ?>
																			<a href="add-busniess-account.php?update_request=1&ID=<?php echo $row["ID"]; ?>" type=submit class="unbind btn bg-primary" ; style="color:#fff;" id="">Create Account</a>
																		<?php } ?>
																		</td>
																	<?php } ?>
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
				<!--User Tabs-->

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

	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/1.9.1/jquery.js"></script>

	<script>
		$(".bind").click(function() {
			$(this).attr("disabled", "disabled");
			$(".unbind").removeAttr("disabled");
		});
		$(".unbind").click(function() {
			$(this).attr("disabled", "disabled");
			$("#.bind").remove("disabled");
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