<?php
include "action.php";
$obj->checkLoggedIn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Reckon - Inventory Add Consumption Page</title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/r" href="assets/img/r.png">

    <!-- BoxIcons CDN Link -->
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" crossorigin="anonymous"> -->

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

    <!-- Bootstrap Select 2-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.12.2/css/bootstrap-select.min.css">
    <!-- 
    <style>
        .form-row {
            margin-top: 10px;
        }
    </style> -->

    <!-- Include Style -->
    <?php include "style.php"; ?>

    <style>
        .form-row {
            margin-top: 10px;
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
                    <div class="row mt-3">
                        <div class="col-sm-12">
                            <?php
                            if (isset($_GET["update_consumption_item"])) {
                                $consumptionId = $_GET["update_consumption_item_id"];
                                $whereConsumptionId = array("consumption_id" => $consumptionId);
                                $rowUpdateConsumption = $obj->select_record_where("consumption", $whereConsumptionId);
                                //echo $consumptionData["consumption_item"];

                            ?>
                                <form action="action.php" method="POST">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-hover table-center mb-0" id="consumptionItem">
                                                        <tr>
                                                            <th width="2%"><input id="checkAll" class="ml-1" type="checkbox"></th>
                                                            <th width="3%">Sr No.</th>
                                                            <th width="10%">Item</th>
                                                            <th width="10%">Batch</th>
                                                            <th width="10%">Quantity</th>
                                                            <th width="10%">Type</th>
                                                            <th width="10%">Reason</th>
                                                        </tr>
                                                        <?php
                                                        foreach ($rowUpdateConsumption as $consumptionData) {
                                                            $whereItemName = array("inventory_item_id" => $consumptionData["consumption_item"]);
                                                            $rowItemName = $obj->select_record_where("inventory", $whereItemName);
                                                            foreach ($rowItemName as $ItemName) {
                                                        ?>
                                                                <tr>
                                                                    <td><input class="itemRow" type="checkbox" disabled readonly></td>
                                                                    <td><input type="text" name="itmeNo" value="<?php echo $consumptionData["consumption_item_no"]; ?>" id="itemCode_1" class="form-control text-center" autocomplete="off"></td>
                                                                    <td>
                                                                        <select name="itemConsumption" class="select form-control" onchange="getVal(this.value)" id="itemConsumption_1" style="z-index: 99999;">
                                                                            <option value="<?php echo $consumptionData["consumption_item"]; ?>"><?php echo $ItemName["inventory_item_name"]; ?></option>
                                                                            <?php
                                                                            $where = array("is_deleted" =>  '0');
                                                                            $myRow = $obj->select_record_where("inventory", $where);
                                                                            foreach ($myRow as $row) {
                                                                            ?>
                                                                                <?php if ($ItemName["inventory_item_name"] != $row["inventory_item_name"]) { ?>
                                                                                    <option value="<?php echo $row["inventory_item_id"]; ?>"><?php echo $row["inventory_item_name"]; ?></option>
                                                                                <?php } ?>
                                                                            <?php
                                                                            }
                                                                            ?>
                                                                        </select>
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" class="form-control" value="<?php echo $consumptionData["consumption_batch"]; ?>" name="itemBatch" Placeholder="Batch" id="itemBatch_1">
                                                                        <!-- <select name="itemBatch[]" class="js-example-basic-single form-control mt-2" Placeholder="Batch" id="itemBatch_1" required>
                                                                <option readonly selected></option>
                                                                <option value="b-2023">b-2023</option>
                                                            </select> -->
                                                                    </td>
                                                                    <td>
                                                                        <input type="number" value="<?php echo $consumptionData["consumption_quantity"]; ?>" name="itemQuantity" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" value="0" id="itemQuantity_1" class="form-control" autocomplete="off" required>
                                                                    </td>
                                                                    <td>
                                                                        <select name="itemType" class="select form-control" Placeholder="Type" id="itemType_1" required>
                                                                            <option value="<?php echo $consumptionData["consumption_type"]; ?>"><?php echo $consumptionData["consumption_type"]; ?></option>
                                                                            <?php if ($consumptionData["consumption_type"]  != 'Sale') { ?>
                                                                                <option value="Sale">Sale</option>
                                                                            <?php }
                                                                            if ($consumptionData["consumption_type"]  != 'Return') { ?>
                                                                                <option value="Return">Return</option>
                                                                            <?php }
                                                                            if ($consumptionData["consumption_type"]  != 'Issue') { ?>
                                                                                <option value="Issue">Issue</option>
                                                                            <?php }
                                                                            if ($consumptionData["consumption_type"]  != 'Consume') { ?>
                                                                                <option value="Consume">Consume</option>
                                                                            <?php }
                                                                            if ($consumptionData["consumption_type"]  != 'Loss') { ?>
                                                                                <option value="Loss">Loss</option>
                                                                            <?php }
                                                                            if ($consumptionData["consumption_type"]  != 'Scrape') { ?>
                                                                                <option value="Scrape">Scrape</option>
                                                                            <?php } ?>
                                                                        </select>
                                                                    </td>
                                                                    <td>
                                                                        <textarea name="itemReason" value="<?php echo $consumptionData["consumption_reason"]; ?>" class="form-control" id="itemReason_1" cols="5" rows="1 "><?php echo $consumptionData["consumption_reason"]; ?></textarea>
                                                                    </td>
                                                                </tr>
                                                        <?php }
                                                        } ?>
                                                    </table>
                                                </div>
                                                <!-- </div>
                                        <div class="row pt-1">
                                            <div class="">
                                                <div class="btn-group" role="group">
                                                    <input type="button" class="btn btn-light delete" id="removeRows" value="- Delete"></input>
                                                    <button class="btn bg-primary btn-block" id="addRows" style="color: #fff;" type="button"> + Add Consumption </button>
                                                </div>
                                            </div>
                                        </div> -->
                                            </div>
                                        </div>
                                        <!--Add Or Create Items-->
                                        <div class="row">
                                            <div class="col-sm-12 text-right mb-4">
                                                <div class="btn-group">
                                                    <input type="hidden" value="<?php echo $consumptionData["consumption_id"]; ?>" name="updateConsumptionId">
                                                    <button class="btn bg-primary" id="update_consumption" style="color: #fff;" name="update_consumption_item" type="submit"> Update </button>
                                                </div>
                                            </div>
                                        </div>
                                        <!--Add Or Create Items-->
                                </form>
                            <?php
                            } else {
                            ?>
                                <form action="action.php" method="POST">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-hover table-center mb-0" id="consumptionItem">
                                                        <tr>
                                                            <th width="2%"><input id="checkAll" class="ml-1" type="checkbox"></th>
                                                            <th width="3%">Sr No.</th>
                                                            <th width="25%">Item</th>
                                                            <th width="15%">Batch</th>
                                                            <th width="15%">Quantity</th>
                                                            <th width="25%">Type</th>
                                                            <th width="15%">Reason</th>
                                                        </tr>
                                                        <tr>
                                                            <td><input class="itemRow" type="checkbox" disabled readonly></td>
                                                            <td><input type="text" name="itmeNo[]" value="1" id="itemCode_1" class="form-control text-center" autocomplete="off"></td>
                                                            <td>
                                                                <select name="itemConsumption[]" class="select form-control" onchange="getVal(this.value)" id="itemConsumption_1">
                                                                    <option selected disabled>Select Item</option>
                                                                    <?php
                                                                    $where = array("is_deleted" =>  '0');
                                                                    $myRow = $obj->select_record_where("inventory_item", $where);
                                                                    foreach ($myRow as $row) {
                                                                    ?>
                                                                        <option value="<?php echo $row["inventory_item_id"]; ?>"><?php echo $row["item_name"]; ?></option>
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select name="itemBatch[]" class="select form-control mt-2" Placeholder="Batch" id="itemBatch_1" required></select>
                                                            </td>
                                                            <td>
                                                                <input type="number" name="itemQuantity[]" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" value="0" id="itemQuantity_1" class="form-control" autocomplete="off" required>
                                                            </td>
                                                            <td>
                                                                <select name="itemType[]" class="select form-control" id="itemType_1" require>
                                                                    <option readonly selected disabled>Select Type</option>
                                                                    <option value="Sale">Sale</option>
                                                                    <option value="Return">Return</option>
                                                                    <option value="Issue">Issue</option>
                                                                    <option value="Consume">Consume</option>
                                                                    <option value="Loss">Loss</option>
                                                                    <option value="Scrape">Scrape</option>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <textarea name="itemReason[]" class="form-control" id="itemReason_1" cols="5" rows="1 "></textarea>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="row pt-1">
                                                <div class="">
                                                    <div class="btn-group" role="group">
                                                        <input type="button" class="btn btn-light delete" id="removeRows" value="- Delete"></input>
                                                        <button class="btn bg-primary btn-block" id="addRows" style="color: #fff;" type="button"> + Add Consumption </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--Add Or Create Items-->
                                    <div class="row">
                                        <div class="col-sm-12 text-right mb-4">
                                            <div class="btn-group">
                                                <button class="btn bg-primary" id="create_item" style="color: #fff;" name="create_consumption_item" type="submit"> Save </button>
                                            </div>
                                        </div>
                                    </div>
                                    <!--Add Or Create Items-->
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
            $(document).ready(function() {
                $(".select").select2();
            });
        </script>


        <script>
            function getVal(str) {
                var count = $(".itemRow").length;
                var batch = document.getElementById("itemBatch_" + count + "").value = "";
                if (str.length == 0) {

                    return;
                } else {
                    var xmlhttp = new XMLHttpRequest();
                    xmlhttp.onreadystatechange = function() {

                        if (this.readyState == 4 &&
                            this.status == 200) {

                            //var myObj1 = (xmlhttp.responseText);
                            //document.getElementById("itemBatch_" + count + "").value = myObj1[0];
                            var jsonOptions = JSON.parse(xmlhttp.responseText);

                            var len = jsonOptions;
                            //console.log(('Before', jsonOptions));
                            //console.log(jsonOptions);
                            for (var i = 0; i < (jsonOptions).length; i++) {
                                //console.log((jsonOptions[i]));
                            }

                            $.each(jsonOptions, function(i, option) {
                                console.log(('After', option));
                                $("#itemBatch_" + count + "").append($('<option/>').attr("value", option).text(option));
                            });
                        }
                    };

                    // xhttp.open("GET", "filename", true);
                    xmlhttp.open("GET", "action.php?itemConsumption_1=" + str, true);

                    // Sends the request to the server
                    xmlhttp.send();
                }
            }
        </script>
        <!-- <script>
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
                    htmlRows += '<td><input type="text" name="itmeNo[]" value="' + count + '" id="itemCode_' + count + '" class="form-control text-center" autocomplete="off"></td>';
                    htmlRows += '<td><select name="itemConsumption[]" class="select_' + count + ' form-control" onchange="getVal(this.value)" id="itemConsumption_' + count + '"><option readonly selected disabled>Select Item</option><?php $where = array("is_deleted" =>  '0');
                                                                                                                                                                                                                                        $myRow = $obj->select_record_where("inventory_ item", $where);
                                                                                                                                                                                                                                        foreach ($myRow as $row) { ?><option value="<?php echo $row["inventory_item_id"]; ?>"><?php echo $row["item_name"]; ?></option><?php } ?></select></td>';
                    htmlRows += '<td><select name="itemBatch[]" class="select_' + count + ' form-control mt-2" Placeholder="Batch" id="itemBatch_' + count + '" required></select></td>';
                    htmlRows += '<td><input type="number" name="itemQuantity[]" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" value="0" id="itemQuantity_' + count + '" class="form-control" autocomplete="off" required></td>';
                    htmlRows += '<td><select name="itemType[]" class="select_' + count + ' form-control" id="itemType_' + count + '" required><option readonly selected disabled>Select Type</option><option value="Sale">Sale</option><option value="Return">Return</option><option value="Issue">Issue</option><option value="Consume">Consume</option><option value="Loss">Loss</option><option value="Scrape">Scrape</option></select></td>';
                    htmlRows += '<td><textarea name="itemReason[]" class="form-control" id="itemReason_' + count + '" cols="5" rows="1 "></textarea></td>';
                    htmlRows += '</tr>';
                    $('#consumptionItem').append(htmlRows);
                    $('.select_' + count + '').select2();
                });


                //Select2
                $(document).ready(function() {
                    $(".select").select2();
                });

                $(document).on('click', '#removeRows', function() {
                    $(".itemRow:checked").each(function() {
                        $(this).closest('tr').remove();
                        count = count - 1;
                    });
                });
            });
        </script> -->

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
        <?php include "assets/js/add-inventory-consumption.php"; ?>

</body>

</html>