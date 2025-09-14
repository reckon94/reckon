<?php
include "action.php";
$obj->checkLoggedIn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Reckon - Inventory List Page</title>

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

    <!-- Style Sheet -->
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
                                        <h3 class="page-title" style="font-weight:800 ;">Inventory</h3>
                                    </div>
                                    <div class="col-sm-5 d-none d-xl-block">
                                        <?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("Inventory - Supplier", "Create") == true) { ?>
                                            <a class="" href="add-inventory.php"><button type="button" style="color:#fff;" class="btn bg-primary float-right"><i class="fe fe-plus"> Add Inventory </i></button></a>
                                        <?php } ?>
                                    </div>
                                </div>

                                <!-- Add Customer Modal -->
                                <?php require 'assets/modal/suppliers-modal.php'; ?>
                                <!-- Add Customer Modal -->


                                <div class="row pt-2">
                                    <div class="col-md-12">
                                        <div class="table-responsive">
                                            <?php
                                            $where = array("is_deleted" =>  '0');
                                            $myRow = $obj->select_record_where("inventory", $where);
                                            $uniqueIds = (array_unique(array_column($myRow, 'inventory_id')));
                                            //var_dump($uniqueIds);
                                            foreach ($uniqueIds as $uniqueId) {
                                                //echo($uniqueId."<br>");
                                                $whereResult = array("inventory_id" => $uniqueId);
                                                $result = $obj->select_record_where("inventory", $whereResult);
                                            ?>
                                                <table class="inventoryTable table table-hover table-center mb-0">
                                                    <thead>
                                                        <tr class="bg-primary" style="height:50px;">
                                                            <?php foreach ($result as $v) {

                                                                $where = array("inventory_id" => $v["inventory_id"]);
                                                                $myData = $obj->select_record_where("inventory_payment", $where);
                                                                //die();
                                                            ?>
                                                                <?php foreach ($myData as $val) { ?>
                                                                    <td style="color: #fff;">Supplier Name:<?php echo $val["inventory_supplier_name"]; ?></td>
                                                                    <th></th>
                                                                    <th></th>
                                                                    <th></th>
                                                                    <th></th>
                                                                    <th></th>
                                                                    <th></th>
                                                                    <th></th>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td class="" style="float: right; display: flex;">
                                                                        <a class="" style="color: #fff;" href="add-inventory.php?updateInventory=&updateInventoryId=<?php echo $v["inventory_id"]; ?>"><i class="fa fa-pencil m-r-5"></i></a>
                                                                        <a href="#" style="color: #fff;" class="" data-toggle="modal" data-target="#exampleModal1-<?php echo $v["inventory_id"]; ?>"><i class="fa fa-trash-o m-r-5"></i></a>
                                                                    </td>
                                                            <?php }
                                                                break;
                                                            } ?>
                                                        </tr>
                                                        <tr>
                                                            <th>Item</th>
                                                            <th>Category</th>
                                                            <th>Batch</th>
                                                            <th>Cost</th>
                                                            <th>Quantity</th>
                                                            <th>Amount</th>
                                                            <th>Discount</th>
                                                            <th>Tax</th>
                                                            <th>Sale Price</th>
                                                            <th>Expiry Date</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        foreach ($result as $value) {
                                                        ?>
                                                            <tr>
                                                                <td><?php echo $value["inventory_item_name"]; ?></td>
                                                                <td><?php echo $value["inventory_category_name"]; ?></td>
                                                                <td><?php echo $value["inventory_batch"]; ?></td>
                                                                <td><?php echo $value["inventory_cost"]; ?></td>
                                                                <td><?php echo $value["inventory_quantity"]; ?></td>
                                                                <td><?php echo $value["inventory_amount"]; ?></td>
                                                                <td><?php echo $value["inventory_discount"]; ?></td>
                                                                <td><?php echo $value["inventory_tax"]; ?></td>
                                                                <td><?php echo $value["inventory_selling_price"]; ?></td>
                                                                <td><?php echo $value["inventory_exp_date"]; ?></td>
                                                                <td class="text-right">
                                                                    <div class="dropdown dropdown-action">
                                                                        <!-- Modal -->
                                                                        <div class="modal fade" id="exampleModal-<?php echo $value["inventory_id"]; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel-<?php echo $value["inventory_id"]; ?>" aria-hidden="true">
                                                                            <div class="modal-dialog modal-dialog-centered text-center" role="document">
                                                                                <div class="modal-content">
                                                                                    <div class="modal-header">
                                                                                        <h5 class="modal-title" id="exampleModalLabel-<?php echo $value["inventory_id"]; ?>">Delete</h5>
                                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                            <span aria-hidden="true">&times;</span>
                                                                                        </button>
                                                                                    </div>
                                                                                    <div class="modal-body">
                                                                                        <div class="form-content p-2">
                                                                                            <input type="hidden" value="<?php echo $value["inventory_id"]; ?>">
                                                                                            <h4 class="modal-title">Delete</h4>
                                                                                            <p class="mb-4">Are you sure want to delete?</p>
                                                                                            <button class="btn btn-primary"><a href="action.php?delete_user=1&ID=<?php echo $value["inventory_id"] ?>" style="color: #fff;"><i class="fa fa-trash-o m-r-5" style="color: #fff;"></i>Delete</a></button>
                                                                                            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
                                                                        <div class="dropdown-menu dropdown-menu-right">
                                                                            <a class="dropdown-item" href="add-user.php?update_user=1&ID=<?php echo $value["inventory_id"]; ?>"><i class="fa fa-pencil m-r-5"></i> Print</a>
                                                                            <a href="#" class="dropdown-item" data-toggle="modal" data-target="#exampleModal-<?php echo $value["inventory_id"]; ?>"><i class="fa fa-trash-o m-r-5"></i> Print Barcode</a>
                                                                            <!-- <a class="dropdown-item" data-toggle="modal" href="#delete_modal"><i class="fa fa-trash-o m-r-5"></i> Delete</a> -->
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <!-- Delete Modal -->
                                                                <div class="modal fade" id="exampleModal1-<?php echo $value["inventory_id"]; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel-<?php echo  $value["inventory_id"]; ?>" aria-hidden="true">
                                                                    <div class="modal-dialog modal-dialog-centered text-center" role="document">
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <h5 class="modal-title" id="exampleModalLabel-<?php echo  $value["inventory_id"]; ?>">Delete</h5>
                                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                    <span aria-hidden="true">&times;</span>
                                                                                </button>
                                                                            </div>
                                                                            <div class="modal-body">
                                                                                <div class="form-content p-2">
                                                                                    <input type="hidden" value="<?php echo ($value["inventory_id"]); ?>">
                                                                                    <h4 class="modal-title">Delete</h4>
                                                                                    <p class="mb-4">Are you sure want to delete?</p>
                                                                                    <button class="btn btn-primary"><a href="action.php?delete_inventory=&DeleteInventoryId=<?php echo $value["inventory_id"]; ?>" style="color: #fff;"><i class="fa fa-trash-o m-r-5" style="color: #fff;"></i>Delete</a></button>
                                                                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!-- Delete Modal -->
                                                            </tr>
                                                        <?php } ?>
                                                    </tbody>
                                                </table>
                                            <?php } ?>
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
    <script src="assets/js/jquery-3.2.1.min.js"></script>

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