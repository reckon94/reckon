<?php
include "action.php";
$obj->checkLoggedIn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Reckon - Add Expenses Category List Page</title>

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


    <!-- Select Jquery-->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
	<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
	<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script> -->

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
                    <div class="col-sm-7 col-md-7 col-lg-4 col-auto">
                        <h3 class="page-title" style="color:#4E4E4E; font-weight:600;  box-shadow: 8px 3px 3px lightblue;">Add Expenses Category</h3>
                    </div>
                </div>
                <div class="row pt-3">
                    <div class="col-md-12">
                        <?php
                        if (isset($_GET["update_expenses_category_list"])) {
                            $id = $_GET["ID"];
                            //Category
                            $where = array("c_id" => $id);
                            $expensesCategoryRow = $obj->select_record("expenses_category_list", $where);
                            //Sub Category
                            $where = array("c_id" => $id);
                            $expensesSubCategoryRow = $obj->select_record("expenses_subcategory_list", $where);
                        ?>
                            <form action="action.php" method="POST">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="row pt-2">
                                                    <div class="col-sm-6">
                                                        <label for="Category" style="font-weight: 800;">Category</label>
                                                        <div class="row">
                                                            <div class="col-sm-10 col-md-10 col-lg-12">
                                                                <div class="input-group">
                                                                    <select name="category" id="category" class="js-example-basic-single form-control" required>
                                                                        <option value="<?php echo $expensesCategoryRow["Category"]; ?>" ><?php echo $expensesCategoryRow["Category"] ?></option>
                                                                        <?php
                                                                        $myrow = $obj->fetch_record_c("expenses_category_list");
                                                                        foreach ($myrow as $categoryList) {

                                                                        ?>
                                                                            <option value="<?php echo $categoryList["Category"]; ?>"><?php echo $categoryList["Category"]; ?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                                    <input type="hidden" value="<?php echo $expensesCategoryRow["c_id"]; ?>" name="expensesCategoryId">
                                                                    <span> <button type="button" class="btn bg-primary collapsible" style="color:#fff;" data-toggle="modal" data-target="#addCategoryModal"><i class="fa fa-plus"></i></button></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <input type="hidden" value="<?php echo $expensesSubCategoryRow["s_id"]; ?>" name="expensesSubCategoryId">
                                                        <label for="subCategory" style="font-weight: 800;"><i></i>Sub Category</label>
                                                        <input type="text" class="form-control" value="<?php echo $expensesSubCategoryRow["subCategory"]; ?>" name="subCategory" id="subCategory" placeholder="Sub Category" required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12 text-right mb-4">
                                        <div class="btn-group shadow-0" role="group">
                                            <button class="btn bg-primary btn-block btn-lg login-btn" style="color: #fff;" type="submit" name="update_expenses_category_list"> Update </button>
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
                                                <div class="row pt-2">
                                                    <div class="col-sm-6">
                                                        <label for="Category" style="font-weight: 800;">Category</label>
                                                        <div class="row">
                                                            <div class="col-sm-10 col-md-10 col-lg-12">
                                                                <div class="input-group">
                                                                    <select name="category" id="category" class="js-example-basic-single form-control" required>
                                                                        <option value="" aria-readonly="true">Add Category</option>
                                                                        <?php
                                                                        $where = array("is_deleted" => '0');
                                                                        $myrow = $obj->select_record_where("expenses_category_list",$where);
                                                                        foreach ($myrow as $categoryList) {

                                                                        ?>
                                                                            <option value="<?php echo $categoryList["Category"]; ?>"><?php echo $categoryList["Category"]; ?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                                    <span> <button type="button" class="btn bg-primary collapsible" style="color:#fff;" data-toggle="modal" data-target="#addCategoryModal"><i class="fa fa-plus"></i></button></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <label for="subCategory" style="font-weight: 800;"><i></i>Sub Category</label>
                                                        <input type="text" class="form-control" name="subCategory" id="subCategory" placeholder="Sub Category" required>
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
                                            <button class="btn bg-primary btn-block btn-lg login-btn" style="color: #fff;" type="submit" name="add_expenses_category_list"> Save </button>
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


        <!-- Add Category Modal -->
        <div class="modal custom-modal fade none-border" id="addCategoryModal">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Add Category</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    </div>
                    <div class="modal-body">
                        <form action="action.php" method="POST">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="addCategory">Add Category</label>
                                            <input type="text" class="form-control" name="addCategory" id="addCategory" placeholder="Add Category" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="justify-content-end">
                                    <button class="btn bg-primary btn-sm" style="color:#fff;" name="addCategoryName" id="addCategoryName">Add Category</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer justify-content-end">
                        <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Add Category Modal -->


        <!-- Add Customer Modal -->
        <?php  require 'assets/modal/customer-modal.php'; ?>
        <!-- Add Customer Modal-->
        
    </div>
    <!-- /Main Wrapper -->



    <!--Dropdown Selection-->
    <script>
        // In your Javascript (external .js resource or <script> tag)
        $(document).ready(function() {
            $('.js-example-basic-single').select2();
        });
    </script>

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
</html>