<?php
include "action.php";
$obj->checkLoggedIn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Reckon - Inventory Supplier List Page</title>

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

    <!-- DataTYables CSS -->
    <link rel="stylesheet" href="assets/plugins/datatables/datatables.min.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- JQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

    <?php include "style.php"; ?>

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

                <!--Header-->
                <?php include("upper-header.php"); ?>
                <!-- /Header -->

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
                                        <h3 class="page-title" style="font-weight:800 ;">Supplier</h3>
                                    </div>
                                    <div class="col-sm-5 d-none d-xl-block">
                                        <?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("Inventory - Supplier", "Create") == true) { ?>
                                            <a class="" data-toggle="modal" href="#add_supplier_modal"><button type="button" style="color:#fff;" class="btn bg-primary float-right"><i class="fe fe-plus"> Add Supplier </i></button></a>
                                        <?php } ?>
                                    </div>
                                </div>

                                <!-- Add Supplier Modal -->
                                <?php require 'assets/modal/suppliers-modal.php'; ?>
                                <!-- Add Supplier Modal -->


                                <div class="row pt-2">
                                    <div class="col-md-12">
                                        <div class="table-responsive">
                                            <table id="example" class="datatable table table-hover table-center mb-0">
                                                <thead>
                                                    <tr>
                                                        <th style="display: none;">Id</th>
                                                        <th>Supplier Name</th>
                                                        <th>Phone</th>
                                                        <th>Address</th>
                                                        <th>NTN</th>
                                                        <th>SLA Date</th>
                                                        <th>Created Date</th>
                                                        <th class=text-right>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $where = array("is_deleted" =>  '0');
                                                    $myrow = $obj->select_record_where("supplier", $where);
                                                    foreach ($myrow as $tabelrow) {
                                                    ?>
                                                        <tr>
                                                            <td style="display: none;"><?php echo $tabelrow["supplier_id"]; ?></td>
                                                            <td><?php echo $tabelrow["supplier_name"]; ?></td>
                                                            <td><?php echo $tabelrow["supplier_contact"]; ?></td>
                                                            <td><?php echo $tabelrow["supplier_address"]; ?></td>
                                                            <td><?php echo $tabelrow["supplier_ntn"]; ?></td>
                                                            <td><?php echo $tabelrow["supplier_sla_date"]; ?></td>
                                                            <td><?php echo $tabelrow["supplier_created_date"]; ?></td>
                                                            <td class="text-right">
                                                                <div class="dropdown dropdown-action">
                                                                    <!-- Delete Modal -->
                                                                    <div class="modal fade" id="exampleModal1-<?php echo $tabelrow["supplier_id"]; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel-<?php echo  $tabelrow["supplier_id"]; ?>" aria-hidden="true">
                                                                        <div class="modal-dialog modal-dialog-centered text-center" role="document">
                                                                            <div class="modal-content">
                                                                                <div class="modal-header">
                                                                                    <h5 class="modal-title" id="exampleModalLabel-<?php echo  $tabelrow["supplier_id"]; ?>">Delete</h5>
                                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                        <span aria-hidden="true">&times;</span>
                                                                                    </button>
                                                                                </div>
                                                                                <div class="modal-body">
                                                                                    <div class="form-content p-2">
                                                                                        <input type="hidden" value="<?php echo  $tabelrow["supplier_id"]; ?>">
                                                                                        <h4 class="modal-title">Delete</h4>
                                                                                        <p class="mb-4">Are you sure want to delete?</p>
                                                                                        <button class="btn btn-primary"><a href="action.php?delete_supplier=1&DeleteSupplierID=<?php echo $tabelrow["supplier_id"]; ?>" style="color: #fff;"><i class="fa fa-trash-o m-r-5" style="color: #fff;"></i>Delete</a></button>
                                                                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <!-- Delete Modal -->

                                                                    <!-- Update Suppler Modal -->
                                                                    <div class="modal fade" id="update_supplier_modal-<?php echo $tabelrow["supplier_id"]; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel-<?php echo  $tabelrow["supplier_id"]; ?>" aria-hidden="true">
                                                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                                                            <div class="modal-content">
                                                                                <div class="modal-header">
                                                                                    <h5 class="modal-title" id="update_supplier_modal-<?php echo $tabelrow["supplier_id"]; ?>">Update Supplier</h5>
                                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                        <span aria-hidden="true">&times;</span>
                                                                                    </button>
                                                                                </div>
                                                                                <div class="modal-body">
                                                                                    <div class="form-content p-1">
                                                                                        <?php
                                                                                        $whereSupplierId = array("supplier_id" => $tabelrow['supplier_id']);
                                                                                        $whereSupplierDeleted = array("is_deleted" => 0);
                                                                                        $supplierData = $obj->select_record_where_more("supplier", $whereSupplierId, $whereSupplierDeleted);
                                                                                        foreach ($supplierData as $supplierDataValue) {
                                                                                        ?>
                                                                                            <form action="action.php" method="POST">
                                                                                                <div class="">
                                                                                                    <div class="">
                                                                                                        <div class="row text-left">
                                                                                                            <div class="col-md-12">
                                                                                                                <div class="row pt-1">
                                                                                                                    <div class="col-sm-6">
                                                                                                                        <label for="supplierName" style="font-weight: 600;"><i></i>Supplier Name</label>
                                                                                                                        <input type="hidden" value="<?php echo $tabelrow["supplier_id"]; ?>" name="s_id">
                                                                                                                        <input type="text" class="form-control" value="<?php echo $supplierDataValue["supplier_name"]; ?>" name="updateSupplierName" id="updateSupplierName">
                                                                                                                    </div>
                                                                                                                    <div class="col-sm-6">
                                                                                                                        <label for="supplierPhone" style="font-weight: 600;">Contact Number</label>
                                                                                                                        <input type="text" class="txtnumber form-control" value="<?php echo $supplierDataValue["supplier_contact"]; ?>" maxlength="12" id="updateSupplierPhone" name="updateSupplierPhone" required>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                                <div class="row pt-4">
                                                                                                                    <div class="col-sm-6">
                                                                                                                        <label for="supplierAddress" style="font-weight: 600;">Address</label>
                                                                                                                        <input type="text" class="form-control" value="<?php echo $supplierDataValue["supplier_address"]; ?>" id="updateSupplierAddress" name="updateSupplierAddress" required>
                                                                                                                    </div>
                                                                                                                    <div class="col-sm-6">
                                                                                                                        <label for="supplierNTN" style="font-weight: 600;"><i></i>NTN</label>
                                                                                                                        <input type="number" class="form-control" value="<?php echo $supplierDataValue["supplier_ntn"]; ?>" id="updateSupplierNTN" name="updateSupplierNTN" required>
                                                                                                                    </div>

                                                                                                                </div>
                                                                                                                <div class="row pt-4">
                                                                                                                    <div class="col-sm-6">
                                                                                                                        <label for="supplierSLA" style="font-weight: 600;">SLA Date</label>
                                                                                                                        <input type="date" class="form-control" value="<?php echo $supplierDataValue["supplier_sla_date"]; ?>" id="updateSupplierSLA" name="updateSupplierSLA" required>
                                                                                                                    </div>
                                                                                                                    <div class="col-sm-6">
                                                                                                                        <label for="supplierCreated" style="font-weight: 600;">Created Date</label>
                                                                                                                        <input type="date" class="form-control" value="<?php echo $supplierDataValue["supplier_created_date"]; ?>" id="updateSupplierCreated" name="updateSupplierCreated" required>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="modal-footer row mt-3">
                                                                                                    <div class="col-sm-12 text-right mb-1">
                                                                                                        <div class="btn-group shadow-0" role="group">
                                                                                                            <input class="btn bg-primary" type="submit" style="color:#fff ;" name="updateSupplierID" value="Update"></input>
                                                                                                            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </form>
                                                                                        <?php } ?>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <!-- Update Supplier -->


                                                                    <a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
                                                                    <div class="dropdown-menu dropdown-menu-right">
                                                                        <a href="#" class="dropdown-item" data-toggle="modal" data-target="#update_supplier_modal-<?php echo $tabelrow["supplier_id"]; ?>"><i class="fa fa-pencil m-r-5"></i> Edit </a>
                                                                        <a href="#" class="dropdown-item" data-toggle="modal" data-target="#exampleModal1-<?php echo  $tabelrow["supplier_id"]; ?>"><i class="fa fa-trash-o m-r-5"></i> Delete</a>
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
                <!--User Tabs-->


                <!-- Add Customer Modal -->
                <?php require 'assets/modal/customer-modal.php'; ?>
                <!-- Add Customer Modal-->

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

        searchBtn.addEventListener("click", () => { // Sidebar open when you click on the search icon
            sidebar.classList.toggle("open");
            menuBtnChange(); //calling the function(optional)
        });

        // following are the code to change sidebar button(optional)
        function menuBtnChange() {
            if (sidebar.classList.contains("open")) {
                closeBtn.classList.replace("bx-menu", "bx-menu-alt-right"); //replacing the icons class
            } else {
                closeBtn.classList.replace("bx-menu-alt-right", "bx-menu"); //replacing the icons class
            }
        }
    </script>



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

</body>

</html>