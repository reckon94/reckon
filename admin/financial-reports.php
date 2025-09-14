<?php
include "action.php";
$obj->checkLoggedIn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Reckon - Financial-Reports Page</title>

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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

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



                <!-- Tab -->
                <div class="row">
                    <div class="col-md-12">


                        <ul class="nav nav-tabs nav-tabs-bottom">
                            <li class="nav-item"><a class="nav-link active" href="#bottom-tab" data-toggle="tab">Invoice List</a></li>
                            <!-- <li class="nav-item"><a class="nav-link" href="#bottom-tab2" data-toggle="tab">Appointments</a></li> -->
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane show active" id="bottom-tab">
                                <!--Main Tab-->
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="form-group">
                                                            <select class="js-example-basic form-control" Placeholder="Select Name..." name="receiverName" id="receiverName" onchange="myFunctionFin1()">
                                                                <option readonly selected></option>
                                                                <?php
                                                                $where = array("is_deleted" =>  '0');
                                                                $myrow = $obj->select_record_where("service_order", $where);
                                                                // $myrow = $obj->fetch_record_c("service_order");
                                                                foreach ($myrow as $row) {
                                                                ?>
                                                                    <option value="<?php echo $row["service_receiver_name"]; ?>"><?php echo $row["service_receiver_name"]; ?></option>
                                                                <?php
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="form-group">
                                                            <select class="js-example-basic form-control" Placeholder="Select Date Time..." name="service_date" id="service_date" onchange="myFunctionFin2()">
                                                                <option readonly selected></option>
                                                                <?php
                                                                //$myrow = $obj->fetch_record_c("service_order");
                                                                $where = array("is_deleted" =>  '0');
                                                                $myrow = $obj->select_record_where("service_order", $where);
                                                                foreach ($myrow as $row) {
                                                                ?>
                                                                    <option value="<?php echo $row["service_date"]; ?>"><?php echo $row["service_date"]; ?></option>
                                                                <?php
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="table-responsive">
                                                    <table id="example" class="datatable table table-hover table-center mb-0">
                                                        <thead>
                                                            <tr>
                                                                <th>Invoice No.</th>
                                                                <th>Customer Name</th>
                                                                <th>Invoice Total</th>
                                                                <!-- <td colspan="2"></td> -->
                                                                <th>CreatedDate</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $where = array("is_deleted" =>  '0');
                                                            $myrow = $obj->select_record_where("service_order", $where);
                                                            //$myrow = $obj->fetch_record_c("service_order");
                                                            foreach ($myrow as $row) {
                                                                $invoiceDate = date("d/M/Y, H:i:s", strtotime($row["service_date"]));
                                                            ?>
                                                                <tr>
                                                                    <td><?php echo $row["invoice_id"]; ?></td>
                                                                    <td><?php echo $row["service_receiver_name"]; ?></td>
                                                                    <td><?php echo $row["service_total_after_tax"]; ?></td>
                                                                    <td><?php echo $invoiceDate; ?></td>
                                                                    <td>
                                                                        <div class="dropdown dropdown-action text-right">
                                                                            <!-- Modal -->
                                                                            <div class="modal fade" id="exampleModal-<?php echo $row["invoice_id"]; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel-<?php echo $row["invoice_id"]; ?>" aria-hidden="true">
                                                                                <div class="modal-dialog modal-dialog-centered text-center" role="document">
                                                                                    <div class="modal-content">
                                                                                        <div class="modal-header">
                                                                                            <!-- <h5 class="modal-title" id="exampleModalLabel-<?php echo $tabelrow["voucher_id"]; ?>">Modal title</h5> -->
                                                                                            <h5 class="modal-title" id="exampleModalLabel-<?php echo $row["invoice_id"]; ?>">Delete</h5>
                                                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                <span aria-hidden="true">&times;</span>
                                                                                            </button>
                                                                                        </div>
                                                                                        <!-- <div class="modal-body">
																									
																								</div> -->
                                                                                        <div class="modal-body">
                                                                                            <div class="form-content p-2">
                                                                                                <input type="hidden" value="<?php echo $row["invoice_id"]; ?>">
                                                                                                <h4 class="modal-title">Delete</h4>
                                                                                                <p class="mb-4">Are you sure want to delete?</p>
                                                                                                <button class="btn btn-primary"><a href="action.php?delete_invoice=1&invoiceId=<?php echo $row["invoice_id"]; ?>" style="color: #fff;"><i class="fa fa-trash-o m-r-5" style="color: #fff;"></i>Delete</a></button>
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
                                                                            <?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("Financial-Reports", "Update") == true) { ?>
                                                                                <a class="dropdown-item" href="invoice.php?update_invoice_list=1&ID=<?php echo $row["invoice_id"]; ?>"><i class="fa fa-pencil m-r-5"></i> Edit</a>
                                                                            <?php } ?>    
                                                                                <a class="dropdown-item" href="print-invoice.php?invoice_id=<?php echo $row["invoice_id"]; ?>" target="_blank"><i class="fa fa-print m-r-5"></i>Print</a>
                                                                                <a class="dropdown-item" href="invoice.php?refund_invoice_list=1&Id=<?php echo $row["invoice_id"]; ?>"><i class="fa fa-credit-card m-r-5"></i>Refund</a>
                                                                            <?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("Financial-Reports", "Delete") == true) { ?>
                                                                                <a href="#" class="dropdown-item" data-toggle="modal" data-target="#exampleModal-<?php echo $row["invoice_id"]; ?>"><i class="fa fa-trash-o m-r-5"></i> Delete</a>
                                                                            <?php } ?>
                                                                                <!-- <a class="dropdown-item" data-toggle="modal" href="#delete_modal"><i class="fa fa-trash-o m-r-5"></i>Delete</a> -->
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
                                <!--Main Tab-->
                            </div>

                            <!--Secondary Tab-->
                            <div class="tab-pane" id="bottom-tab2">
                                <h4>hi</h4>
                            </div>
                            <!--Secondary Tab-->

                        </div>
                    </div>
                </div>
            </div>
            <!-- /Tab -->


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
        function myFunctionFin1() {
            var input, filter, table, tr, td, i, txtValue;
            input = document.getElementById("receiverName");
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
        function myFunctionFin2() {
            var input, filter, table, tr, td, i, txtValue;
            input = document.getElementById("service_date");
            filter = input.value.toUpperCase();
            table = document.getElementById("example");
            tr = table.getElementsByTagName("tr");
            for (i = 0; i < tr.length; i++) {
                td = tr[i].getElementsByTagName("td")[3];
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


    <!-- Tom Selection Dropdown -->
    <script>
        $(document).ready(function() {
            $('.js-example-basic').selectize({
                sortField: 'text'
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