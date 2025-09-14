<?php
include "action.php";
$obj->checkLoggedIn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
	<title>Reckon - Invoice Page</title>

	<!-- Favicon -->
	<link rel="shortcut icon" type="image/r" href="assets/img/r.png">

	<!-- Boxicons CDN Link -->
	<link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
	<!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" crossorigin="anonymous"> -->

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
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.min.css">

	<!-- Select Jquery-->
	<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js" crossorigin="anonymous"></script> -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
	<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
	<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

	<!-- Main CSS -->
	<link rel="stylesheet" href="assets/css/style.css">

	<!-- Bootstrap Select 2-->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.12.2/css/bootstrap-select.min.css">

	<style>
		.form-row {
			margin-top: 10px;
		}
	</style>

	<!-- Include Style -->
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
				<div>
					<!-- Page Header -->
					<!-- <div class="page-header">
						<div class="row pt-1">
							<div class="col-sm-7 col-auto">
								<h3 class="page-title" style="font-weight:800 ;">Users Invoice </h3>
							</div>
						</div>
					</div> -->
					<!-- /Page Header -->


					<!--Main Tab-->
					<div class="row">
						<div class="col-sm-12">
							<?php if (isset($_GET["update_invoice_list"])) {
								$invoicevalue = $obj->select_invoice_record($_GET["ID"]);
								$invoiceItems = $obj->select_invoice_item($_GET['ID']);
								//
								$where = array("payment_invoice_id" => $_GET["ID"]);
								$invoicepayment = $obj->select_invoice_payment("invoice_payment", $where);
								//0
								$wheredata = array("add_payment_invoice_id" => $_GET["ID"] . '_0');
								$invoicepayment1 = $obj->select_invoice_payment("invoice_payment", $wheredata);
								//1
								$wheredata2 = array("add_payment_invoice_id" => $_GET["ID"] . '_1');
								$invoicepayment2 = $obj->select_invoice_payment("invoice_payment", $wheredata2);
								//2
								$wheredata3 = array("add_payment_invoice_id" => $_GET["ID"] . '_2');
								$invoicepayment3 = $obj->select_invoice_payment("invoice_payment", $wheredata3);
							?>
								<form action="action.php" method="POST">
									<div class="card">
										<div class="card-body">
											<div class="row pb-2">
												<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
													<div class="form-inline">
														<div class="form-group pr-2">
															<h6 style="font-weight:bold ;"> Select Name: </h6>
														</div>
														<div class="form-group">
															<select name="Customer_Name" class="select form-control">
																<option value="<?php echo $invoicevalue["service_receiver_name"]; ?>"><?php echo $invoicevalue["service_receiver_name"]; ?></option>
															</select>
														</div>
													</div>
												</div>
											</div>
											<div class="row">
												<div class="table-responsive">
													<table class="table table-bordered table-hover table-center mb-0" id="invoiceItem">
														<tr>
															<th width="2%"><input id="checkAll" class="ml-1" type="checkbox"></th>
															<th width="5%">Sr No.</th>
															<th width="15%">Service Name</th>
															<th width="12%">Price</th>
															<th width="12%">Quantity</th>
															<th width="12%">Amount</th>
															<th width="15%">Discount</th>
															<th width="15%">Tax</th>
															<th width="12%">Total</th>
														</tr>
														<?php
														$count = 0;
														foreach ($invoiceItems as $invoiceItem) {
															$count++;
														?>
															<tr>
																<td><input class="itemRow" value="<?php echo $count; ?>" type="checkbox" disabled readonly></td>
																<td><input type="text" name="serviceNo[]" value="<?php echo $invoiceItem["service_no"]; ?>" id="productCode_<?php echo $count; ?>" class="form-control" autocomplete="off"></td>
																<td><input type="text" name="serviceName[]" value="<?php echo $invoiceItem["service_name"]; ?>" id="userid_<?php echo $count; ?>" class="form-control" autocomplete="off"></td>
																<td><input type="number" name="price[]" value="<?php echo $invoiceItem["service_price"]; ?>" id="price_<?php echo $count; ?>" class="form-control price" autocomplete="off"></td>
																<td><input type="number" name="quantity[]" value="<?php echo $invoiceItem["service_quantity"]; ?>" id="quantity_<?php echo $count; ?>" class="form-control quantity" autocomplete="off"></td>
																<td><input type="number" name="total[]" value="<?php echo $invoiceItem["service_final_amount"]; ?>" id="total_<?php echo $count; ?>" class="form-control total" autocomplete="off" readonly></td>
																<td>
																	<div class="form-inline">
																		<div class="form-group">
																			<input type="number" name="discount[]" style=" width: 70px;" value="<?php echo $invoiceItem["service_discount"]; ?>" id="discount_<?php echo $count; ?>" class="form-control discount" autocomplete="off">
																		</div>
																		<div class="form-group">
																			<select name="discountvalue[]" class="form-control" style="width: 70px;  margin-left: 5px;" id="value_<?php echo $count; ?>">
																				<option value="<?php echo $invoiceItem["service_discount_type"]; ?>"><?php echo $invoiceItem["service_discount_type"]; ?></option>
																				<option value="va">va</option>
																				<option value="%">%</option>
																			</select>
																		</div>
																	</div>
																</td>
																<td>
																	<div class="form-inline">
																		<div class="form-group">
																			<input type="number" name="tax[]" value="<?php echo $invoiceItem["service_tax"]; ?>" style=" width: 70px;" id="tax_<?php echo $count; ?>" class="form-control tax" autocomplete="off">
																		</div>
																		<div class="form-group">
																			<select name="taxvalue[]" class="form-control" style="width: 70px;  margin-left: 5px;" id="taxvalue_<?php echo $count; ?>">
																				<option value="<?php echo $invoiceItem["service_tax_type"]; ?>"><?php echo $invoiceItem["service_tax_type"]; ?></option>
																				<!-- <option value="%">%</option> -->
																			</select>
																		</div>
																	</div>
																</td>
																<td><input type="number" name="netAmount[]" value="<?php echo $invoiceItem["service_amount_after_tax"]; ?>" id="netAmount_<?php echo $count; ?>" class="form-control netAmount" autocomplete="off" readonly></td>
															</tr>
														<?php } ?>
													</table>
												</div>
											</div>
											<div class="row pt-2">
												<div class="">
													<div class="btn-group" role="group">
														<input type="button" class="btn btn-light delete" id="removeRows" value="- Delete"></input>
														<button class="btn bg-primary btn-block" id="addRows" style="color: #fff;" type="button"> + Add More </button>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-lg-8 col-md-7 col-sm-6"></div>
										<div class="col-lg-4 col-md-5 col-sm-6">
											<div class="input-group mb-3">
												<div class="input-group-prepend">
													<label class="input-group-text bg-primary justify-content-center" id="basic-addon1" style="width:120px; color:#fff;">Sub-Total:</label>
													<!-- <span class="input-group-text currency" id="basic-addon1">$</span> -->
												</div>
												<input value="<?php echo $invoicevalue["service_total_before_tax"]; ?>" type="number" class="form-control" name="subTotal" id="subTotal" placeholder="Subtotal" readonly>
											</div>


											<div class="input-group mb-3">
												<div class="input-group-prepend">
													<span class="input-group-text currency bg-primary justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Total-Discount:</span>
												</div>
												<input value="<?php echo $invoicevalue["service_total_discount"]; ?>" type="float" class="form-control" name="totalDiscountAfter" id="totaDiscountAfter" placeholder="Total Discount Amount" readonly>
											</div>


											<div class="input-group mb-3">
												<div class="input-group-prepend">
													<span class="input-group-text currency bg-primary justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Total-Tax:</span>
												</div>
												<input value="<?php echo $invoicevalue["service_total_tax"]; ?>" type="float" class="form-control" name="totalTaxAmountAfter" id="totalTaxAmountAfter" placeholder="Total Tax Amount" readonly>
											</div>

											<div class="input-group mb-3">
												<div class="input-group-prepend">
													<span class="input-group-text bg-primary justify-content-center" style="width:120px; color:#fff">Grand-Total:</span>
												</div>
												<input input value="<?php echo $invoicevalue["service_total_after_tax"]; ?>" type="float" class="form-control" name="totalAftertax" id="totalAftertax" placeholder="Grand Total" readonly>
											</div>
										</div>
									</div>


									<?php $sql = "SELECT count(payment_invoice_id) FROM invoice_payment
            						WHERE payment_invoice_id =" . $_GET["ID"];
									$query = mysqli_query($obj->conn, $sql);
									while ($rowpaymentcount = mysqli_fetch_assoc($query)) {
									?>

										<div class="row">
											<div class="col-lg-4 col-md-4 col-sm-6"></div>
											<div class="col-lg-8 col-md-8 col-sm-6">
												<div>
													<div class="row" style="display:flex;">
														<div class="col-lg-6 col-md-6 col-sm-12">
															<div id="NewPaymentDate" class="input-group mb-3">
																<div class="input-group-prepend">
																	<span class="input-group-text currency bg-dark justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Date:</span>
																</div>
																<input type="" value="<?php echo $invoicevalue["service_date"]; ?>" class="form-control" name="oldpaymentdate" id="oldpaymentdate">
															</div>
														</div>
														<div class="col-lg-6 col-md-6 col-sm-12">
															<div class="input-group mb-3">
																<div class="input-group-prepend">
																	<span class="input-group-text currency bg-success justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Payment:</span>
																</div>
																<input value="<?php echo $invoicepayment1["invoice_amount_paid"]; ?>" type="number" class="form-control" name="amountPaid" id="amountPaid" placeholder="Payment">
																<?php if ($rowpaymentcount['count(payment_invoice_id)'] == 1) { ?>
																	<span><button type="button" name="answer" id="newpaymentbutton" value="Show Div" onclick="showDiv()" class="btn bg-success collapsible" style="color:#fff" data-toggle="tooltip" data-placement="top" title="Click on Button to open payment feilds"><i class="fa fa-plus"></i></button></span>
																<?php } ?>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>

										<!-- New Payment Fields 1-->
										<div class="row">
											<div class="col-lg-4 col-md-4 col-sm-6"></div>
											<div class="col-lg-8 col-md-8 col-sm-6">
												<div id="NewPaymentDiv" style="display:none;">
													<?php if ($rowpaymentcount['count(payment_invoice_id)'] == 1) { ?>
														<div class="row" style="display:flex;">
															<div class="col-lg-6 col-md-6 col-sm-12">
																<div id="NewPaymentDate" class="input-group mb-3">
																	<div class="input-group-prepend">
																		<span class="input-group-text currency bg-dark justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Date:</span>
																	</div>
																	<input type="datetime" value="<?php date_default_timezone_set("Asia/Karachi"); ?><?= date('Y-m-d h:i:s') ?>" class="form-control" name="newpaymentdate" id="newpaymentdate">
																</div>
															</div>
															<div class="col-lg-6 col-md-6 col-sm-12">
																<div class="input-group mb-3">
																	<div class="input-group-prepend">
																		<span class="input-group-text currency bg-success justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Payment:</span>
																	</div>
																	<input type="hidden" value="<?php echo $rowpaymentcount['count(payment_invoice_id)']; ?>" name="newpaymentcount1">
																	<input type="number" value="0" class="form-control" name="newpayment" id="newpayment" placeholder="Payment">
																</div>
															</div>
														</div>
													<?php } ?>
												</div>

												<?php if ($rowpaymentcount['count(payment_invoice_id)'] == 2 || $rowpaymentcount['count(payment_invoice_id)'] == 3) { ?>
													<div>
														<div class="row" style="display:flex;">
															<div class="col-lg-6 col-md-6 col-sm-12">
																<div id="NewPaymentDate" class="input-group mb-3">
																	<div class="input-group-prepend">
																		<span class="input-group-text currency bg-dark justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Date:</span>
																	</div>
																	<input type="datetime" value="<?php echo $invoicepayment2["invoice_created_date"]; ?>" class="form-control" name="newpaymentdate" id="newpaymentdate">
																</div>
															</div>
															<div class="col-lg-6 col-md-6 col-sm-12">
																<div class="input-group mb-3">
																	<div class="input-group-prepend">
																		<span class="input-group-text currency bg-success justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Payment:</span>
																	</div>
																	<input type="hidden" value="<?php echo $rowpaymentcount['count(payment_invoice_id)']; ?>" name="newpaymentcount2">
																	<input type="number" class="form-control" value="<?php echo $invoicepayment2["invoice_amount_paid"]; ?>" name="newpayment" id="newpayment" placeholder="Payment">
																	<?php if ($rowpaymentcount['count(payment_invoice_id)'] == 2) { ?>
																		<span><button type="button" name="answer" id="newpaymentbutton2" value="Show Div" onclick="showDiv2()" class="btn bg-success" style="color:#fff" data-toggle="tooltip" data-placement="top" title="Click on Button to open payment feilds"><i class="fa fa-plus"></i></button></span>
																	<?php } ?>
																</div>
															</div>
														</div>
													</div>
												<?php } ?>
											</div>
										</div>


										<!-- New Payment Fields 2-->
										<div class="row">
											<div class="col-lg-4 col-md-4 col-sm-6"></div>
											<div class="col-lg-8 col-md-8 col-sm-6">
												<div id="NewPaymentDiv2" style="display:none;">
													<?php if ($rowpaymentcount['count(payment_invoice_id)'] == 2) { ?>
														<div class="row" style="display:flex;">
															<div class="col-lg-6 col-md-6 col-sm-12">
																<div id="NewPaymentDate" class="input-group mb-3">
																	<div class="input-group-prepend">
																		<span class="input-group-text currency bg-dark justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Date:</span>
																	</div>
																	<input type="datetime" value="<?php date_default_timezone_set("Asia/Karachi"); ?><?= date('Y-m-d h:i:s A') ?>" class="form-control" name="newpaymentdate2" id="newpaymentdate2">
																</div>
															</div>
															<div class="col-lg-6 col-md-6 col-sm-12">
																<div class="input-group mb-3">
																	<div class="input-group-prepend">
																		<span class="input-group-text currency bg-success justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Payment:</span>
																	</div>
																	<input type="hidden" value="<?php echo $rowpaymentcount['count(payment_invoice_id)']; ?>" name="newpaymentcount1">
																	<input type="number" class="form-control" name="newpayment2" id="newpayment2" placeholder="Payment">
																</div>
															</div>
														</div>
													<?php } ?>
												</div>

												<?php if ($rowpaymentcount['count(payment_invoice_id)'] == 3) { ?>
													<div>
														<div class="row" style="display:flex;">
															<div class="col-lg-6 col-md-6 col-sm-12">
																<div id="NewPaymentDate" class="input-group mb-3">
																	<div class="input-group-prepend">
																		<span class="input-group-text currency bg-dark justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Date:</span>
																	</div>
																	<input type="datetime" value="<?php echo $invoicepayment3["invoice_created_date"]; ?>" class="form-control" name="newpaymentdate" id="newpaymentdate">
																</div>
															</div>
															<div class="col-lg-6 col-md-6 col-sm-12">
																<div class="input-group mb-3">
																	<div class="input-group-prepend">
																		<span class="input-group-text currency bg-success justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Payment:</span>
																	</div>
																	<input type="hidden" value="<?php echo $rowpaymentcount['count(payment_invoice_id)']; ?>" name="newpaymentcount2">
																	<input type="number" class="form-control" value="<?php echo $invoicepayment3["invoice_amount_paid"]; ?>" name="newpayment" id="newpayment" placeholder="Payment">
																</div>
															</div>
														</div>
													</div>
												<?php } ?>
											</div>
										</div>
									<?php } ?>

									<!--AmountDue & Balanced-->
									<div class="row">
										<div class="col-lg-8 col-md-7 col-sm-6"></div>
										<div class="col-lg-4 col-md-5 col-sm-6">
											<div class="input-group mb-3">
												<div class="input-group-prepend">
													<span class="input-group-text currency bg-danger justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Amount Due:</span>
												</div>
												<input value="<?php echo $invoicevalue["service_total_amount_due"]; ?>" type="float" class="form-control" name="amountDue" id="amountDue" placeholder="Amount Due">
											</div>

											<div class="input-group mb-3">
												<div class="input-group-prepend">
													<span class="input-group-text currency bg-danger justify-content-center" style="width:120px;color:#fff" id="basic-addon1">Balance:</span>
												</div>
												<input value="<?php echo $invoicevalue["service_total_balance_amount"]; ?>" type="float" class="form-control" name="balanced" id="balanced" placeholder="Balance">
											</div>
										</div>
									</div>

									<!--Add Or Create Invoice-->
									<div class="row">
										<div class="col-sm-12 text-right mb-4">
											<div class="btn-group">
												<input type="hidden" value="<?php echo $invoicevalue['invoice_id']; ?>" class="form-control" name="updateinvoiceId" id="invoiceId">
												<button class="btn bg-primary" id="create_invoice" style="color: #fff;" name="update_invoice" type="submit"> Update </button>
												<!-- <a href="invoice-list.php" onclick="window.open('action.php'); return true;" class="btn bg-primary" id="create_invoice" style="color: #fff;"  name="create_invoice" type="submit">save & Create Invoice</a>  -->
											</div>
										</div>
									</div>
									<!--Add Or Create Invoice-->
								</form>

								<!-- Amount Refund Section -->
							<?php } else if (isset($_GET["refund_invoice_list"])) {
								$invoicevalue = $obj->select_invoice_record($_GET["Id"]);
								$invoiceItems = $obj->select_invoice_item($_GET['Id']);
								//
								$where = array("payment_invoice_id" => $_GET["Id"]);
								$invoicepayment = $obj->select_invoice_payment("invoice_payment", $where);
								//0
								$wheredata = array("add_payment_invoice_id" => $_GET["Id"] . '_0');
								$invoicepayment1 = $obj->select_invoice_payment("invoice_payment", $wheredata);
								//1
								$wheredata2 = array("add_payment_invoice_id" => $_GET["Id"] . '_1');
								$invoicepayment2 = $obj->select_invoice_payment("invoice_payment", $wheredata2);
								//2
								$wheredata3 = array("add_payment_invoice_id" => $_GET["Id"] . '_2');
								$invoicepayment3 = $obj->select_invoice_payment("invoice_payment", $wheredata3);
							?>
								<form action="action.php" method="POST">
									<div class="card">
										<div class="card-body">
											<div class="row pb-2">
												<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
													<div class="form-inline">
														<div class="form-group pr-2">
															<h6 style="font-weight:bold ;"> Select Name: </h6>
														</div>
														<div class="form-group">
															<select name="Customer_Name" class="select form-control">
																<option value="<?php echo $invoicevalue["service_receiver_name"]; ?>"><?php echo $invoicevalue["service_receiver_name"]; ?></option>
															</select>
														</div>
													</div>
												</div>
											</div>
											<div class="row">
												<div class="table-responsive">
													<table class="table table-bordered table-hover table-center mb-0" id="invoiceItem">
														<tr>
															<th width="2%"><input id="checkAll" class="ml-1" type="checkbox"></th>
															<th width="5%">Sr No.</th>
															<th width="13%">Service Name</th>
															<th width="10%">Price</th>
															<th width="8%">Quantity</th>
															<th width="10%">Amount</th>
															<th width="15%">Discount</th>
															<th width="15%">Tax</th>
															<th width="9%">Total</th>
															<th width="8%">Refund</th>
														</tr>
														<?php
														$count = 0;
														foreach ($invoiceItems as $invoiceItem) {
															$count++;
														?>
															<tr>
																<td><input class="itemRow" value="<?php echo $count; ?>" type="checkbox" disabled readonly></td>
																<td><input type="text" name="serviceNo[]" value="<?php echo $invoiceItem["service_no"]; ?>" id="productCode_<?php echo $count; ?>" class="form-control" autocomplete="off"></td>
																<td><input type="text" name="serviceName[]" value="<?php echo $invoiceItem["service_name"]; ?>" id="userid_<?php echo $count; ?>" class="form-control" autocomplete="off"></td>
																<td><input type="number" name="price[]" value="<?php echo $invoiceItem["service_price"]; ?>" id="price_<?php echo $count; ?>" class="form-control price" autocomplete="off"></td>
																<td><input type="number" name="quantity[]" value="<?php echo $invoiceItem["service_quantity"]; ?>" id="quantity_<?php echo $count; ?>" class="form-control quantity" autocomplete="off"></td>
																<td><input type="number" name="total[]" value="<?php echo $invoiceItem["service_final_amount"]; ?>" id="total_<?php echo $count; ?>" class="form-control total" autocomplete="off" readonly></td>
																<td>
																	<div class="form-inline">
																		<div class="form-group">
																			<input type="number" name="discount[]" style=" width: 80px; margin-left: 7px;" value="<?php echo $invoiceItem["service_discount"]; ?>" id="discount_<?php echo $count; ?>" class="form-control discount" autocomplete="off">
																		</div>
																		<div class="form-group">
																			<select name="discountvalue[]" class="form-control" style="width: 80px;  margin-left: 5px;" id="value_<?php echo $count; ?>">
																				<option value="<?php echo $invoiceItem["service_discount_type"]; ?>"><?php echo $invoiceItem["service_discount_type"]; ?></option>
																				<option value="va">va</option>
																				<option value="%">%</option>
																			</select>
																		</div>
																	</div>
																</td>
																<td>
																	<div class="form-inline">
																		<div class="form-group">
																			<input type="number" name="tax[]" value="<?php echo $invoiceItem["service_tax"]; ?>" style=" width: 80px; margin-left: 7px;" id="tax_<?php echo $count; ?>" class="form-control tax" autocomplete="off">
																		</div>
																		<div class="form-group">
																			<select name="taxvalue[]" class="form-control" style="width: 80px;  margin-left: 5px;" id="taxvalue_<?php echo $count; ?>">
																				<option value="<?php echo $invoiceItem["service_tax_type"]; ?>"><?php echo $invoiceItem["service_tax_type"]; ?></option>
																				<!-- <option value="%">%</option> -->
																			</select>
																		</div>
																	</div>
																</td>
																<td><input type="number" name="netAmount[]" value="<?php echo $invoiceItem["service_amount_after_tax"]; ?>" id="netAmount_<?php echo $count; ?>" class="form-control netAmount" autocomplete="off" readonly></td>
																<td>
																	<input type="number" value="<?php echo $invoiceItem["refund_quantity"]; ?>" min="1" max="<?php echo $invoiceItem["service_quantity"]; ?>" name="refundAmount[]" id="refundAmount_<?php echo $count; ?>" class="form-control refundAmount" autocomplete="off">
																	<input type="hidden" value="" name="refundAmountTotal[]" id="refundAmountTotal_<?php echo $count; ?>" class="form-control refundAmountTotal" autocomplete="off">
																	<!-- <div class="form-inline">
																		<div class="form-group">
																			<button type="button" name="refund" style=" width: 66px; color:#fff" id="refundButton_<?php echo $count; ?>" value="Show Div" onclick="showRefundDiv()" class="btn bg-primary form-control">Refund</button>
																		</div>
																		<div class="form-group">
																			<div style="display: none;" id="refundPaymentDiv"><input type="number" style="width: 68px; margin-left: 7px;" min="1" max="<?php echo $invoiceItem["service_quantity"]; ?>" name="refundAmount[]" id="refundAmount_<?php echo $count; ?>" class="form-control refundAmount" autocomplete="off"></div>
																		</div>
																	</div> -->
																</td>
															</tr>
														<?php } ?>
													</table>
												</div>
											</div>
											<div class="row pt-2">
												<div class="">
													<div class="btn-group" role="group">
														<input type="button" class="btn btn-light delete" id="removeRows" value="- Delete"></input>
														<button class="btn bg-primary btn-block" id="addRows" style="color: #fff;" type="button"> + Add More </button>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-lg-8 col-md-7 col-sm-6"></div>
										<div class="col-lg-4 col-md-5 col-sm-6">
											<div class="input-group mb-3">
												<div class="input-group-prepend">
													<label class="input-group-text bg-primary justify-content-center" id="basic-addon1" style="width:120px; color:#fff;">Sub-Total:</label>
													<!-- <span class="input-group-text currency" id="basic-addon1">$</span> -->
												</div>
												<input value="<?php echo $invoicevalue["service_total_before_tax"]; ?>" type="number" class="form-control" name="subTotal" id="subTotal" placeholder="Subtotal" readonly>
											</div>


											<div class="input-group mb-3">
												<div class="input-group-prepend">
													<span class="input-group-text currency bg-primary justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Total-Discount:</span>
												</div>
												<input value="<?php echo $invoicevalue["service_total_discount"]; ?>" type="float" class="form-control" name="totalDiscountAfter" id="totaDiscountAfter" placeholder="Total Discount Amount" readonly>
											</div>


											<div class="input-group mb-3">
												<div class="input-group-prepend">
													<span class="input-group-text currency bg-primary justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Total-Tax:</span>
												</div>
												<input value="<?php echo $invoicevalue["service_total_tax"]; ?>" type="float" class="form-control" name="totalTaxAmountAfter" id="totalTaxAmountAfter" placeholder="Total Tax Amount" readonly>
											</div>

											<div class="input-group mb-3">
												<div class="input-group-prepend">
													<span class="input-group-text bg-primary justify-content-center" style="width:120px; color:#fff">Grand-Total:</span>
												</div>
												<input input value="<?php echo $invoicevalue["service_total_after_tax"]; ?>" type="float" class="form-control" name="totalAftertax" id="totalAftertax" placeholder="Grand Total" readonly>
											</div>
										</div>
									</div>


									<?php $sql = "SELECT count(payment_invoice_id) FROM invoice_payment
            						WHERE payment_invoice_id =" . $_GET["Id"];
									$query = mysqli_query($obj->conn, $sql);
									while ($rowpaymentcount = mysqli_fetch_assoc($query)) {
									?>

										<div class="row">
											<div class="col-lg-4 col-md-4 col-sm-6"></div>
											<div class="col-lg-8 col-md-8 col-sm-6">
												<div>
													<div class="row" style="display:flex;">
														<div class="col-lg-6 col-md-6 col-sm-12">
															<div id="NewPaymentDate" class="input-group mb-3">
																<div class="input-group-prepend">
																	<span class="input-group-text currency bg-dark justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Date:</span>
																</div>
																<input type="" value="<?php echo $invoicevalue["service_date"]; ?>" class="form-control" name="oldpaymentdate" id="oldpaymentdate">
															</div>
														</div>
														<div class="col-lg-6 col-md-6 col-sm-12">
															<div class="input-group mb-3">
																<div class="input-group-prepend">
																	<span class="input-group-text currency bg-success justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Payment:</span>
																</div>
																<input value="<?php echo $invoicepayment1["invoice_amount_paid"]; ?>" type="number" class="form-control" name="amountPaid" id="amountPaid" placeholder="Payment">
																<?php if ($rowpaymentcount['count(payment_invoice_id)'] == 1) { ?>
																	<span><button type="button" name="answer" id="newpaymentbutton" value="Show Div" onclick="showDiv()" class="btn bg-success collapsible" style="color:#fff" data-toggle="tooltip" data-placement="top" title="Click on Button to open payment feilds"><i class="fa fa-plus"></i></button></span>
																<?php } ?>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>

										<!-- New Payment Fields 1-->
										<div class="row">
											<div class="col-lg-4 col-md-4 col-sm-6"></div>
											<div class="col-lg-8 col-md-8 col-sm-6">
												<div id="NewPaymentDiv" style="display:none;">
													<?php if ($rowpaymentcount['count(payment_invoice_id)'] == 1) { ?>
														<div class="row" style="display:flex;">
															<div class="col-lg-6 col-md-6 col-sm-12">
																<div id="NewPaymentDate" class="input-group mb-3">
																	<div class="input-group-prepend">
																		<span class="input-group-text currency bg-dark justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Date:</span>
																	</div>
																	<input type="datetime-local" class="form-control" name="newpaymentdate" id="newpaymentdate">
																</div>
															</div>
															<div class="col-lg-6 col-md-6 col-sm-12">
																<div class="input-group mb-3">
																	<div class="input-group-prepend">
																		<span class="input-group-text currency bg-success justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Payment:</span>
																	</div>
																	<input type="hidden" value="<?php echo $rowpaymentcount['count(payment_invoice_id)']; ?>" name="newpaymentcount1">
																	<input type="number" class="form-control" name="newpayment" id="newpayment" placeholder="Payment">
																</div>
															</div>
														</div>
													<?php } ?>
												</div>

												<?php if ($rowpaymentcount['count(payment_invoice_id)'] == 2 || $rowpaymentcount['count(payment_invoice_id)'] == 3) { ?>
													<div>
														<div class="row" style="display:flex;">
															<div class="col-lg-6 col-md-6 col-sm-12">
																<div id="NewPaymentDate" class="input-group mb-3">
																	<div class="input-group-prepend">
																		<span class="input-group-text currency bg-dark justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Date:</span>
																	</div>
																	<input type="datetime-local" value="<?php echo $invoicepayment2["invoice_created_date"]; ?>" class="form-control" name="newpaymentdate" id="newpaymentdate">
																</div>
															</div>
															<div class="col-lg-6 col-md-6 col-sm-12">
																<div class="input-group mb-3">
																	<div class="input-group-prepend">
																		<span class="input-group-text currency bg-success justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Payment:</span>
																	</div>
																	<input type="hidden" value="<?php echo $rowpaymentcount['count(payment_invoice_id)']; ?>" name="newpaymentcount2">
																	<input type="number" class="form-control" value="<?php echo $invoicepayment2["invoice_amount_paid"]; ?>" name="newpayment" id="newpayment" placeholder="Payment">
																	<?php if ($rowpaymentcount['count(payment_invoice_id)'] == 2) { ?>
																		<span><button type="button" name="answer" id="newpaymentbutton2" value="Show Div" onclick="showDiv2()" class="btn bg-success" style="color:#fff" data-toggle="tooltip" data-placement="top" title="Click on Button to open payment feilds"><i class="fa fa-plus"></i></button></span>
																	<?php } ?>
																</div>
															</div>
														</div>
													</div>
												<?php } ?>
											</div>
										</div>


										<!-- New Payment Fields 2-->
										<div class="row">
											<div class="col-lg-4 col-md-4 col-sm-6"></div>
											<div class="col-lg-8 col-md-8 col-sm-6">
												<div id="NewPaymentDiv2" style="display:none;">
													<?php if ($rowpaymentcount['count(payment_invoice_id)'] == 2) { ?>
														<div class="row" style="display:flex;">
															<div class="col-lg-6 col-md-6 col-sm-12">
																<div id="NewPaymentDate" class="input-group mb-3">
																	<div class="input-group-prepend">
																		<span class="input-group-text currency bg-dark justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Date:</span>
																	</div>
																	<input type="datetime-local" class="form-control" name="newpaymentdate2" id="newpaymentdate2">
																</div>
															</div>
															<div class="col-lg-6 col-md-6 col-sm-12">
																<div class="input-group mb-3">
																	<div class="input-group-prepend">
																		<span class="input-group-text currency bg-success justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Payment:</span>
																	</div>
																	<input type="hidden" value="<?php echo $rowpaymentcount['count(payment_invoice_id)']; ?>" name="newpaymentcount1">
																	<input type="number" class="form-control" name="newpayment2" id="newpayment2" placeholder="Payment">
																</div>
															</div>
														</div>
													<?php } ?>
												</div>

												<?php if ($rowpaymentcount['count(payment_invoice_id)'] == 3) { ?>
													<div>
														<div class="row" style="display:flex;">
															<div class="col-lg-6 col-md-6 col-sm-12">
																<div id="NewPaymentDate" class="input-group mb-3">
																	<div class="input-group-prepend">
																		<span class="input-group-text currency bg-dark justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Date:</span>
																	</div>
																	<input type="datetime-local" value="<?php echo $invoicepayment3["invoice_created_date"]; ?>" class="form-control" name="newpaymentdate" id="newpaymentdate">
																</div>
															</div>
															<div class="col-lg-6 col-md-6 col-sm-12">
																<div class="input-group mb-3">
																	<div class="input-group-prepend">
																		<span class="input-group-text currency bg-success justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Payment:</span>
																	</div>
																	<input type="hidden" value="<?php echo $rowpaymentcount['count(payment_invoice_id)']; ?>" name="newpaymentcount2">
																	<input type="number" class="form-control" value="<?php echo $invoicepayment3["invoice_amount_paid"]; ?>" name="newpayment" id="newpayment" placeholder="Payment">
																</div>
															</div>
														</div>
													</div>
												<?php } ?>
											</div>
										</div>
									<?php } ?>

									<!--AmountDue & Balanced-->
									<div class="row">
										<div class="col-lg-8 col-md-7 col-sm-6"></div>
										<div class="col-lg-4 col-md-5 col-sm-6">
											<div class="input-group mb-3">
												<div class="input-group-prepend">
													<span class="input-group-text currency bg-danger justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Amount Due:</span>
												</div>
												<input value="<?php echo $invoicevalue["service_total_amount_due"]; ?>" type="float" class="form-control" name="amountDue" id="amountDue" placeholder="Amount Due">
											</div>

											<div class="input-group mb-3">
												<div class="input-group-prepend">
													<span class="input-group-text currency bg-danger justify-content-center" style="width:120px;color:#fff" id="basic-addon1">Balance:</span>
												</div>
												<input value="<?php echo $invoicevalue["service_total_balance_amount"]; ?>" type="float" class="form-control" name="balanced" id="balanced" placeholder="Balance">
											</div>
										</div>
									</div>

									<!--Refund Amount Feilds-->
									<div class="row">
										<div class="col-lg-4 col-md-4 col-sm-6"></div>
										<div class="col-lg-8 col-md-8 col-sm-6">
											<div class="row" style="display:flex;">
												<div class="col-lg-6 col-md-6 col-sm-12">
													<div id="RefundPaymentDate" class="input-group mb-3">
														<div class="input-group-prepend">
															<span class="input-group-text currency bg-dark justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Date:</span>
														</div>
														<input type="datetime-local" value="<?php echo $invoicevalue["refund_amount_date"]; ?>" class="form-control" name="refundpaymentdate" id="refundpaymentdate">
													</div>
												</div>
												<div class="col-lg-6 col-md-6 col-sm-12">
													<div class="input-group mb-3">
														<div class="input-group-prepend">
															<span class="input-group-text currency bg-secondary justify-content-center" id="basic-addon1" style="width:120px; color:#000">Refund Amount:</span>
														</div>
														<input type="number" value="<?php echo $invoicevalue["refund_amount_total"]; ?>" class="form-control" name="refundAmountDue" id="refundAmountDue" placeholder="Refund Amount" readonly>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="row">
										<div class="col-lg-8 col-md-7 col-sm-6"></div>
										<div class="col-lg-4 col-md-5 col-sm-6">

											<div class="input-group mb-3">
												<div class="input-group-prepend">
													<span class="input-group-text currency bg-danger justify-content-center" style="width:120px;color:#fff" id="basic-addon1">Deduction:</span>
												</div>
												<input type="float" value="<?php echo $invoicevalue["refund_amount_deduction"]; ?>" class="form-control" name="refundDeduction" id="refundDeduction" placeholder="Deduction Amount">
											</div>
										</div>
									</div>

									<!--Add Or Create Invoice-->
									<div class="row">
										<div class="col-sm-12 text-right mb-4">
											<div class="btn-group">
												<input type="hidden" value="<?php echo $invoicevalue['invoice_id']; ?>" class="form-control" name="updateinvoiceId" id="invoiceId">
												<a class="dropdown-item bg-ligth" href="print-refund-invoice.php?refund_invoice_id=<?php echo $invoicevalue['invoice_id']; ?>" target="_blank"><i class="fa fa-print m-r-5"></i>Print</a>
												<button class="btn bg-primary" id="refund_invoice_list" style="color: #fff;" name="refund_invoice_list" type="submit"> Update </button>
												<?php
												// if (isset($_GET['InvoiceId'])) {
												// 	$invoice_id = $_GET['InvoiceId'];
												// 	echo '<script language="javascript">';
												// 	echo 'window.open("print-invoice.php?invoice_id=' . $invoice_id . '")';
												// 	echo '</script>';
												// }
												?>
												<!-- <a href="invoice-list.php" onclick="window.open('action.php'); return true;" class="btn bg-primary" id="create_invoice" style="color: #fff;"  name="create_invoice" type="submit">save & Create Invoice</a>  -->
											</div>
										</div>
									</div>
									<!--Add Or Create Invoice-->
								</form>
							<?php } else { ?>
								<form action="action.php" method="POST">
									<div class="card">
										<div class="card-body">
											<div class="row pb-2">
												<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
													<div class="form-inline">
														<div class="form-group pr-2">
															<h6 style="font-weight:bold ;"> Select Name: </h6>
														</div>
														<div class="form-group">
															<select name="Customer_Name" onchange="" class="select form-control">
																<option disabled>Search Name</option>
																<?php
																$where = array("is_deleted" =>  '0');
																$myrow = $obj->select_record_where("add_customers", $where);
																//$myrow = $obj->fetch_record_c("add_customers");
																foreach ($myrow as $row) {
																?>
																	<option value="<?php echo $row["CustomerName"]; ?>"><?php echo $row["CustomerName"]; ?></option>
																<?php
																}
																?>
															</select>
														</div>
													</div>
												</div>
											</div>
											<div class="row">
												<div class="table-responsive">
													<table class="table table-bordered table-hover table-center mb-0" id="invoiceItem">
														<tr>
															<th width="2%"><input id="checkAll" class="ml-1" type="checkbox"></th>
															<th width="5%">Sr No.</th>
															<th width="15%">Service Name</th>
															<th width="10%">Price</th>
															<th width="10%">Quantity</th>
															<th width="10%">Amount</th>
															<th width="18%">Discount</th>
															<th width="18%">Tax</th>
															<th width="12%">Total</th>
														</tr>
														<tr>
															<td><input class="itemRow" type="checkbox" disabled readonly></td>
															<td><input type="text" name="serviceNo[]" value="1" id="productCode_1" class="form-control" autocomplete="off"></td>
															<td>
																<select name="serviceName[]" onchange="val(this.value)" class="select productName_1 form-control" id="userid_1" required>
																	<option aria-readonly="true" disabled selected required>Select Service</option>
																	<?php
																	$where = array("is_deleted" =>  '0');
																	$myrow = $obj->select_record_where("pricing_list", $where);
																	//$myrow = $obj->fetch_record_c("pricing_list");
																	foreach ($myrow as $row) {
																	?>
																		<option value="<?php echo $row["ServiceName"]; ?>"><?php echo $row["ServiceName"]; ?></option>
																	<?php
																	}
																	?>
																</select>
																<!-- <input type="text" name="serviceName[]" id="productName_1" class="form-control" autocomplete="off"> -->
															</td>
															<td><input type="number" value="" name="quantity[]" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" id="quantity_1" class="form-control quantity" autocomplete="off" required></td>
															<td><input type="number" name="price[]" id="price_1" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" class="form-control price" autocomplete="off" required></td>
															<td><input type="number" name="total[]" id="total_1" class="form-control total" autocomplete="off" readonly></td>
															<td>
																<div class="row">
																	<div class="col-md-6">
																		<input type="number" name="discount[]" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" value="0" id="discount_1" class="form-control discount" autocomplete="off">
																	</div>
																	<div class="col-md-6">
																		<select name="discountvalue[]" class="form-control" id="value_1">
																			<option value="va">va</option>
																			<option value="%">%</option>
																		</select>
																	</div>
																</div>
																<!-- <div class="form-inline">
																	<div class="form-group">
																		<input type="number" name="discount[]" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" style=" width: 70px;" value="0" id="discount_1" class="form-control discount" autocomplete="off">
																	</div>
																	<div class="form-group">
																		<select name="discountvalue[]" class="form-control" style="width: 70px;  margin-left: 5px;" id="value_1">
																			<option value="va">va</option>
																			<option value="%">%</option>
																		</select>
																	</div>
																</div> -->
															</td>
															<td>
																<div class="row">
																	<div class="col-md-6">
																		<input type="number" name="tax[]" value="0" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" id="tax_1" class="form-control tax" autocomplete="off">
																	</div>
																	<div class="col-md-6">
																		<select name="taxvalue[]" class="form-control" id="taxvalue_1">
																			<option value="va">va</option>
																			<option value="%">%</option>
																		</select>
																	</div>
																</div>
																<!-- <div class="form-inline">
																	<div class="form-group">
																		<input type="number" name="tax[]" value="0" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" style=" width: 70px;" id="tax_1" class="form-control tax" autocomplete="off">
																	</div>
																	<div class="form-group">
																		<select name="taxvalue[]" class="form-control" style="width: 70px;  margin-left: 5px;" id="taxvalue_1">
																			<option value="va">va</option>
																			<option value="%">%</option>
																		</select>
																	</div>
																</div> -->
															</td>
															<td><input type="number" name="netAmount[]" id="netAmount_1" class="form-control netAmount" autocomplete="off" readonly></td>
														</tr>
													</table>
												</div>
											</div>
											<div class="row pt-2">
												<div class="">
													<div class="btn-group" role="group">
														<input type="button" class="btn btn-light delete" id="removeRows" value="- Delete"></input>
														<button class="btn bg-primary btn-block" id="addRows" style="color: #fff;" type="button"> + Add More </button>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-lg-8 col-md-7 col-sm-6"></div>
										<div class="col-lg-4 col-md-5 col-sm-6">
											<div class="input-group mb-3">
												<div class="input-group-prepend">
													<label class="input-group-text bg-primary justify-content-center" id="basic-addon1" style="width:120px; color:#fff;">Sub-Total:</label>
													<!-- <span class="input-group-text currency" id="basic-addon1">$</span> -->
												</div>
												<input value="" type="number" class="form-control" name="subTotal" id="subTotal" placeholder="Subtotal" readonly>
											</div>


											<div class="input-group mb-3">
												<div class="input-group-prepend">
													<span class="input-group-text currency bg-primary justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Total-Discount:</span>
												</div>
												<input value="" type="float" class="form-control" name="totalDiscountAfter" id="totaDiscountAfter" placeholder="Total Discount Amount" readonly>
											</div>


											<div class="input-group mb-3">
												<div class="input-group-prepend">
													<span class="input-group-text currency bg-primary justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Total-Tax:</span>
												</div>
												<input value="" type="float" class="form-control" name="totalTaxAmountAfter" id="totalTaxAmountAfter" placeholder="Total Tax Amount" readonly>
											</div>

											<div class="input-group mb-3">
												<div class="input-group-prepend">
													<span class="input-group-text bg-primary justify-content-center" style="width:120px; color:#fff">Grand-Total:</span>
												</div>
												<input input value="" type="float" class="form-control" name="totalAftertax" id="totalAftertax" placeholder="Grand Total" readonly>
											</div>

											<div class="input-group mb-3">
												<div class="input-group-prepend">
													<span class="input-group-text currency bg-success justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Amount Paid:</span>
												</div>
												<input value="" type="number" class="form-control" min="1" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" name="amountPaid" id="amountPaid" placeholder="Amount Paid" required>
											</div>

											<div class="input-group mb-3">
												<div class="input-group-prepend">
													<span class="input-group-text currency bg-danger justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Amount Due:</span>
												</div>
												<input value="0" type="float" class="form-control" name="amountDue" id="amountDue" placeholder="Amount Due">
											</div>

											<div class="input-group mb-3">
												<div class="input-group-prepend">
													<span class="input-group-text currency bg-danger justify-content-center" style="width:120px;color:#fff" id="basic-addon1">Balance:</span>
												</div>
												<input value="0" type="float" class="form-control" name="balanced" id="balanced" placeholder="Balance">
											</div>
										</div>
									</div>

									<!--Add Or Create Invoice-->
									<div class="row">
										<div class="col-sm-12 text-right mb-4">
											<div class="btn-group">
												<!-- <button class="btn btn-light" type="button"><a href="invoice-list.php" style="color:black;"> Invoice list </a></button> -->
												<button class="btn bg-primary" id="create_invoice" style="color: #fff;" name="create_invoice" type="submit"> Save & Print Invoice </button>
												<?php
												if (isset($_GET['InvoiceId'])) {
													$invoice_id = $_GET['InvoiceId'];
													echo '<script language="javascript">';
													echo 'window.open("print-invoice.php?invoice_id=' . $invoice_id . '")';
													echo '</script>';
												}
												?>
												<!-- <a href="invoice-list.php" onclick="window.open('action.php'); return true;" class="btn bg-primary" id="create_invoice" style="color: #fff;"  name="create_invoice" type="submit">save & Create Invoice</a>  -->
											</div>
										</div>
									</div>
									<!--Add Or Create Invoice-->
								</form>
							<?php } ?>
						</div>
					</div>
					<!--Main Tab-->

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

		<script>
			function val(str) {
				var count = $(".itemRow").length;
				if (str.length == 0) {
					document.getElementsById("quantity_" + count + "").value = "";
					document.getElementById("discount_" + count + "").value = "";
					document.getElementById("value_" + count + "").value = "";
					document.getElementById("tax_" + count + "").value = "";
					document.getElementById("taxvalue_" + count + "").value = "";;
					return;
				} else {
					var xmlhttp = new XMLHttpRequest();
					xmlhttp.onreadystatechange = function() {

						if (this.readyState == 4 &&
							this.status == 200) {

							var myObj = JSON.parse(this.responseText);


							document.getElementById("quantity_" + count + "").value = myObj[0];

							document.getElementById(
								"discount_" + count + "").value = myObj[1];

							document.getElementById(
								"value_" + count + "").value = myObj[2];

							document.getElementById(
								"tax_" + count + "").value = myObj[3];

							document.getElementById(
								"taxvalue_" + count + "").value = myObj[4];
						}
					};

					// xhttp.open("GET", "filename", true);
					xmlhttp.open("GET", "action.php?userid_1=" + str, true);

					// Sends the request to the server
					xmlhttp.send();
				}
			}
		</script>

		<script>
			$(document).ready(function() {
				$(".select").select2();
			});
		</script>

		<script>
			$(document).ready(function() {
				$(document).on('click', '#checkAll', function() {
					$(".itemRow").prop("checked", this.checked);
				});
				$(document).on('click', '.itemRow', function() {
					if ($('.itemRow:checked').length == $('.itemRow').length) {
						$('#checkAll').prop('checked', true);
					} else {
						$('#checkAll').prop('checked', false);
					}
				});
				var count = $(".itemRow").length;
				$(document).on('click', '#addRows', function() {
					count++;
					var htmlRows = '';
					htmlRows += '<tr>';
					htmlRows += '<td><input class="itemRow" type="checkbox"></td>';
					htmlRows += '<td><input type="text" name="serviceNo[]" value="' + count + '"; id="productCode_' + count + '" class="form-control" autocomplete="off"></td>';
					htmlRows += '<td><select name="serviceName[]" onchange="val(this.value)" class="select_' + count + ' productName_1 form-control" id="userid_1"><option aria-readonly="true" disabled selected>Select Service</option><?php $where = array("is_deleted" =>  '0');
																																																							$myrow = $obj->select_record_where("pricing_list", $where);
																																																							foreach ($myrow as $row) { ?><option value="<?php echo $row["ServiceName"]; ?>"><?php echo $row["ServiceName"]; ?></option><?php } ?></select__></td>';
					// htmlRows += '<td><select name="serviceName[]" onchange="val(this.value)" class="select productName_1 form-control" id="userid_'+count+'"><option aria-readonly="true" readonly>Select Service</option><?php $myrow = $obj->fetch_record_c("pricing_list");
																																																								foreach ($myrow as $row) { ?><option value="<?php echo $row["ServiceName"]; ?>"><?php echo $row["ServiceName"]; ?></option><?php } ?>></select></td>';
					htmlRows += '<td><input type="number" value="" name="quantity[]" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" id="quantity_' + count + '" class="form-control quantity" autocomplete="off"></td>';
					htmlRows += '<td><input type="number" name="price[]" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" id="price_' + count + '" class="form-control price" autocomplete="off"></td>';
					htmlRows += '<td><input type="float" name="total[]" id="total_' + count + '" class="form-control total" autocomplete="off" readonly></td>';
					htmlRows += '<td><div class="row"><div class="col-md-6"><input type="number" name="discount[]" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" value="0" id="discount_' + count + '" class="form-control discount" autocomplete="off"></div><div class="col-md-6"><select name="discountvalue[]" class="form-control" id="value_' + count + '"><option value="va">va</option><option value="%">%</option></select></div></div></td>';
					// htmlRows += '<td><div class="form-inline"><div class="form-group"><input type="number" name="discount[]" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" style=" width: 70px;" value="0" id="discount_' + count + '" class="form-control discount" autocomplete="off"></div><div class="form-group"><select  name="discountvalue[]" class="form-control"  style="width: 70px;  margin-left: 5px;" id="value_' + count + '"><option value="va">va</option><option value="%">%</option></select></div></div></td>';
					htmlRows += '<td><div class="row"><div class="col-md-6"><input type="number" name="tax[]" value="0" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" id="tax_' + count + '" class="form-control tax" autocomplete="off"></div><div class="col-md-6"><select name="taxvalue[]" class="form-control" id="taxvalue_' + count + '">	<option value="va">va</option><option value="%">%</option></select></div></div></td>';
					// htmlRows += '<td><div class="form-inline"><div class="form-group"><input type="number" name="tax[]" value="0" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" style=" width: 70px;" id="tax_' + count + '" class="form-control tax" autocomplete="off"></div><div class="form-group"><select  name="taxvalue[]" class="form-control"  style="width: 70px;  margin-left: 5px;" id="taxvalue_' + count + '"><option value="va">va</option><option value="%">%</option></select></div></div></td>';
					htmlRows += '<td><input type="number" name="netAmount[]"  id="netAmount_' + count + '" class="form-control netAmount" autocomplete="off" readonly></td>';
					// htmlRows += '<td><div class="form-inline"><div class="form-group"><button type="button" name="refund" style=" width: 66px; color:#fff" id="refundButton_' + count + '" value="Show Div" onclick="showRefundDivApp()" class="btn bg-primary form-control">Refund</button></div><div class="form-group"><div style="display:;" id="refundPaymentDiv_' + count + '"><input type="number" style="width: 68px; margin-left: 7px;" name="refundAmount[]" id="refundAmount_' + count + '" class="form-control refundAmount" autocomplete="off"></div></div></div></td>'
					// htmlRows += '<td><input type="button" class="btn btn-light delete" id="removeRows" value="- Delete"></input></td>';					
					htmlRows += '</tr>';
					$('#invoiceItem').append(htmlRows);
					$('.select_' + count + '').select2();

					function showRefundDivApp() {
						document.getElementById("refundPaymentDiv_'+ count +'").style.display = "block";
					}
				});


				$(document).ready(function() {
					function showRefundDivApp() {
						document.getElementById("refundPaymentDiv_'+ count +'").style.display = "block";
					}
				});
				$(document).ready(function() {
					$(".select").select2();
				});

				$(document).on('click', '#removeRows', function() {
					$(".itemRow:checked").each(function() {
						$(this).closest('tr').remove();
						count = count - 1;
					});
					$('#checkAll').prop('checked', false);
					calculateTotal();
				});
				$(document).on('keyup blur', "[id^=quantity_]", function() {
					calculateTotal();
				});
				$(document).on('keyup blur', "[id^=price_]", function() {
					calculateTotal();
				});
				$(document).on('keyup blur', "[id^=discount_]", function() {
					calculateTotal();
				});
				$(document).on('keyup blur', "[id^=tax_]", function() {
					calculateTotal();
				});
				$(document).on('keyup blur', "[id^=value_]", function() {
					calculateTotal();
				});
				$(document).on('keyup blur', "[id^=taxvalue_]", function() {
					calculateTotal();
				});
				$(document).on('keyup blur', "[id^=refundAmount_]", function() {
					calculateTotal();
				});
				$(document).on('keyup blur', "#amountPaid", function() {
					var amountPaid = $(this).val();
					var totalAftertax = $('#totalAftertax').val();

					if (totalAftertax > amountPaid) {
						var totalAftertax1 = (totalAftertax - amountPaid);
						$('#amountDue').val(totalAftertax1);
						$('#balanced').val(0)
					}

					if (amountPaid == totalAftertax) {
						$('#balanced').val(0)
						$('#amountDue').val(0)
					}

					if (amountPaid > totalAftertax) {
						var totalAftertax0 = (amountPaid - totalAftertax);
						$('#balanced').val(totalAftertax0)
						$('#amountDue').val(0)
					}

				});

				//New Payment Addition
				$(document).on('keyup blur', "#newpayment", function() {
					var newpaymentv = $(this).val();
					var newAmountPaid = $('#amountPaid').val();
					var totalAftertax = $('#totalAftertax').val();
					var sumNewPayemnt = parseFloat(newpaymentv) + parseFloat(newAmountPaid);
					console.log(sumNewPayemnt);
					if (sumNewPayemnt == totalAftertax) {
						//var totalAftertax0 = -(totalAftertax - amountPaid);
						$('#balanced').val(0)
						$('#amountDue').val(0)
					}

					if (sumNewPayemnt < totalAftertax) {
						var newtotalAftertax = (totalAftertax - sumNewPayemnt);
						$('#balanced').val(0)
						$('#amountDue').val(newtotalAftertax);
					}

					if (sumNewPayemnt > totalAftertax) {
						var newtotalAftertax1 = (sumNewPayemnt - totalAftertax);
						$('#amountDue').val(0)
						$('#balanced').val(newtotalAftertax1);
					}

					// if (amountPaid < totalAftertax) {
					// 	var totalAftertax1 = (totalAftertax - amountPaid);
					// 	$('#amountDue').val(totalAftertax1);
					// 	$('#balanced').val(0)
					// }
				});

				//New Payment Addition2
				$(document).on('keyup blur', "#newpayment2", function() {
					var newpaymentv2 = $(this).val();
					var newpayment1 = $('#newpayment').val();
					var newAmountPaid2 = $('#amountPaid').val();
					var totalAftertax2 = $('#totalAftertax').val();
					var sumNewPayemnt2 = parseFloat(newpaymentv2) + parseFloat(newAmountPaid2) + parseFloat(newpayment1);
					console.log(sumNewPayemnt2);
					if (sumNewPayemnt2 == totalAftertax2) {
						//var totalAftertax0 = -(totalAftertax - amountPaid);
						$('#balanced').val(0)
						$('#amountDue').val(0)
					}

					if (sumNewPayemnt2 < totalAftertax2) {
						var newtotalAftertax2 = (totalAftertax2 - sumNewPayemnt2);
						$('#balanced').val(0)
						$('#amountDue').val(newtotalAftertax2);
					}

					if (sumNewPayemnt2 > totalAftertax2) {
						var newtotalAftertax3 = (sumNewPayemnt2 - totalAftertax2);
						$('#amountDue').val(0)
						$('#balanced').val(newtotalAftertax3);
					}

					// if (amountPaid < totalAftertax) {
					// 	var totalAftertax1 = (totalAftertax - amountPaid);
					// 	$('#amountDue').val(totalAftertax1);
					// 	$('#balanced').val(0)
					// }
				});

			});
		</script>

		<script>
			function calculateTotal() {
				var totalAmount = 0;
				var netAmount = 0;
				var calculate_value_discount = 0;
				var calculate_value_tax = 0;
				var calculate_percentage_discount = 0;
				var calculate_percentage_tax = 0;
				var sum_value_discount = 0;
				var sum_percentage_discount = 0;
				var total_sum_discount = 0;
				var sum_value_tax = 0;
				var sum_percentage_tax = 0;
				var refundAmount1 = 0;
				var refundAmountTotal = 0;
				var total_sum_tax = 0;

				$("[id^='price_']").each(function() {
					var id = $(this).attr('id');
					id = id.replace("price_", '');
					var price = $('#price_' + id).val();
					var quantity = $('#quantity_' + id).val();
					var discount = $('#discount_' + id).val();
					var valueamount = $('#value_' + id).val();
					var taxvalue = $('#taxvalue_' + id).val();
					var tax = $('#tax_' + id).val();
					var refund = $('#refundAmount_' + id).val();
					if (!quantity) {
						quantity = 0;
					}
					var total = price * quantity;
					$('#total_' + id).val(parseFloat(total));
					$('#netAmount_' + id).val(parseFloat(total));
					totalAmount += total;

					refundAmount1 = price * refund;
					$('#refundAmountTotal_' + id).val(parseFloat(refundAmount1));
					refundAmountTotal += refundAmount1;

					if (valueamount == 'va') {
						calculate_value_discount = parseFloat(total) - parseFloat(discount);
						$('#discount' + id).val(parseFloat(discount));
						total_sum_discount = parseFloat(total_sum_discount) + parseFloat(discount);
						if (taxvalue == 'va') {
							calculate_value_tax = parseFloat(calculate_value_discount) + parseFloat(tax);
							$('#discount' + id).val(parseFloat(tax));
							total_sum_tax = parseFloat(total_sum_tax) + parseFloat(tax);
							$('#netAmount_' + id).val(parseFloat(calculate_value_tax));
						}
					}
					if (valueamount == '%') {
						calculate_percentage_discount = (total - (total * discount / 100));
						sum_percentage_discount = (total * discount / 100);
						$('#discount' + id).val(parseFloat(sum_percentage_discount));
						total_sum_discount += sum_percentage_discount;
						if (taxvalue == '%') {
							calculate_percentage_tax = (calculate_percentage_discount + (total * tax / 100));
							sum_percentage_tax = (total * tax / 100);
							$('#discount' + id).val(parseFloat(sum_percentage_tax));
							total_sum_tax += sum_percentage_tax;
							$('#netAmount_' + id).val(parseFloat(calculate_percentage_tax));
						}
					}
					if (valueamount == 'va' && taxvalue == '%') {
						calculate_value_discount = parseFloat(total) - parseFloat(discount);
						calculate_percentage_tax = (calculate_value_discount + (total * tax / 100));
						sum_percentage_tax = (total * tax / 100);
						$('#discount' + id).val(parseFloat(sum_percentage_tax));
						total_sum_tax += sum_percentage_tax;
						$('#netAmount_' + id).val(parseFloat(calculate_percentage_tax));
					}
					if (valueamount == '%' && taxvalue == 'va') {
						calculate_percentage_discount = (total - (total * discount / 100));
						calculate_value_tax = parseFloat(calculate_percentage_discount) + parseFloat(tax);
						$('#discount' + id).val(parseFloat(tax));
						total_sum_tax = parseFloat(total_sum_tax) + parseFloat(tax);
						$('#netAmount_' + id).val(parseFloat(calculate_value_tax));
					}
				});

				$('#refundAmountDue').val(parseFloat(refundAmountTotal));
				$('#subTotal').val(parseFloat(totalAmount));
				var taxRate = $("#taxRate").val();
				var subTotal = $('#subTotal').val();
				var netAmount = $("#netAmount_1").val();
				$('#totaDiscountAfter').val(parseFloat(total_sum_discount));
				$('#totalTaxAmountAfter').val(parseFloat(total_sum_tax));
				var sumtotaldiscount = $("#totaDiscountAfter").val();
				var sumtotaltax = $("#totalTaxAmountAfter").val();
				var grandtotal = 0;
				grandtotal = parseFloat(sumtotaltax) + (parseFloat(subTotal) - parseFloat(sumtotaldiscount));
				$('#totalAftertax').val(parseFloat(grandtotal));

				// var amountPaid = $('#amountPaid').val();
				// var totalAftertax = $('#totalAftertax').val();
				// if (amountPaid > totalAftertax) {
				// 	totalAftertax = -(totalAftertax - amountPaid);
				// 	$('#balanced').val(totalAftertax)
				// 	$('#amountDue').val(0)
				// } else {
				// 	totalAftertax = -(totalAftertax - amountPaid);
				// 	$('#amountDue').val(totalAftertax);
				// 	$('#balanced').val(0)
				// }
			}
		</script>

		<script>
			$(function() {
				$('[data-toggle="tooltip"]').tooltip()
			})
		</script>

		<script>
			function showDiv() {
				var a = document.getElementById('NewPaymentDiv');
				if (a.style.display = "none") {
					a.style.display = "block";
				}
			}

			function showDiv2() {
				document.getElementById('NewPaymentDiv2').style.display = "block";
			}


			// function showRefundDiv() {
			// 	document.getElementById('refundPaymentDiv').style.display = "block";
			// }
		</script>


		<!-- jQuery -->
		<!-- <script src="assets/js/jquery-3.2.1.min.js"></script>  -->
		<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>        -->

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