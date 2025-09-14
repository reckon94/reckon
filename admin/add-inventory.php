<?php
include "action.php";
$obj->checkLoggedIn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Reckon - Inventory Page</title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/r" href="assets/img/r.png">

    <!-- BoxIcons CDN Link -->
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- FontAwesome CSS -->
    <link rel="stylesheet" href="assets/css/font-awesome.min.css">

    <!-- FeatherIcon CSS -->
    <link rel="stylesheet" href="assets/css/feathericon.min.css">

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="assets/plugins/datatables/datatables.min.css">


    <!-- Select Jquery-->
    <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js" crossorigin="anonymous"></script> -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

    <!-- Main CSS -->
    <link rel="stylesheet" href="assets/css/style.css">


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

        <!-- Sidebar Start -->
        <?php require 'assets/sidebar/sidebar.php'; ?>
        <!-- Sidebar End -->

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
                            <?php
                            if (isset($_GET["updateInventory"])) {
                                $updatedInventoryId = $_GET["updateInventoryId"];

                                /**
                                 * *Inventory Payment Data
                                 */
                                $whereInventoryPayment = array("inventory_id" => $updatedInventoryId);
                                $inventoryPaymentData = $obj->select_record_where("inventory_payment", $whereInventoryPayment);

                                /**
                                 * ?Inventory Data
                                 */
                                $whereInventory = array("inventory_id" => $updatedInventoryId);
                                $inventoryData = $obj->select_record_where("inventory", $whereInventory);
                            ?>
                                <form action="action.php" method="POST">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row pb-3">
                                                <?php foreach ($inventoryPaymentData as $data) { ?>
                                                    <div class="col-sm-4 col-md-3">
                                                        <div class="">
                                                            <div class="form-group pr-2">
                                                                <h6 style="font-weight:bold;"> GRN: </h6>
                                                            </div>
                                                            <div class="form-group">
                                                                <input type="number" class="form-control" value="<?php echo $data["inventory_grn"]; ?>" name="inventory_grn" id="inventory_grn">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-4 col-md-3">
                                                        <div class="">
                                                            <div class="form-group pr-2">
                                                                <h6 style="font-weight:bold;"> Supplier: </h6>
                                                            </div>
                                                            <div class="form-group">
                                                                <select name="inventory_supplier" id="inventory_supplier_1" onchange="" class="select form-control">
                                                                    <option value="<?php echo $data["inventory_supplier_name"]; ?>"><?php echo $data["inventory_supplier_name"]; ?></option>
                                                                    <?php
                                                                    $where = array("is_deleted" =>  '0');
                                                                    $myRow = $obj->select_record_where("supplier", $where);
                                                                    foreach ($myRow as $row) {
                                                                    ?>
                                                                        <?php if ($data["inventory_supplier_name"] != $row["supplier_name"]) { ?>
                                                                            <option value="<?php echo $row["supplier_name"]; ?>"><?php echo $row["supplier_name"]; ?></option>
                                                                        <?php } ?>
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-4 col-md-3">
                                                        <div class="">
                                                            <div class="form-group pr-2">
                                                                <h6 style="font-weight:bold;"> Invoice No: </h6>
                                                            </div>
                                                            <div class="form-group">
                                                                <input type="number" class="form-control" value="<?php echo $data["inventory_invoice_no"]; ?>" name="inventory_invoice_no" id="inventory_invoice_no">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-4 col-md-2">
                                                        <div class="">
                                                            <div class="form-group pr-2">
                                                                <h6 style="font-weight:bold;"> Invoice Date: </h6>
                                                            </div>
                                                            <div class="form-group">
                                                                <input type="date" style="width: 160%;" value="<?php echo $data["inventory_invoice_date"]; ?>" class="form-control" name="inventory_invoice_date" id="inventory_date">
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                            <div class="row">
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-hover table-center mb-0" id="inventoryItem">
                                                        <tr>
                                                            <th width="1%"><input id="checkAll" class="ml-1" type="checkbox"></th>
                                                            <th width="5%">Sr No.</th>
                                                            <th width="14%">Item</th>
                                                            <th width="12%">Category</th>
                                                            <th width="8%">Batch</th>
                                                            <th width="9%">Cost</th>
                                                            <th width="7%">Quantity</th>
                                                            <th width="7%">Amount</th>
                                                            <th width="20%">Discount</th>
                                                            <th width="16%">Tax</th>
                                                            <th width="5%">Selling Price</th>
                                                            <th width="1%">Expiry Date</th>
                                                        </tr>
                                                        <?php foreach ($inventoryData as $value) { ?>
                                                            <tr>
                                                                <td><input class="itemRow" type="checkbox" disabled readonly></td>
                                                                <td><input type="text" name="inventoryNo[]" value="<?php echo $value["inventory_item_no"]; ?>" id="inventoryItemCode_1" class="form-control" autocomplete="off"></td>
                                                                <td>
                                                                    <select name="itemName[]" onchange="val(this.value)" class="select itemName_1 form-control" id="itemId_1" required>
                                                                        <option value="<?php echo $value["inventory_item_name_id"]; ?>"><?php echo $value["inventory_item_name"]; ?></option>
                                                                        <?php
                                                                        $where = array("is_deleted" =>  '0');
                                                                        $myRow = $obj->select_record_where("inventory_item", $where);
                                                                        foreach ($myRow as $row) {
                                                                        ?>
                                                                            <?php if ($value["inventory_item_name"] !=  $row["inventory_item_id"]) { ?>
                                                                                <option value="<?php echo $row["inventory_item_id"]; ?>"><?php echo $row["item_name"]; ?></option>
                                                                            <?php } ?>
                                                                        <?php
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                    <!-- <input type="text" name="serviceName[]" id="productName_1" class="form-control" autocomplete="off"> -->
                                                                </td>
                                                                <td>
                                                                    <input type="text" name="categoryName[]" value="<?php echo $value["inventory_category_name"]; ?>" class="categoryName_1 form-control" id="categoryId_1">
                                                                    <!-- <select name="categoryName[]" class="select categoryName_1 form-control" id="categoryId_1" required>
                                                                        <option value="<?php echo $value["inventory_category_name"]; ?>"><?php echo $value["inventory_category_name"]; ?></option>
                                                                        <?php
                                                                        $where = array("is_deleted" =>  '0');
                                                                        $myRow = $obj->select_record_where("inventory_item", $where);
                                                                        foreach ($myRow as $row) {
                                                                        ?>
                                                                            <?php if ($value["inventory_category_name"] != $row["item_category"]) { ?>
                                                                                <option value="<?php echo $row["item_category"]; ?>"><?php echo $row["item_category"]; ?></option>
                                                                            <?php } ?>
                                                                        <?php
                                                                        }
                                                                        ?>
                                                                    </select> -->
                                                                </td>
                                                                <td><input type="number" name="batch[]" id="batch_1" value="<?php echo $value["inventory_batch"]; ?>" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" class="form-control price" autocomplete="off" required></td>
                                                                <td><input type="number" name="cost[]" id="cost_1" value="<?php echo $value["inventory_cost"]; ?>" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" class="form-control cost" autocomplete="off" required></td>
                                                                <td><input type="number" name="quantity[]" id="quantity_1" value="<?php echo $value["inventory_quantity"]; ?>" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" class="form-control quantity" autocomplete="off"></td>
                                                                <td><input type="number" name="amount[]" id="amount_1" value="<?php echo $value["inventory_amount"]; ?>" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" class="form-control amount" autocomplete="off" required></td>
                                                                <td>
                                                                    <div class="row">
                                                                        <div class="col-md-4">
                                                                            <input type="number" name="discount[]" value="<?php echo $value["inventory_discount"]; ?>" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" value="0" id="discount_1" class="form-control discount" autocomplete="off">
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <select name="discountValue[]" class="form-control" id="discountValue_1">
                                                                                <option value="<?php echo $value["inventory_discount_amount_type"]; ?>"><?php echo $value["inventory_discount_amount_type"]; ?></option>
                                                                                <?php if ($value["inventory_discount_amount_type"] != 'va') { ?>
                                                                                    <option value="va">va</option>
                                                                                <?php }
                                                                                if ($value["inventory_discount_amount_type"] != '%') { ?>
                                                                                    <option value="%">%</option>
                                                                                <?php } ?>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <select name="discountValue2[]" class="form-control" id="discountValue2_1">
                                                                                <option value="<?php echo $value["inventory_discount_type"]; ?>"><?php echo $value["inventory_discount_type"]; ?></option>
                                                                                <?php if ($value["inventory_discount_type"] != 'Lump_sum') { ?>
                                                                                    <option value="Lump_sum">Lump_sum</option>
                                                                                <?php }
                                                                                if ($value["inventory_discount_type"] != 'individual') { ?>
                                                                                    <option value="individual">individual</option>
                                                                                <?php } ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="row">
                                                                        <div class="col-md-4">
                                                                            <input type="number" name="tax[]" value="<?php echo $value["inventory_tax"]; ?>" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" id="tax_1" class="form-control tax" autocomplete="off">
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <select name="taxValue[]" class="form-control" id="taxValue_1">
                                                                                <option value="<?php echo $value["inventory_tax_amount_type"]; ?>"><?php echo $value["inventory_tax_amount_type"]; ?></option>
                                                                                <?php if ($value["inventory_tax_amount_type"] != 'va') { ?>
                                                                                    <option value="va">va</option>
                                                                                <?php }
                                                                                if ($value["inventory_tax_amount_type"] != '%') { ?>
                                                                                    <option value="%">%</option>
                                                                                <?php } ?>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <select name="taxValue2[]" class="form-control" id="taxValue2_1">
                                                                                <option value="<?php echo $value["inventory_tax_type"]; ?>"><?php echo $value["inventory_tax_type"]; ?></option>
                                                                                <?php if ($value["inventory_tax_type"] != 'Lump_sum') { ?>
                                                                                    <option value="Lump_sum">Lump_sum</option>
                                                                                <?php }
                                                                                if ($value["inventory_tax_type"] != 'individual') { ?>
                                                                                    <option value="individual">individual</option>
                                                                                <?php } ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td><input type="number" name="sellingPrice[]" id="sellingPrice_1" value="<?php echo $value["inventory_selling_price"]; ?>" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" class="form-control sellingPrice" autocomplete="off"></td>
                                                                <td><input type="date" name="expiryDate[]" style="width: 80%;" id="expiryDate_1" value="<?php echo $value["inventory_exp_date"]; ?>" class="form-control expiryDate"></td>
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
                                                <input value="<?php echo $data["inventory_before_tax"]; ?>" type="number" class="form-control" name="subTotal" id="subTotal" placeholder="Subtotal" readonly>
                                            </div>


                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text currency bg-primary justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Total-Discount:</span>
                                                </div>
                                                <input value="<?php echo $data["inventory_total_discount"]; ?>" type="float" class="form-control" name="totalDiscountAfter" id="totaDiscountAfter" placeholder="Total Discount Amount" readonly>
                                            </div>


                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text currency bg-primary justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Total-Tax:</span>
                                                </div>
                                                <input value="<?php echo $data["inventory_total_tax"]; ?>" type="float" class="form-control" name="totalTax" id="totalTax" placeholder="Total Tax Amount" readonly>
                                            </div>

                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text currency bg-primary justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Additional-Tax:</span>
                                                </div>
                                                <input value="" type="float" class="form-control" name="additionalTax" id="additionalTax" placeholder="Additional Tax Amount" readonly>
                                            </div>


                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-primary justify-content-center" style="width:120px; color:#fff">Grand-Total:</span>
                                                </div>
                                                <input input value="<?php echo $data["inventory_total_after_tax"]; ?>" type="float" class="form-control" name="totalAftertax" id="totalAftertax" placeholder="Grand Total" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 col-sm-6"></div>
                                        <div class="col-lg-8 col-md-8 col-sm-6">
                                            <div class="row" style="display:flex;">
                                                <div class="col-lg-6 col-md-6 col-sm-12">
                                                    <div id="RefundPaymentDate" class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text currency bg-dark justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Date:</span>
                                                        </div>
                                                        <input type="datetime-local" value="<?php echo $data["inventory_payment_date"]; ?>" class="form-control" name="InventoryPaymentDate" id="InventoryPaymentDate">
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-6 col-sm-12">
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text currency bg-secondary justify-content-center" id="basic-addon1" style="width:120px; color:#000">Payment:</span>
                                                        </div>
                                                        <input type="number" value="<?php echo $data["inventory_payment"]; ?>" class="form-control" name="InventoryPayment" id="InventoryPayment" placeholder="Payment">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!--Add Or Create Inventory-->
                                    <div class="row">
                                        <div class="col-sm-12 text-right mb-4">
                                            <div class="btn-group">
                                                <!-- <button class="btn btn-light" type="button"><a href="invoice-list.php" style="color:black;"> Invoice list </a></button> -->
                                                <input type="hidden" name="updateInventoryId" value="<?php echo $data["inventory_id"]; ?>">
                                                <button class="btn bg-primary" id="update_inventory" style="color: #fff;" name="update_inventory_list" type="submit">Update</button>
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
                                    <!--Add Or Create Inventory-->
                                </form>
                            <?php } else { ?>
                                <form action="action.php" method="POST">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row pb-3">
                                                <div class="col-sm-4 col-md-3">
                                                    <div class="">
                                                        <div class="form-group pr-2">
                                                            <h6 style="font-weight:bold;"> GRN: </h6>
                                                        </div>
                                                        <div class="form-group">
                                                            <?php $inventoryId = "SELECT MAX(inventory_grn) AS max_inventory_grn FROM inventory_payment WHERE BusniessId = $_SESSION[User] ";
                                                            $updateGrnNo = '';
                                                            $query = mysqli_query($obj->conn, $inventoryId);
                                                            while ($row = mysqli_fetch_array($query)) {
                                                                $updateGrnNo = $row['max_inventory_grn'];
                                                            }
                                                            $updateGrnNo = $updateGrnNo + 1; ?>
                                                            <input type="number" class="form-control" value="<?php echo $updateGrnNo; ?>" name="inventory_grn" id="inventory_grn">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4 col-md-3">
                                                    <div class="">
                                                        <div class="form-group pr-2">
                                                            <h6 style="font-weight:bold;"> Supplier: <span> <button type="button" class="btn bg-primary collapsible float-right" style="color:#fff; padding:1px 5px;" data-toggle="modal" data-target="#addInventorySupplierModal"><i class="fa fa-plus"></i></button></span></h6>
                                                        </div>
                                                        <div class="form-group">
                                                            <select name="inventory_supplier" id="inventory_supplier_1" onchange="" class="select form-control">
                                                                <option selected disabled>Select Supplier</option>
                                                                <?php
                                                                $where = array("is_deleted" =>  '0');
                                                                $myrow = $obj->select_record_where("supplier", $where);
                                                                //$myrow = $obj->fetch_record_c("add_customers");
                                                                foreach ($myrow as $row) {
                                                                ?>
                                                                    <option value="<?php echo $row["supplier_name"]; ?>"><?php echo $row["supplier_name"]; ?></option>
                                                                <?php
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4 col-md-3">
                                                    <div class="">
                                                        <div class="form-group pr-2">
                                                            <h6 style="font-weight:bold;"> Invoice No: </h6>
                                                        </div>
                                                        <div class="form-group">
                                                            <?php $inventoryId = "SELECT MAX(inventory_invoice_no) AS max_inventory_invoice_no FROM inventory_payment WHERE BusniessId = $_SESSION[User] ";
                                                            $updateInvoiceNo = '';
                                                            $query = mysqli_query($obj->conn, $inventoryId);
                                                            while ($row = mysqli_fetch_array($query)) {
                                                                $updateInvoiceNo = $row['max_inventory_invoice_no'];
                                                            }
                                                            $updateInvoiceNo = $updateInvoiceNo + 1; ?>
                                                            <input type="number" class="form-control" value="<?php echo $updateInvoiceNo; ?>" name="inventory_invoice_no" id="inventory_invoice_no">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4 col-md-2">
                                                    <div class="">
                                                        <div class="form-group pr-2">
                                                            <h6 style="font-weight:bold;"> Invoice Date: </h6>
                                                        </div>
                                                        <div class="form-group">
                                                            <input type="date" style="width: auto;" value="<?= date('Y-m-d') ?>" class="form-control" name="inventory_invoice_date" id="inventory_date">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="table-responsive">
                                                    <table class="table-responsive table-bordered table-hover" id="inventoryItem" style="width:1250px;">
                                                        <tr>
                                                            <th width="1%"><input id="checkAll" class="ml-1" type="checkbox"></th>
                                                            <th style="width: 10px;">Sr No.</th>
                                                            <th style="width: 90px;">Item</th>
                                                            <th style="width: 10px;">Category</th>
                                                            <th style="width: 50px;">Batch</th>
                                                            <th style="width: 50px;">Cost</th>
                                                            <th style="width: 5px;">Quantity</th>
                                                            <th style="width: 15px;">Amount</th>
                                                            <th style="width: 200px;">Discount</th>
                                                            <th style="width: 200px;">Tax</th>
                                                            <th style="width: 15px;">Selling Price</th>
                                                            <th style="width: 15px;">Expiry Date</th>
                                                        </tr>
                                                        <tr>
                                                            <td><input class="itemRow" type="checkbox" disabled readonly></td>
                                                            <td><input type="text" name="inventoryNo[]" value="1" id="inventoryItemCode_1" class="form-control" autocomplete="off"></td>
                                                            <td>
                                                                <select name="itemName[]" onchange="val(this.value)" class="select itemName_1 form-control" id="itemId_1" required>
                                                                    <option aria-readonly="true" disabled selected required>Select</option>
                                                                    <?php
                                                                    $where = array("is_deleted" =>  '0');
                                                                    $myrow = $obj->select_record_where("inventory_item", $where);
                                                                    //$myrow = $obj->fetch_record_c("pricing_list");
                                                                    foreach ($myrow as $row) {
                                                                    ?>
                                                                        <option value="<?php echo $row["inventory_item_id"]; ?>"><?php echo $row["item_name"]; ?></option>
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                </select>
                                                                <!-- <input type="text" name="serviceName[]" id="productName_1" class="form-control" autocomplete="off"> -->
                                                            </td>
                                                            <td>
                                                                <input type="text" name="categoryName[]" value="" class="categoryName_1 form-control" id="categoryId_1">
                                                                <!-- <select name="categoryName[]" class="select categoryName_1 form-control" id="categoryId_1" required>
                                                                <option aria-readonly="true" disabled selected required>Select</option>
                                                                <?php
                                                                $where = array("is_deleted" =>  '0');
                                                                $myrow = $obj->select_record_where("pricing_list", $where);
                                                                foreach ($myrow as $row) {
                                                                ?>
                                                                    <option value="<?php echo $row["ServiceName"]; ?>"><?php echo $row["ServiceName"]; ?></option>
                                                                <?php
                                                                }
                                                                ?>
                                                            </select> -->
                                                            </td>
                                                            <td><input type="number" name="batch[]" id="batch_1" value="1" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" class="form-control price" autocomplete="off" required></td>
                                                            <td><input type="number" name="cost[]" id="cost_1" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" class="form-control cost" autocomplete="off" required></td>
                                                            <td><input type="number" name="quantity[]" id="quantity_1" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" class="form-control quantity" autocomplete="off"></td>
                                                            <td><input type="number" name="amount[]" id="amount_1" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" class="form-control amount" autocomplete="off" required></td>
                                                            <td>
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <input type="number" name="discount[]" value="0" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" value="0" id="discount_1" class="form-control discount" autocomplete="off">
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <select name="discountValue[]" class="form-control" id="discountValue_1">
                                                                            <option value="va">va</option>
                                                                            <option value="%">%</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <select name="discountValue2[]" class="form-control" id="discountValue2_1">
                                                                            <option value="Lump_sum">Lump_sum</option>
                                                                            <option value="individual">individual</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <input type="number" name="tax[]" value="0" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" id="tax_1" class="form-control tax" autocomplete="off">
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <select name="taxValue[]" class="form-control" id="taxValue_1">
                                                                            <option value="va">va</option>
                                                                            <option value="%">%</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <select name="taxValue2[]" class="form-control" id="taxValue2_1">
                                                                            <option value="Lump_sum">Lump_sum</option>
                                                                            <option value="individual">individual</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td><input type="number" name="sellingPrice[]" id="sellingPrice_1" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" class="form-control sellingPrice" autocomplete="off"></td>
                                                            <td><input type="date" name="expiryDate[]" style="width: 80%;" id="expiryDate_1" class="form-control expiryDate"></td>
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
                                                <input value="" type="float" class="form-control" name="totalTax" id="totalTax" placeholder="Total Tax Amount" readonly>
                                            </div>

                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text currency bg-primary justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Additional-Tax:</span>
                                                </div>
                                                <input value="" type="float" class="form-control" name="additionalTax" id="additionalTax" placeholder="Additional Tax Amount" readonly>
                                            </div>


                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-primary justify-content-center" style="width:120px; color:#fff">Grand-Total:</span>
                                                </div>
                                                <input input value="" type="float" class="form-control" name="totalAftertax" id="totalAftertax" placeholder="Grand Total" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 col-sm-6"></div>
                                        <div class="col-lg-8 col-md-8 col-sm-6">
                                            <div class="row" style="display:flex;">
                                                <div class="col-lg-6 col-md-6 col-sm-12">
                                                    <div id="RefundPaymentDate" class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text currency bg-dark justify-content-center" id="basic-addon1" style="width:120px; color:#fff">Date:</span>
                                                        </div>
                                                        <input type="datetime-local" class="form-control" name="InventoryPaymentDate" id="InventoryPaymentDate">
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-6 col-sm-12">
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text currency bg-secondary justify-content-center" id="basic-addon1" style="width:120px; color:#000">Payment:</span>
                                                        </div>
                                                        <input type="number" class="form-control" name="InventoryPayment" id="InventoryPayment" placeholder="Payment">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!--Add Or Create Invoice-->
                                    <div class="row">
                                        <div class="col-sm-12 text-right mb-4">
                                            <div class="btn-group">
                                                <!-- <button class="btn btn-light" type="button"><a href="invoice-list.php" style="color:black;"> Invoice list </a></button> -->
                                                <button class="btn bg-info" id="create_inventory" style="color: #fff;" name="create_inventory_list" type="submit">Save</button>
                                                <button class="btn bg-primary" id="create_invoice" style="color: #fff;" name="create_inventory_list" type="submit"> Save & Print Barcode </button>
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
                                    <!--Add Or Create Inventory-->
                                </form>
                            <?php } ?>
                        </div>
                    </div>
                    <!--Main Tab-->

                    <!-- Add Customer Modal -->
                    <?php require 'assets/modal/customer-modal.php'; ?>
                    <!-- Add Customer Modal-->

                    <!-- Add Supplier Modal -->
                    <?php require 'assets/modal/add-inventory-supplier-modal.php'; ?>
                    <!-- Add Supplier Modal-->

                </div>
            </div>
        </div>
        <!-- /Page Wrapper -->


        <!-- jQuery -->
        <!-- <script src="assets/js/jquery-3.2.1.min.js"></script>  -->
        <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>        -->

        <!-- Bootstrap Core JS -->
        <script src="assets/js/popper.min.js"></script>
        <script src="assets/js/bootstrap.min.js"></script>

        <!-- SlimScroll JS -->
        <script src="assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>


        <!-- DataTables JS -->
        <script src="assets/plugins/datatables/jquery.dataTables.min.js"></script>
        <script src="assets/plugins/datatables/datatables.min.js"></script>

        <!-- Custom JS -->
        <script src="assets/js/script.js"></script>
        <?php include "assets/js/add-inventory.php"; ?>
</body>

</html>