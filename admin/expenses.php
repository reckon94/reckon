<?php
include "action.php";
$obj->checkLoggedIn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Reckon - Expenses List Page</title>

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

    <!-- Select2 -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css">


    <!-- DatePicker-->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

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
                        <div class="col-xl-3 col-sm-7 col-auto">
                            <h3 class="page-title" style="color:#4E4E4E; font-weight:600;  box-shadow: 8px 3px 3px lightblue;">Expenses Report</h3>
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
                                                <select class="js-example-basic-single form-control" Placeholder="Select category..." id="expensesCategory" onchange="myFunctionExp1()" name="expensesCategory">
                                                    <option readonly selected Placeholder="Select category..."></option>
                                                    <?php
                                                    $where = array("is_deleted" =>  '0');
                                                    $myrow = $obj->select_record_where("expenses_report_list", $where);
                                                    foreach ($myrow as $row) {
                                                    ?>
                                                        <option value="<?php echo $row["expenses_category"]; ?>"><?php echo $row["expenses_category"]; ?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-4 col-md-2">
                                            <div class="form-group">
                                                <select class="js-example-basic-single form-control" Placeholder="Select Sub Category..." name="expensesSubCategory" id="expensesSubCategory" onchange="myFunctionExp2()">
                                                    <option readonly selected></option>
                                                    <?php
                                                    $where = array("is_deleted" =>  '0');
                                                    $myrow = $obj->select_record_where("expenses_report_list", $where);
                                                    foreach ($myrow as $row) {
                                                    ?>
                                                        <option value="<?php echo $row["expenses_sub_category"]; ?>"><?php echo $row["expenses_sub_category"]; ?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-4 col-md-2">
                                            <div class="form-group">
                                                <select class="js-example-basic-single form-control" Placeholder="Select Type..." name="expenses_type" id="expenses_type" onchange="myFunctionExp3()">
                                                    <option readonly selected></option>
                                                    <?php
                                                    $where = array("is_deleted" =>  '0');
                                                    $myrow = $obj->select_record_where("expenses_report_list", $where);
                                                    foreach ($myrow as $row) {
                                                    ?>
                                                        <option value="<?php echo $row["expenses_type"]; ?>"><?php echo $row["expenses_type"]; ?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-2">
                                            <div class="form-group">
                                                <select class="js-example-basic-single form-control" Placeholder="Select Amount..." name="sexpenses_amount" id="expenses_amount" onchange="myFunctionExp4()">
                                                    <option readonly selected></option>
                                                    <?php
                                                    $where = array("is_deleted" =>  '0');
                                                    $myrow = $obj->select_record_where("expenses_report_list", $where);
                                                    foreach ($myrow as $row) {
                                                    ?>
                                                        <option value="<?php echo $row["expenses_amount"]; ?>"><?php echo $row["expenses_amount"]; ?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-2">
                                            <div class="form-group">
                                                <input type="text" class="form-control" style="height: 36px; border-color: ligthgrey;" name="expenses_dateTime" onfocus="myFunctionExp5()" id="expenses_dateTime" value="Select Date Range" />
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
                                        <?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("Expenses", "Create") == true) { ?>
                                            <a href="add-expenses.php" class="btn bg-primary float-right" style="color:#fff ;"><i class="fe fe-plus"> Add Expenses</i></a>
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
                                                                <th>Voucher Id</th>
                                                                <th>Category</th>
                                                                <th>Sub Category</th>
                                                                <th>Description</th>
                                                                <th>Amount</th>
                                                                <th>Date</th>
                                                                <th>Type</th>
                                                                <th>Payment Mode</th>
                                                                <th class="text-right">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="example">
                                                            <?php
                                                            $where = array("is_deleted" =>  '0');
                                                            $myrow = $obj->select_record_where("expenses_report_list", $where);
                                                            //$myrow = $obj->fetch_record_c("expenses_report_list");
                                                            foreach ($myrow as $tabelrow) {
                                                                //$count = $count + 1;
                                                                //echo $count;
                                                                //if ($tabelrow["is_deleted"] != 1) {
                                                            ?>
                                                                <tr>
                                                                    <td><?php echo $tabelrow["voucher_id"]; ?></td>
                                                                    <td><?php echo $tabelrow["expenses_category"]; ?></td>
                                                                    <td><?php echo $tabelrow["expenses_sub_category"]; ?></td>
                                                                    <td><?php echo $tabelrow["description"]; ?></td>
                                                                    <td><?php echo $tabelrow["expenses_amount"]; ?></td>
                                                                    <td><?php echo $tabelrow["expenses_dateTime"]; ?></td>
                                                                    <td><?php echo $tabelrow["expenses_type"]; ?></td>
                                                                    <td><?php echo $tabelrow["expenses_payment_mode"]; ?></td>
                                                                    <td class="text-right">
                                                                        <div class="dropdown dropdown-action">
                                                                            <!-- Modal -->
                                                                            <div class="modal fade" id="exampleModal-<?php echo $tabelrow["voucher_id"]; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel-<?php echo $tabelrow["voucher_id"]; ?>" aria-hidden="true">
                                                                                <div class="modal-dialog modal-dialog-centered text-center" role="document">
                                                                                    <div class="modal-content">
                                                                                        <div class="modal-header">
                                                                                            <!-- <h5 class="modal-title" id="exampleModalLabel-<?php echo $tabelrow["voucher_id"]; ?>">Modal title</h5> -->
                                                                                            <h5 class="modal-title" id="exampleModalLabel-<?php echo $tabelrow["voucher_id"]; ?>">Delete</h5>
                                                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                <span aria-hidden="true">&times;</span>
                                                                                            </button>
                                                                                        </div>
                                                                                        <!-- <div class="modal-body">
																									
																								</div> -->
                                                                                        <div class="modal-body">
                                                                                            <div class="form-content p-2">
                                                                                                <input type="hidden" value="<?php echo $tabelrow["voucher_id"]; ?>">
                                                                                                <h4 class="modal-title">Delete</h4>
                                                                                                <p class="mb-4">Are you sure want to delete?</p>
                                                                                                <button class="btn btn-primary"><a href="action.php?delete_expenses_list=1&ID=<?php echo $tabelrow["voucher_id"]; ?>" style="color: #fff;"><i class="fa fa-trash-o m-r-5" style="color: #fff;"></i>Delete</a></button>
                                                                                                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                                                            </div>
                                                                                        </div>
                                                                                        <!-- <div class="modal-footer">
																									<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
																									<button type="button" class="btn btn-primary">Save changes</button>
																								</div> -->
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
                                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                            <?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("Account-Expenses", "Update") == true) { ?>
                                                                                <a class="dropdown-item" href="add-expenses.php?update_expenses_list=1&ID=<?php echo $tabelrow["voucher_id"]; ?>"><i class="fa fa-pencil m-r-5"></i> Edit</a>
                                                                            <?php } ?>
                                                                            <?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("Account-Expenses", "Delete") == true) { ?>
                                                                                <a href="#" class="dropdown-item" data-toggle="modal" data-target="#exampleModal-<?php echo $tabelrow["voucher_id"]; ?>"><i class="fa fa-trash-o m-r-5"></i> Delete</a>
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


    <!-- Dropdown Selection -->
    <script>
        function myFunctionExp1() {
            var input, filter, table, tr, td, i, txtValue;
            input = document.getElementById("hairColor");
            filter = input.value.toUpperCase();
            table = document.getElementById("example");
            tr = table.getElementsByTagName("tr");
            for (i = 0; i < tr.length; i++) {
                td = tr[i].getElementsByTagName("td")[11];
                if (td) {
                    txtValue = td.textContent || td.innerText;
                    if (txtValue.toUpperCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }
        }
    </script>

    <script>
        function myFunctionExp1() {
            var input, filter, table, tr, td, i, txtValue;
            input = document.getElementById("expensesCategory");
            filter = input.value.toUpperCase();
            table = document.getElementById("example");
            tr = table.getElementsByTagName("tr");
            for (i = 0; i < tr.length; i++) {
                td = tr[i].getElementsByTagName("td")[1];
                if (td) {
                    txtValue = td.textContent || td.innerText;
                    if (txtValue.toUpperCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }
        }
    </script>

    <script>
        function myFunctionExp2() {
            var input, filter, table, tr, td, i, txtValue;
            input = document.getElementById("expensesSubCategory");
            filter = input.value.toUpperCase();
            table = document.getElementById("example");
            tr = table.getElementsByTagName("tr");
            for (i = 0; i < tr.length; i++) {
                td = tr[i].getElementsByTagName("td")[2];
                if (td) {
                    txtValue = td.textContent || td.innerText;
                    if (txtValue.toUpperCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }
        }
    </script>

    <script>
        function myFunctionExp3() {
            var input, filter, table, tr, td, i, txtValue;
            input = document.getElementById("expenses_type");
            filter = input.value.toUpperCase();
            table = document.getElementById("example");
            tr = table.getElementsByTagName("tr");
            for (i = 0; i < tr.length; i++) {
                td = tr[i].getElementsByTagName("td")[6];
                if (td) {
                    txtValue = td.textContent || td.innerText;
                    if (txtValue.toUpperCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }
        }
    </script>

    <script>
        function myFunctionExp4() {
            var input, filter, table, tr, td, i, txtValue;
            input = document.getElementById("expenses_amount");
            filter = input.value.toUpperCase();
            table = document.getElementById("example");
            tr = table.getElementsByTagName("tr");
            for (i = 0; i < tr.length; i++) {
                td = tr[i].getElementsByTagName("td")[4];
                if (td) {
                    txtValue = td.textContent || td.innerText;
                    if (txtValue.toUpperCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }
        }
    </script>

    <script>
        function myFunctionExp5() {
            var input, filter, table, tr, td, i, txtValue;
            input = document.getElementById("expenses_dateTime");
            filter = input.value.toUpperCase();
            table = document.getElementById("example");
            tr = table.getElementsByTagName("tr");
            for (i = 0; i < tr.length; i++) {
                td = tr[i].getElementsByTagName("td")[5];
                if (td) {
                    txtValue = td.textContent || td.innerText;
                    if (txtValue.toUpperCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }
        }
    </script>

    <script>
        //$(document).off('.datepicker.data-api');
        $('.datepicker').datepicker({
            format: 'mm/dd/yyyy',
            startDate: '-3d'
        });
    </script>

    <!-- Tom Selection Dropdown -->
    <script>
        $(document).ready(function() {
            $('.js-example-basic-single').selectize({
                sortField: 'text'
            });
        });
    </script>


    <!-- Select Time Picker -->
    <script>
        $(function() {
            $('input[name="expenses_dateTime"]').daterangepicker({
                opens: 'left'
            }, function(start, end, label) {
                console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
            });
        });
    </script>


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