<?php
include "action.php";
$obj->checkLoggedIn();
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

	<!-- Fontawesome CSS -->
	<link rel="stylesheet" href="assets/css/font-awesome.min.css">

	<!-- Feathericon CSS -->
	<link rel="stylesheet" href="assets/css/feathericon.min.css">

	<!-- Datatables CSS -->
	<link rel="stylesheet" href="assets/plugins/datatables/datatables.min.css">

	<!-- Jquery-->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.jquery.min.js"></script>

	<!-- Jquery Chosen CSS-->
	<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.min.css"> -->

	<!-- Main CSS -->
	<link rel="stylesheet" href="assets/css/style.css">

	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
	<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
	<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

	<!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" /> -->
	<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.12.2/css/bootstrap-select.min.css"> -->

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
				<div class="page-header">
					<div class="row pt-4">
						<div class="col-sm-7 col-auto">
							<h3 class="page-title" style="font-weight:800 ;">Users</h3>
						</div>
					</div>
				</div>
				<!-- /Page Header -->


				<!--Main Tab-->
				<div class="row">
					<div class="col-sm-12">
						<form action="action.php" method="POST">
							<div class="card">
								<div class="card-body">
									<div class="row">
										<div class="col-sm-7">
											<h3 class="page-title" style="font-weight:800 ;">Users Details</h3>
										</div>
									</div>
									<div class="row mt-4">
										<div class="col-sm-12">
											<div class="">
												<!-- <div class="row justify-content-center">
													<div class="col-sm-6">
														<div class="form-group">
															<label style="font-weight:500 ;">Select Busniess Name</label>
															<select name="busniessidupdate" class="select form-control">
																<?php
																$where = array("BusniessCode" => $_SESSION['User']);
																$row = $obj->select_record("add_busniess_account", $where);
																?>
																<option value="<?php echo $row["BusniessCode"]; ?>"><?php echo $row["BusniessName"], '(' . $row["BusniessCode"] . ')'; ?></option>
																<?php
																$myrow = $obj->fetch_record_all("add_busniess_account");
																foreach ($myrow as $row) {
																?>
																	<option value="<?php echo $row["BusniessCode"]; ?>"><?php echo $row["BusniessName"],  '(' . $row["BusniessCode"] . ')'; ?></option>
																<?php
																}
																?>
															</select>
														</div>
													</div>
												</div> -->
												<div class="row pb-4">
													<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
														<div class="form-inline justify-content-center">
															<!-- <div class="form-group ">
																<h6 style="font-weight:bold ;"> Select Name: </h6>
															</div> -->
															<div class="form-group">
																<label style="font-weight:900;" class="pr-2">Select Busniess Name :</label>
																<select name="busniessidupdate" class="select form-control">
																	<?php
																	$where = array("BusniessCode" => $_SESSION['User']);
																	$row = $obj->select_record("add_busniess_account", $where);
																	?>
																	<option value="<?php echo $row["BusniessCode"]; ?>"><?php echo $row["BusniessName"], '(' . $row["BusniessCode"] . ')'; ?></option>
																	<?php
																	$myrow = $obj->fetch_record_all("add_busniess_account");
																	foreach ($myrow as $row) {
																	?>
																		<option value="<?php echo $row["BusniessCode"]; ?>"><?php echo $row["BusniessName"],  '(' . $row["BusniessCode"] . ')'; ?></option>
																	<?php
																	}
																	?>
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
										<input type="reset" class="btn btn-light" value="Cancel"></input>
										<button class="btn bg-primary btn-block btn-lg login-btn" style="color: #fff;" type="submit" name="update_busniessId"> Update </button>
									</div>
								</div>
							</div>
						</form>
					</div>
				</div>
				<!--Main Tab-->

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

	<script>
		$(document).ready(function() {
			$(".select").select2();
		});
	</script>

	<!-- <script>
            $(document).ready(function()
            {

                $('#category_item').selectpicker();


                load_data('category_data');

                function load_data(type, category_id = '')
                {
                    $.ajax({
                    url:"load_data.php",
                    method:"POST",
                    data:{type:type, category_id:category_id},
                    dataType:"json",
                    success:function(data)
                    {
                        var html = '';
                        for(var count = 0; count < data.length; count++)
                        {
                            html += '<option value="'+data[count].Name+'">'+data[count].Name+'</option>';
                        }
                        if(type == 'category_data')
                        {
                        $('#category_item').html(html);
                        $('#category_item').selectpicker('refresh');
                        }
                    }
                    })
                }

                $(document).on('change', '#category_item', function(){
                    var category_id = $('#category_item').val();
                    load_data('sub_category_data', category_id);
                });
                
            });
        </script> -->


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