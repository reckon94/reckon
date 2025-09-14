<?php
include "action.php";
$obj->checkLoggedIn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
	<title>Reckon - Pricing List Page</title>

	<!-- Favicon -->
	<link rel="shortcut icon" type="image/x-icon" href="assets/img/r.png">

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

				<!-- Page Header -->
				<div class="row pt-4">
					<div class="col-sm-7 col-auto">
						<h3 class="page-title" style="font-weight:800 ;">Pricing List</h3>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<?php
						if (isset($_GET["update_pricing_list"])) {
							$id = $_GET["ID"];
							$where = array("ID" => $id);
							$row = $obj->select_record("pricing_list", $where);
						?>
							<form action="action.php" method="POST">
								<div class="card">
									<div class="card-body">
										<div class="row">
											<div class="col-md-12">
												<div class="row">
													<div class="col-sm-6">
														<label for="inputsnam" style="font-weight: 800;"><i></i>Service Name</label>
														<input type="text" class="form-control" value="<?php echo $row["ServiceName"]; ?>" name="sname" id="inputsname" placeholder="Service Name" required>
													</div>
													<div class="col-sm-6">
														<label for="inputstime" style="font-weight: 800;"><i></i>Service Time</label>
														<input type="time" class="form-control" value="<?php echo $row["ServiceTime"]; ?>" name="stime" id="inputstime" placeholder="Service Time" required>
													</div>
												</div>
												<div class="row pt-2">
													<div class="col-sm-6">
														<label for="inputprice" style="font-weight: 800;">Price</label>
														<input type="number" class="form-control" value="<?php echo $row["Price"]; ?>" id="inputprice" name="price" placeholder="Price" required>
													</div>
													<div class="col-sm-6">
														<label for="inputdiscount" style="font-weight: 800;">Discount</label>
														<div class="row">
															<div class="col-xs-3 col-sm-6 col-md-6 col-lg-6">
																<div class="form-group">
																	<input type="number" class="form-control" value="<?php echo $row["Discount"]; ?>" id="inputdiscount" name="discount" placeholder="Discount" required>
																</div>
															</div>
															<div class="col-xs-3 col-sm-6 col-md-6 col-lg-6">
																<div class="form-group">
																	<select class="form-control" name="discountvalue" id="value_1">
																		<option value="<?php echo $row["DiscountType"]; ?>"><?php echo $row["DiscountType"]; ?></option>
																		<option value="va">va</option>
																		<option value="%">%</option>
																	</select>
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="row pt-2">
													<div class="col-sm-6">
														<label for="inputtax" style="font-weight: 800;">Tax</label>
														<div class="row">
															<div class="col-xs-3 col-sm-6 col-md-6 col-lg-6">
																<div class="form-group">
																	<input type="number" class="form-control" value="<?php echo $row["Tax"]; ?>" id="inputtax" name="tax" placeholder="Tax" required>
																</div>
															</div>
															<div class="col-xs-3 col-sm-6 col-md-6 col-lg-6">
																<div class="form-group">
																	<select class="form-control" name="taxvalue" id="taxvalue_1">
																		<option value="<?php echo $row["TaxType"]; ?>"><?php echo $row["TaxType"]; ?></option>
																		<option value="va">va</option>
																		<option value="%">%</option>
																	</select>
																</div>
															</div>
														</div>
													</div>
													<div class="col-sm-6">
														<div class="form-group">
															<input type="hidden" id="inpuidl3" class="form-group" value="<?php echo $row["ID"]; ?>" name="id">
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
											<button class="btn bg-primary btn-block btn-lg login-btn" style="color: #fff;" type="submit" name="update_pricing_list"> Update </button>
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
											<div class="col-md-12">
												<div class="row">
													<div class="col-sm-6">
														<label for="inputsnam" style="font-weight: 800;"><i></i>Service Name</label>
														<input type="text" class="form-control" name="sname" id="inputsname" placeholder="Service Name" required>
													</div>
													<div class="col-sm-6">
														<label for="inputstime" style="font-weight: 800;"><i></i>Service Time</label>
														<input type="time" class="form-control" name="stime" id="inputstime" placeholder="Service Time" required>
													</div>
												</div>
												<div class="row pt-2">
													<div class="col-sm-6">
														<label for="inputprice" style="font-weight: 800;">Price</label>
														<input type="number" class="form-control" id="inputprice" name="price" placeholder="Price" required>
													</div>
													<div class="col-sm-6">
														<label for="inputdiscount" style="font-weight: 800;">Discount</label>
														<div class="row">
															<div class="col-xs-3 col-sm-6 col-md-6 col-lg-6">
																<div class="form-group">
																	<input type="number" class="form-control" id="inputdiscount" name="discount" placeholder="Discount" required>
																</div>
															</div>
															<div class="col-xs-3 col-sm-6 col-md-6 col-lg-6">
																<div class="form-group">
																	<select class="form-control" name="discountvalue" id="value_1">
																		<option value="va">va</option>
																		<option value="%">%</option>
																	</select>
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="row pt-2">
													<div class="col-sm-6">
														<label for="inputtax" style="font-weight: 800;">Tax</label>
														<div class="row">
															<div class="col-xs-3 col-sm-6 col-md-6 col-lg-6">
																<div class="form-group">
																	<input type="number" class="form-control" id="inputtax" name="tax" placeholder="Tax" required>
																</div>
															</div>
															<div class="col-xs-3 col-sm-6 col-md-6 col-lg-6">
																<div class="form-group">
																	<select class="form-control" name="taxvalue" id="taxvalue_1">
																		<option value="va">va</option>
																		<option value="%">%</option>
																	</select>
																</div>
															</div>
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
											<!-- <input type="reset" class="btn btn-light" value="Cancel"></input> -->
											<button class="btn bg-primary btn-block btn-lg login-btn" style="color: #fff;" type="submit" name="add_pricing_list"> Save </button>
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
		<?php  require 'assets/modal/customer-modal.php'; ?>
		<!-- Add Customer Modal-->

	</div>
	<!-- /Main Wrapper -->

	<!-- jQuery -->
	<script src="assets/js/jquery-3.2.1.min.js"></script>

	<!-- Bootstrap Core JS -->
	<script src="assets/js/popper.min.js"></script>
	<script src="assets/js/bootstrap.min.js"></script>

	<!-- DateTimePicker JS -->
	<script src="assets/js/bootstrap-datetimepicker.min.js"></script>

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