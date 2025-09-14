<?php
include "action.php";
$obj->checkLoggedIn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Reckon - Inventory Consumptions List Page</title>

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

    <!-- Select2 -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

    <!-- DatePicker-->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

    <!-- Main CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <?php include "style.php"; ?>

    <style>
        .input_with_icon {
            position: relative;
        }

        .input_with_icon.form-control {
            padding-left: 40px;
        }

        .input_with_icon i {
            position: absolute;
            top: 11px;
            bottom: 0;
            left: 10px;
            margin: auto;
        }
    </style>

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


                <!-- Page Header -->
                <div class="page-header">
                    <div class="row">
                        <div class="col-xl-4 col-sm-7 col-auto">
                            <h3 class="page-title" style="color:#4E4E4E; font-weight:600;  box-shadow: 8px 3px 3px lightblue;">Inventory Consumption</h3>
                        </div>
                    </div>
                </div>
                <!-- /Page Header -->

                <!--User Tabs-->
                <div class="row">
                    <div class="col-md-12 col-xs-6">
                        <div class="card" style="box-shadow: 10px 10px 5px lightblue;">
                            <div class="card-body">
                                <div class="">
                                    <div class="row">
                                        <div class="col-sm-4 col-md-2">
                                            <div class="form-group">
                                                <select class="select form-control" Placeholder="Consumption Type" id="consumptionType" onchange="searchConsumptionType()" name="consumptionType">
                                                    <option readonly selected disabled>Consumption Type</option>
                                                    <?php
                                                    $where = array("is_deleted" =>  '0');
                                                    $myrow = $obj->select_dropdown_record_where("consumption_type", "consumption", $where);
                                                    foreach ($myrow as $row) {
                                                    ?>
                                                        <option value="<?php echo $row["consumption_type"]; ?>"><?php echo $row["consumption_type"]; ?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-4 col-md-3">
                                            <div class="input-group">
                                                <span class="input-group-append">
                                                    <button class="btn btn-outline-secondary bg-white border  ms-n5" type="button">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                                <input class="form-control searchData" type="search" placeholder="Item" onkeyup="searchItem()" id="search-item">
                                                <input class="form-control searchData" type="search" placeholder="Category" onkeyup="searchCategory()" id="search-category">
                                            </div>
                                        </div>

                                        <div class="col-sm-4 col-md-3">
                                            <div class="input-group">
                                                <span class="input-group-append">
                                                    <button class="btn btn-outline-secondary bg-white border  ms-n5" type="button">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                                <input class="form-control searchData" type="search" placeholder="Supplier" onkeyup="searchSupplier()" id="search-supplier">
                                                <input class="form-control searchData" type="search" placeholder="Manufacturer" onkeyup="searchManufacturer()" id="search-manufacturer">
                                            </div>
                                        </div>


                                        <div class="col-sm-6 col-md-2">
                                            <div class="form-group">
                                                <input type="text" class="form-control" name="expenses_dateTime" onfocus="myFunctionExp5()" id="expenses_dateTime" value="Select Date Range" />
                                                <!-- <select class="js-example-basic-single form-control" Placeholder="Select Date Time..." onchange="myFunctionExp5()" name="expenses_dateTime" id="expenses_dateTime">
                                                    <option readonly selected></option>
                                                    <?php
                                                    $myrow = $obj->fetch_record_c("expenses_report_list");
                                                    foreach ($myrow as $row) {
                                                    ?>
                                                        <option value="<?php echo $row["expenses_dateTime"]; ?>"><?php echo $row["expenses_dateTime"]; ?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select> -->
                                            </div>
                                        </div>
                                        <div class="col-md-2 d-none d-xl-block" style="float:right;">
                                            <?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("Inventory - Consumptions", "Create") == true) { ?>
                                                <a href="add-inventory-consumptions.php" class="btn bg-primary float-right" style="color:#fff ;"><i class="fe fe-plus"> Add Consumption</i></a>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="table-responsive">
                                                    <table id="example" class="datatable table table-hover table-center mb-0">
                                                        <thead>
                                                            <tr>
                                                                <th>Item</th>
                                                                <th>Category</th>
                                                                <th>Batch</th>
                                                                <th>Supplier</th>
                                                                <th>Manufacturer</th>
                                                                <th>Cost</th>
                                                                <th>Consumed Quantity</th>
                                                                <th>Amount</th>
                                                                <th>Type</th>
                                                                <th class="text-right">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="example">
                                                            <?php
                                                            $where = array("is_deleted" =>  '0');
                                                            $myrow = $obj->select_record_where("consumption", $where);
                                                            foreach ($myrow as $value) {
                                                                $where = array("inventory_item_name_id" =>  $value["consumption_item"]);
                                                                $whereBatch = array("inventory_batch" =>  $value["consumption_batch"]);
                                                                $inventoryData = $obj->select_record_where_more("inventory", $where, $whereBatch);
                                                                foreach ($inventoryData as $data) {
                                                                    $where = array("inventory_id" =>  $data["inventory_id"]);
                                                                    $inventoryPaymentData = $obj->select_record_where("inventory_payment", $where);
                                                                    foreach ($inventoryPaymentData as $paymentData) {
                                                            ?>
                                                                        <tr>
                                                                            <td><?php echo $data["inventory_item_name"]; ?></td>
                                                                            <td><?php echo $data["inventory_category_name"]; ?></td>
                                                                            <td><?php echo $value["consumption_batch"]; ?></td>
                                                                            <td><?php echo $paymentData["inventory_supplier_name"]; ?></td>
                                                                            <td><?php echo $value["consumption_item"]; ?></td>
                                                                            <td><?php echo $data["inventory_cost"]; ?></td>
                                                                            <td><?php echo $value["consumption_quantity"]; ?></td>
                                                                            <td><?php echo $data["inventory_cost"] * $value["consumption_quantity"]; ?></td>
                                                                            <td><?php echo $value["consumption_type"]; ?></td>
                                                                            <td class="text-right">
                                                                                <div class="dropdown dropdown-action">
                                                                                    <!-- Delete Modal -->
                                                                                    <div class="modal fade" id="exampleModal1-<?php echo $value["consumption_id"]; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel-<?php echo  $value["consumption_id"]; ?>" aria-hidden="true">
                                                                                        <div class="modal-dialog modal-dialog-centered text-center" role="document">
                                                                                            <div class="modal-content">
                                                                                                <div class="modal-header">
                                                                                                    <h5 class="modal-title" id="exampleModalLabel-<?php echo  $value["consumption_id"]; ?>">Delete</h5>
                                                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                        <span aria-hidden="true">&times;</span>
                                                                                                    </button>
                                                                                                </div>
                                                                                                <div class="modal-body">
                                                                                                    <div class="form-content p-2">
                                                                                                        <input type="hidden" value="<?php echo  $value["consumption_id"]; ?>">
                                                                                                        <h4 class="modal-title">Delete</h4>
                                                                                                        <p class="mb-4">Are you sure want to delete?</p>
                                                                                                        <button class="btn btn-primary"><a href="action.php?delete_consumption=1&DeleteConsumptionID=<?php echo $value["consumption_id"]; ?>" style="color: #fff;"><i class="fa fa-trash-o m-r-5" style="color: #fff;"></i>Delete</a></button>
                                                                                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <!-- Delete Modal -->

                                                                                    <a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
                                                                                    <div class="dropdown-menu dropdown-menu-right">
                                                                                        <a class="dropdown-item" href="add-inventory-consumptions.php?update_consumption_item=1&update_consumption_item_id=<?php echo $value["consumption_id"]; ?>"><i class="fa fa-pencil m-r-5"></i> Edit</a>
                                                                                        <a href="#" class="dropdown-item" data-toggle="modal" data-target="#exampleModal1-<?php echo  $value["consumption_id"]; ?>"><i class="fa fa-trash-o m-r-5"></i> Delete</a>
                                                                                    </div>
                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                            <?php }
                                                                }
                                                            } ?>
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



    <!-- jQuery -->
    <!-- <script src="assets/js/jquery-3.2.1.min.js"></script> -->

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
    <script src="assets/js/inventory-consumption.js"></script>

</body>

</html>