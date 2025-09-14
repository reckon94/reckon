<?php
include "action.php";
$obj->checkLoggedIn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Reckon - Expenses Category List Page</title>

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
                <div class="page-header">
                    <div class="row">
                        <div class="col-sm-7 col-md-4 col-auto">
                            <h3 class="page-title" style="color:#4E4E4E; font-weight:600;  box-shadow: 8px 3px 3px lightblue;">Expenses Category</h3>
                        </div>
                    </div>
                </div>
                <!-- /Page Header -->

                <!--User Tabs-->
                <div class="row">
                    <div class="col-md-12 col-xs-6">
                        <div class="card" style="box-shadow: 10px 10px 5px lightblue;">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4 col-xl-12 d-none d-xl-block" style="float:right ;">
                                    <?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("Setting - Expenses Category", "Create") == true) { ?>
                                        <a href="add-expenses-category.php" class="btn bg-primary float-right mt-2" style="color:#fff ;"><i class="fe fe-plus"> Add Expenses Category</i></a>
                                    <?php } ?>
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
                                                                <th>Category</th>
                                                                <th>Sub Category</th>
                                                                <th class="text-right">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $sql = "SELECT expenses_category_list.Category,expenses_subcategory_list.subCategory,expenses_subcategory_list.s_id
                                                            FROM expenses_category_list
                                                            LEFT JOIN expenses_subcategory_list ON expenses_category_list.c_id = expenses_subcategory_list.c_id 
                                                            where expenses_category_list.BusniessId = $_SESSION[User] and expenses_subcategory_list.BusniessId = $_SESSION[User] 
                                                            And expenses_subcategory_list.is_deleted = 0
                                                            ORDER BY expenses_category_list.Category;";
                                                            $query = mysqli_query($obj->conn, $sql);
                                                            while ($tabelrow = mysqli_fetch_assoc($query)) {

                                                            ?>
                                                                <tr>
                                                                    <td><?php echo $tabelrow["Category"]; ?></td>
                                                                    <td><?php echo $tabelrow["subCategory"]; ?></td>
                                                                    <td class="text-right">
                                                                        <div class="dropdown dropdown-action">
                                                                            <!-- Modal -->
                                                                            <div class="modal fade" id="exampleModal-<?php echo $tabelrow["s_id"]; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel-<?php echo $tabelrow["s_id"]; ?>" aria-hidden="true">
                                                                                <div class="modal-dialog modal-dialog-centered text-center" role="document">
                                                                                    <div class="modal-content">
                                                                                        <div class="modal-header">
                                                                                            <h5 class="modal-title" id="exampleModalLabel-<?php echo $tabelrow["s_id"]; ?>">Delete</h5>
                                                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                <span aria-hidden="true">&times;</span>
                                                                                            </button>
                                                                                        </div>
                                                                                        <div class="modal-body">
                                                                                            <div class="form-content p-2">
                                                                                                <input type="hidden" value="<?php echo $tabelrow["s_id"]; ?>">
                                                                                                <h4 class="modal-title">Delete</h4>
                                                                                                <p class="mb-4">Are you sure want to delete?</p>
                                                                                                <button class="btn btn-primary"><a href="action.php?delete_subCategory=1&subCategoryId=<?php echo $tabelrow["s_id"]; ?>" style="color: #fff;"><i class="fa fa-trash-o m-r-5" style="color: #fff;"></i>Delete</a></button>
                                                                                                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
                                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                            <?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("Setting - Expenses Category", "Update") == true) { ?>
                                                                                <a class="dropdown-item" href="#=<?php echo $tabelrow["s_id"]; ?>"><i class="fa fa-pencil m-r-5"></i> Edit</a>
                                                                            <?php } ?>
                                                                            <?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("Setting - Expenses Category", "Delete") == true) { ?>
                                                                                <a href="#" class="dropdown-item" data-toggle="modal" data-target="#exampleModal-<?php echo $tabelrow["s_id"]; ?>"><i class="fa fa-trash-o m-r-5"></i> Delete</a>
                                                                            <?php } ?>
                                                                                <!-- <a class="dropdown-item" data-toggle="modal" href="#delete_modal"><i class="fa fa-trash-o m-r-5"></i> Delete</a> -->
                                                                            </div>
                                                                        </div>
                                                                    </td>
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
                <?php  require 'assets/modal/customer-modal.php'; ?>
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