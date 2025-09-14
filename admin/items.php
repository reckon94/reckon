<?php
include "action.php";
$obj->checkLoggedIn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Reckon - Inventory Items List Page</title>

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

    <!-- Main CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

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


                <!-- Page Header -->
                <div class="page-header">
                    <div class="row">
                        <div class="col-xl-3 col-sm-7 col-auto">
                            <h3 class="page-title" style="color:#4E4E4E; font-weight:600;  box-shadow: 8px 3px 3px lightblue;">Inventory Items</h3>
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
                                                <select class="select form-control" Placeholder="Select Type" id="inventory_item" onchange="myFunctionExp1()" name="inventory_item">
                                                    <option readonly selected disabled>Select Type</option>
                                                    <?php
                                                    $where = array("is_deleted" =>  '0');
                                                    $myrow = ($obj->select_dropdown_record_where("item_type", "inventory_item", $where));
                                                    foreach ($myrow as $row) {
                                                    ?>
                                                        <option value="<?php echo $row["item_type"]; ?>"><?php echo $row["item_type"]; ?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-4 col-md-2">
                                            <div class="form-group">
                                                <select class="select form-control" Placeholder="Select Category" name="item_category" id="item_category" onchange="myFunctionExp2()">
                                                    <option readonly selected disabled>Select Category</option>
                                                    <?php
                                                    $where = array("is_deleted" =>  '0');
                                                    $myrow = $obj->select_dropdown_record_where("item_category", "inventory_item", $where);
                                                    foreach ($myrow as $row) {
                                                    ?>
                                                        <option value="<?php echo $row["item_category"]; ?>"><?php echo $row["item_category"]; ?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-4 col-md-2">
                                            <div class="form-group">
                                                <select class="select form-control" Placeholder="Select Supplier" name="item_supplier" id="item_supplier" onchange="myFunctionExp3()">
                                                    <option readonly selected disabled>Select Supplier</option>
                                                    <?php
                                                    $where = array("is_deleted" =>  '0');
                                                    $myrow = $obj->select_dropdown_record_where("item_supplier", "inventory_item", $where);
                                                    foreach ($myrow as $row) {
                                                    ?>
                                                        <option value="<?php echo $row["item_supplier"]; ?>"><?php echo $row["item_supplier"]; ?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-2">
                                            <div class="form-group">
                                                <select class="select form-control" Placeholder="Select Manufacturer" name="item_manufacturer" id="item_manufacturer" onchange="myFunctionExp4()">
                                                    <option readonly selected disabled>Select Manufacturer</option>
                                                    <?php
                                                    $where = array("is_deleted" =>  '0');
                                                    $myrow = $obj->select_dropdown_record_where("item_manufacturer", "inventory_item", $where);
                                                    foreach ($myrow as $row) {
                                                    ?>
                                                        <option value="<?php echo $row["item_manufacturer"]; ?>"><?php echo $row["item_manufacturer"]; ?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4 d-none d-xl-block" style="float:right;">
                                            <?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("Items", "Create") == true) { ?>
                                                <a href="inventory-add-items.php" class="btn bg-primary float-right" style="color:#fff ;"><i class="fe fe-plus"> Add Items</i></a>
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
                                                                <th>Avatar</th>
                                                                <th>Item Name</th>
                                                                <th>Type</th>
                                                                <th>Category</th>
                                                                <th>Supplier</th>
                                                                <th>Manufacturer</th>
                                                                <th>Price</th>
                                                                <th>Purchased Quantity</th>
                                                                <th>Available Quantity</th>
                                                                <th>Consumed Quantity</th>
                                                                <th>Issued Quantity</th>
                                                                <th>Expired Stock (Qty)</th>
                                                                <th>Reorder Level</th>
                                                                <th class="text-right">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="example">
                                                            <?php
                                                            $where = array("is_deleted" =>  '0');
                                                            $myrow = $obj->select_record_where("inventory_item", $where); 
                                                            foreach ($myrow as $tabelrow) {
                                                                $getQuantity = array("is_deleted" => '0');
                                                                $getQuantityWhere = array("inventory_item_name" => $tabelrow["item_name"]);
                                                                $getData = $obj->sum_record_where_more("inventory", "inventory_quantity", $getQuantity, $getQuantityWhere);
                                                                $getConsumedQty = array("consumption_item" => $tabelrow["inventory_item_id"]);
                                                                $getQty = $obj->sum_record_where("consumption", "consumption_quantity", $getConsumedQty);
                                                                    // foreach ($getQty as $qty) {}
                                                            ?>
                                                                <tr>
                                                                    <td>
                                                                        <h2 class="table-avatar">
                                                                            <a href="profile.html" class="avatar avatar-sm mr-2"><img class="avatar-img rounded-circle" src="./image/<?php echo $tabelrow["item_image"]; ?>" alt="User Image"></a>
                                                                            <!-- <a href="profile.html">Dr. Ruby Perrin</a> -->
                                                                        </h2>
                                                                    </td>
                                                                    <td><?php echo $tabelrow["item_name"]; ?></td>
                                                                    <td><?php echo $tabelrow["item_type"]; ?></td>
                                                                    <td><?php echo $tabelrow["item_category"]; ?></td>
                                                                    <td><?php echo $tabelrow["item_supplier"]; ?></td>
                                                                    <td><?php echo $tabelrow["item_manufacturer"]; ?></td>
                                                                    <td><?php echo $tabelrow["item_price"]; ?></td>
                                                                    <?php foreach ($getData as $dd) { ?>    
                                                                    <td><?php if($dd["total_quantity"] != '0'){ echo $dd["total_quantity"];}?></td>
                                                                    <?php } ?>
                                                                    <td><?php echo "Null" ?></td>
                                                                    <td><?php echo "Null" ?></td>
                                                                    <td><?php echo "Null" ?></td>
                                                                    <td><?php echo "Null" ?></td>
                                                                    <td><?php echo $tabelrow["item_reorder_level"]; ?></td>
                                                                    <td class="text-right">
                                                                        <div class="dropdown dropdown-action">
                                                                            <!-- Delete Modal -->
                                                                            <div class="modal fade" id="exampleModal1-<?php echo $tabelrow["inventory_item_id"]; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel-<?php echo  $tabelrow["inventory_item__id"]; ?>" aria-hidden="true">
                                                                                <div class="modal-dialog modal-dialog-centered text-center" role="document">
                                                                                    <div class="modal-content">
                                                                                        <div class="modal-header">
                                                                                            <h5 class="modal-title" id="exampleModalLabel-<?php echo  $tabelrow["inventory_item_id"]; ?>">Delete</h5>
                                                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                <span aria-hidden="true">&times;</span>
                                                                                            </button>
                                                                                        </div>
                                                                                        <div class="modal-body">
                                                                                            <div class="form-content p-2">
                                                                                                <input type="hidden" value="<?php echo  $tabelrow["inventory_item_id"]; ?>">
                                                                                                <input type="hidden" name="hidden_item_id" value="<?php echo  $tabelrow["item_id"]; ?>">
                                                                                                <h4 class="modal-title">Delete</h4>
                                                                                                <p class="mb-4">Are you sure want to delete?</p>
                                                                                                <button class="btn btn-primary"><a href="action.php?delete_inventory_item=<?php echo $tabelrow["item_id"]; ?>&DeleteItemID=<?php echo $tabelrow["inventory_item_id"]; ?>" style="color: #fff;"><i class="fa fa-trash-o m-r-5" style="color: #fff;"></i>Delete</a></button>
                                                                                                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <!-- Delete Modal -->

                                                                            <a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
                                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                                <a class="dropdown-item" href="inventory-add-items.php?update_inventory_item=<?php echo $tabelrow["item_id"]; ?>&update_inventory_item_id=<?php echo $tabelrow["inventory_item_id"]; ?>"><i class="fa fa-pencil m-r-5"></i> Edit</a>
                                                                                <a href="#" class="dropdown-item" data-toggle="modal" data-target="#exampleModal1-<?php echo $tabelrow["inventory_item_id"]; ?>"><i class="fa fa-trash-o m-r-5"></i> Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            <?php } ?>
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
    <script src="assets/js/items.js"></script>

</body>

</html>