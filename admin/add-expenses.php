<?php
include "action.php";
$obj->checkLoggedIn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Reckon - Add Expenses List Page</title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/r" href="assets/img/r.png">

    <!-- Boxicons CDN Link -->
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" crossorigin="anonymous"> -->

    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="assets/css/font-awesome.min.css">

    <!-- Feathericon CSS -->
    <link rel="stylesheet" href="assets/css/feathericon.min.css">

    <!-- Datatables CSS -->
    <link rel="stylesheet" href="assets/plugins/datatables/datatables.min.css">

    <!-- Dropdown live Search-->
    <!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css"> -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/css/bootstrap-select.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/bootstrap-select.min.js"></script>

    <!-- Main CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap-theme.min.css">
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js"></script> -->

    <!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" /> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.12.2/css/bootstrap-select.min.css">

    <!--[if lt IE 9]>
			<script src="assets/js/html5shiv.min.js"></script>
			<script src="assets/js/respond.min.js"></script>
		<![endif]-->

    <style>
        .form-row {
            margin-top: 10px;
        }
    </style>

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
                <div>

                    <!-- Page Header -->
                    <div class="page-header">
                        <div class="row pt-1">
                            <div class="col-sm-7 col-lg-4 col-auto">
                                <h3 class="page-title" style="color:#4E4E4E; font-weight:600; font-size:32px; box-shadow: 10px 5px 3px lightblue;">Add Expenses Report</h3>
                            </div>
                        </div>
                    </div>
                    <!-- /Page Header -->

                    <!--Main Tab-->
                    <div class="row">
                        <div class="col-sm-12">
                            <?php if (isset($_GET["update_expenses_list"])) {
                                $expId = $_GET["ID"];
                                $where = array("voucher_id" => $expId);
                                $expRow = $obj->select_record("expenses_report_list", $where); ?>

                                <form action="action.php" method="POST">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-hover table-center mb-0" id="invoiceItem">
                                                        <tr>
                                                            <th width="2%"><input id="checkAll" class="ml-1" type="checkbox"></th>
                                                            <th width="5%">Sr No.</th>
                                                            <th width="15%">Category</th>
                                                            <th width="17%">Sub Category</th>
                                                            <th width="12%">Description</th>
                                                            <th width="10%">Amount</th>
                                                            <th width="12%">DateTime</th>
                                                            <th width="15%">Type</th>
                                                            <th width="12%">Payment Mode</th>
                                                        </tr>
                                                        <tr>
                                                            <td><input class="itemRow" type="checkbox" disabled readonly></td>
                                                            <td><input type="text" name="serviceNo[]" value="<?php echo $expRow["expenses_report_list_id"]; ?>" id="productCode_1" class="form-control" autocomplete="off"></td>
                                                            <td>
                                                                <select name="ExpensesCategory[]" class="ExpensesCategory_1 form-control" id="categoryid_1">
                                                                    <option value="<?php echo $expRow["expenses_category"]; ?>"><?php echo $expRow["expenses_category"]; ?></option>
                                                                </select>
                                                                <!-- <select name="ExpensesCategory[]" onchange="val(this.value)" class="ExpensesCategory_1 form-control" id="categoryid_1">
                                                                <option aria-readonly="true" disabled selected>Select Category</option><?php $myrow = $obj->fetch_record_c("expenses_category_list");
                                                                                                                                        foreach ($myrow as $row) { ?><option value="<?php echo $row["c_id"]; ?>"><?php echo $row["Category"]; ?></option><?php } ?>
                                                            </select> -->
                                                            </td>
                                                            <td>
                                                                <select name="SubCategory[]" class="SubCategory_1 form-control" id="subcategoryid_1">
                                                                    <option value="<?php echo $expRow["expenses_sub_category"]; ?>"><?php echo $expRow["expenses_sub_category"]; ?></option>
                                                                </select>
                                                            </td>
                                                            <td><textarea type="text" name="Description[]" value="<?php echo $expRow["description"]; ?>" id="Description_1" class="form-control Description" autocomplete="off"><?php echo $expRow["description"]; ?></textarea></td>
                                                            <td><input type="number" name="ExpensesAmount[]" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" value="<?php echo $expRow["expenses_amount"]; ?>" id="ExpensesAmount_1" class="form-control ExpensesAmount" autocomplete="off" required></td>
                                                            <td><input type="datetime-local" name="ExpensesDateTime[]" value="<?php echo $expRow["expenses_dateTime"]; ?>" id="ExpensesDateTime_1" class="form-control ExpensesDateTime" autocomplete="off"></td>
                                                            <td>
                                                                <select name="ExpensesType[]" class="productName_1 form-control" id="ExpensesTypeid_1">
                                                                    <option value="<?php echo $expRow["expenses_type"]; ?>"><?php echo $expRow["expenses_type"]; ?></option>
                                                                    <option value="prepaid">prepaid</option>
                                                                    <option value="paid">paid</option>
                                                                    <option value="payable">payable</option>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select name="ExpensesPaymentMode[]" class="productName_1 form-control" id="ExpensesPaymentMode_1">
                                                                    <option value="<?php echo $expRow["expenses_payment_mode"]; ?>"><?php echo $expRow["expenses_payment_mode"]; ?></option>
                                                                    <option value="cash">cash</option>
                                                                    <option value="bank">bank</option>
                                                                </select>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="row pt-2">
                                                <div class="btn-group" role="group">
                                                    <input type="button" class="btn btn-light delete" id="removeRows" value="- Delete"></input>
                                                    <button class="btn bg-primary btn-block" id="addRows" style="color: #fff;" type="button"> + Add More </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <!--Add Or Create Invoice-->
                                    <div class="row">
                                        <div class="col-sm-12 text-right mb-4">
                                            <div class="btn-group">
                                                <input type="hidden" value="<?php echo $expRow["voucher_id"]; ?>" name="update_expenses_id">
                                                <button class="btn bg-primary" id="create_expenses_report" style="color: #fff;" name="update_expenses_report" type="submit"> update </button>
                                                <?php
                                                // if (isset($_GET['InvoiceId'])) {
                                                //     $invoice_id = $_GET['InvoiceId'];
                                                //     echo '<script language="javascript">';
                                                //     echo 'window.open("print-invoice.php?invoice_id=' . $invoice_id . '")';
                                                //     echo '</script>';
                                                // }
                                                ?>
                                                <!-- <a href="invoice-list.php" onclick="window.open('action.php'); return true;" class="btn bg-primary" id="create_invoice" style="color: #fff;"  name="create_invoice" type="submit">save & Create Invoice</a>  -->
                                            </div>
                                        </div>
                                    </div>
                                    <!--Add Or Create Invoice-->
                                </form>

                            <?php } else { ?>
                                <form action="action.php" method="POST">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-hover table-center mb-0" id="invoiceItem">
                                                        <tr>
                                                            <th width="2%"><input id="checkAll" class="ml-1" type="checkbox"></th>
                                                            <th width="5%">Sr No.</th>
                                                            <th width="15%">Category</th>
                                                            <th width="17%">Sub Category</th>
                                                            <th width="12%">Description</th>
                                                            <th width="10%">Amount</th>
                                                            <th width="12%">Date</th>
                                                            <th width="15%">Type</th>
                                                            <th width="12%">Payment Mode</th>
                                                        </tr>
                                                        <tr>
                                                            <td><input class="itemRow" type="checkbox" disabled readonly></td>
                                                            <td><input type="text" name="serviceNo[]" value="1" id="productCode_1" class="form-control" autocomplete="off"></td>
                                                            <td>
                                                                <select name="ExpensesCategory[]" class="ExpensesCategory_1 form-control" id="categoryid_1">
                                                                    <option aria-readonly="true" disabled selected>Select Category</option>
                                                                </select>
                                                                <!-- <select name="ExpensesCategory[]" onchange="val(this.value)" class="ExpensesCategory_1 form-control" id="categoryid_1">
                                                                <option aria-readonly="true" disabled selected>Select Category</option><?php $myrow = $obj->fetch_record_c("expenses_category_list");
                                                                                                                                        foreach ($myrow as $row) { ?><option value="<?php echo $row["c_id"]; ?>"><?php echo $row["Category"]; ?></option><?php } ?>
                                                            </select> -->
                                                            </td>
                                                            <td>
                                                                <select name="SubCategory[]" class="SubCategory_1 form-control" id="subcategoryid_1">
                                                                    <option value=""></option>
                                                                </select>
                                                            </td>
                                                            <td><textarea type="text" name="Description[]" style="height: 35px;" value="" id="Description_1" class="form-control Description" autocomplete="off"></textarea></td>
                                                            <td><input type="number" name="ExpensesAmount[]" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" id="ExpensesAmount_1" class="form-control ExpensesAmount" autocomplete="off" required></td>
                                                            <td><input type="date" name="ExpensesDateTime[]" value="<?= date('Y-m-d') ?>" id="ExpensesDateTime_1" class="form-control ExpensesDateTime" autocomplete="off"></td>
                                                            <td>
                                                                <select name="ExpensesType[]" class="productName_1 form-control" id="ExpensesTypeid_1">
                                                                    <option aria-readonly="true" disabled selected>Select Type</option>
                                                                    <option value="prepaid">prepaid</option>
                                                                    <option value="paid">paid</option>
                                                                    <option value="payable">payable</option>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select name="ExpensesPaymentMode[]" class="productName_1 form-control" id="ExpensesPaymentMode_1">
                                                                    <option aria-readonly="true" disabled selected>Select Mode</option>
                                                                    <option value="cash">cash</option>
                                                                    <option value="bank">bank</option>
                                                                </select>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="row pt-2">
                                                <div class="btn-group" role="group">
                                                    <input type="button" class="btn btn-light delete" id="removeRows" value="- Delete"></input>
                                                    <button class="btn bg-primary btn-block" id="addRows" style="color: #fff;" type="button"> + Add More </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <!--Add Or Create Invoice-->
                                    <div class="row">
                                        <div class="col-sm-12 text-right mb-4">
                                            <div class="btn-group">
                                                <button class="btn bg-primary" id="create_expenses_report" style="color: #fff;" name="create_expenses_report" type="submit"> Save </button>
                                                <?php
                                                // if (isset($_GET['InvoiceId'])) {
                                                //     $invoice_id = $_GET['InvoiceId'];
                                                //     echo '<script language="javascript">';
                                                //     echo 'window.open("print-invoice.php?invoice_id=' . $invoice_id . '")';
                                                //     echo '</script>';
                                                // }
                                                ?>
                                                <!-- <a href="invoice-list.php" onclick="window.open('action.php'); return true;" class="btn bg-primary" id="create_invoice" style="color: #fff;"  name="create_invoice" type="submit">save & Create Invoice</a>  -->
                                            </div>
                                        </div>
                                    </div>
                                    <!--Add Or Create Invoice-->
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

        <!-- <script>
            function val(str) {
                var count = $(".itemRow").length;
                if (str.length == 0) {
                    document.getElementsById("quantity_" + count + "").value = "";
                    document.getElementById("discount_" + count + "").value = "";
                    document.getElementById("value_" + count + "").value = "";
                    document.getElementById("tax_" + count + "").value = "";
                    document.getElementById("taxvalue_" + count + "").value = "";;
                    return;
                } else {
                    var xmlhttp = new XMLHttpRequest();
                    xmlhttp.onreadystatechange = function() {

                        if (this.readyState == 4 &&
                            this.status == 200) {

                            var myObj = JSON.parse(this.responseText);


                            document.getElementById("quantity_" + count + "").value = myObj[0];

                        }
                    };

                    // xhttp.open("GET", "filename", true);
                    xmlhttp.open("GET", "action.php?userid_1=" + str, true);

                    // Sends the request to the server
                    xmlhttp.send();
                }
            }
        </script> -->

        <script>
            $(document).ready(function() {
                $(".select").select2();
            });
        </script>

        <script>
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
                    htmlRows += '<td><input type="text" name="serviceNo[]" value="' + count + '"; id="productCode_' + count + '" class="form-control" autocomplete="off"></td>';
                    htmlRows += '<td><select onChange="val(this.value)" name="ExpensesCategory[]" class="ExpensesCategory_2 form-control" id="category_1"><option aria-readonly="true" disabled selected>Select Category</option><?php $myrow = $obj->fetch_record_c("expenses_category_list");
                                                                                                                                                                                                                                    foreach ($myrow as $row) { ?><option value="<?php echo $row["c_id"]; ?>"><?php echo $row["Category"]; ?></option><?php } ?></select></td>';
                    // htmlRows += '<td><select onchange="val(this.value)" name="ExpensesCategory[]" class="ExpensesCategory_2 form-control" id="first_dropdown_1"><option aria-readonly="true" disabled selected>Select Category</option></select></td>'
                    htmlRows += '<td><select name="SubCategory[]" class="SubCategory_2 form-control" id="subcategory_' + count + '"><option value=""></option></select></td>';
                    // htmlRows += '<td><input type="text" name="SubCategory[]" class="SubCategory_1 form-control" id="subcategoryid_' + count + '" autocomplete="off"></td>';
                    htmlRows += '<td><textarea type="text" name="Description[]" value="" id="Description_' + count + '" class="form-control Description" autocomplete="off"></textarea></td>';
                    htmlRows += '<td><input type="number" name="ExpensesAmount[]" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" id="ExpensesAmount_' + count + '" class="form-control ExpensesAmount" autocomplete="off"></td>';
                    htmlRows += '<td><input type="date" value="<?= date('Y-m-d') ?>" name="ExpensesDateTime[]" id="ExpensesDateTime_' + count + '" class="form-control ExpensesDateTime" autocomplete="off"></td>';
                    htmlRows += '<td><select name="ExpensesType[]" class="productName_' + count + ' form-control" id="ExpensesTypeid_' + count + '"><option aria-readonly="true" disabled selected>Select Type</option><option value="prepaid">prepaid</option> <option value="paid">paid</option><option value="payable">payable</option></select></td>';
                    htmlRows += '<td><select name="ExpensesPaymentMode[]" class="productName_' + count + ' form-control" id="ExpensesPaymentMode_' + count + '"><option aria-readonly="true" disabled selected>Select Mode</option><option value="cash">cash</option><option value="bank">bank</option></select></td>';
                    htmlRows += '</tr>';
                    $('#invoiceItem').append(htmlRows);
                    $(".select").select2();

                    function showRefundDivApp() {
                        document.getElementById("refundPaymentDiv_'+ count +'").style.display = "block";
                    }
                });


                $(document).ready(function() {
                    function showRefundDivApp() {
                        document.getElementById("refundPaymentDiv_'+ count +'").style.display = "block";
                    }
                });
                $(document).ready(function() {
                    $(".select").select2();
                });


                $(document).on('click', '#removeRows', function() {
                    $(".itemRow:checked").each(function() {
                        $(this).closest('tr').remove();
                    });
                    $('#checkAll').prop('checked', false);
                    calculateTotal();
                });
                $(document).on('blur change', "[id^='ExpensesTypeid_']", function() {
                    calculateTotal();
                    var myid = $(this).attr('id');
                    //console.log(myid);
                    var expenses = $(this).val();
                    if (expenses == 'paid' || expenses == 'prepaid') {
                        $('#ExpensesPaymentMode_' + myid).prop('disabled', false);
                        $('#ExpensesPaymentMode_' + myid).css('background', '#ffffff');
                    } else {
                        $('#ExpensesPaymentMode_' + myid).fadeOut(400, function() {
                            $('#ExpensesPaymentMode_' + myid).prop('disabled', true);
                            $(this).css('background', '#c0c0c0').fadeIn("slow", function() {});
                        });
                    }
                });
            });
        </script>

        <script type="text/javascript">
            $(document).ready(function() {
                function loadData(type, category_id) {
                    //console.log(type);
                    $.ajax({
                        url: "load-data.php",
                        type: "POST",
                        data: {
                            type: type,
                            id: category_id
                        },
                        success: function(data) {
                            if (type == "CategoryData") {
                                $("#subcategoryid_1").html(data);
                            } else {
                                $("#categoryid_1").append(data);
                            }

                        }
                    });
                }

                loadData();

                $("#categoryid_1").on("change", function() {
                    var country = $("#categoryid_1").val();
                    console.log(country);
                    if (country != "") {
                        loadData("CategoryData", country);
                    } else {
                        $("#subcategoryid_1").html("");
                    }

                })
            });
        </script>

        <!-- 

        <script type="text/javascript">
            $(document).ready(function() {

                function loadData1(type, categoryId, cid) {
                    //console.log(cid);
                    $.ajax({
                        url: "load-data.php",
                        data: {
                            type: type,
                            id: categoryId,
                            cid: cid
                        },
                        success: function(data) {
                            if (type == "Category") {
                                $('#subcategoryid_'+ cid).append(data);
                            } 
                            // else {
                            //     $('#categoryid_' + cid).append(data);
                            // }

                        }
                    });
                }

                loadData1();
                $(document).on('change', "[id^='categoryid_']", function() {
                    var c_id = $(this).attr('id');
                    c_id = c_id.replace("categoryid_", '');
                    //console.log(c_id);
                    var cat_id = $('#categoryid_' + c_id).val();
                    console.log(cat_id);
                    if (cat_id != "") {
                        loadData1("CategoryData", cat_id, c_id);
                    } 
                    else {
                        $('#subcategoryid_'+ c_id).append("");
                    }

                });
            });
        </script> -->

        <!-- <script type="text/javascript">
            $(document).ready(function() {
                $("#first_dropdown_1").on("change", function() {
                    $.ajax({
                        'url': "load-data-appened.php",
                        'dataType':"json",
                        'data': {
                            id: $("#first_dropdown_1").val()
                        },
                        'method': 'GET',
                        'success': function(data) {
                            alert(data);
                            var results = data.d.results; //only assumption here this is a array of element with required option value. if it is not we need to print response data and check where all the value of options are stored.
                            var option = '';
                            console.log(hi);
                            $("#second_dropdown_1").html('');
                            for (var i = 0; i < results.length; i++) {
                                option += '<option value="' + results[i] + '">' + results[i] + '</option>';
                            }
                            $("#second-dropdown").append(option);
                        }
                    })
                })

            });
        </script> -->

        <script>
            function val(str) {
                var count = $(".itemRow").length;
                //console.log(str);
                if (str.length == 0) {
                    document.getElementsById("subcategoryid_" + count + "").value = "";
                    return;
                } else {
                    var xmlhttp = new XMLHttpRequest();
                    xmlhttp.onreadystatechange = function() {

                        if (this.readyState == 4 &&
                            this.status == 200) {

                            var myObj = JSON.stringify(this.responseText);
                            //var newObj = JSON.parse(myObj);
                            //var array =myObj.split(',');
                            //var newobj = JSON.parse(myObj);

                            // var newobj1 = newobj.split(',');
                            // for(i=0; i<array.length;i++){
                            //     console.log(array[0]);
                            // }
                            // select = document.getElementById("subcategoryid_" + count + "");
                            // for (let value in newObj) {
                            //     let option = document.createElement("option");
                            //     option.setAttribute('value', newObj[value]);

                            //     let optionText = document.createTextNode(value);
                            //     option.appendChild(optionText);

                            //     select.appendChild(option);
                            // }

                            // for (i = 0; i < myObj.length; i++) {
                            //     option = document.createElement('option');
                            //     option.text = myObj[i]["subCategory"];
                            //     select.append(option);
                            // }

                            //var newObj = JSON.stringify(this.myObj);
                            // let ele = document.getElementById("subcategoryid_" + count + "");
                            // for (let i = 0; i < array.length; i++) {
                            //     // BIND DATA TO <select> ELEMENT.
                            //     ele.innerHTML = ele.innerHTML +
                            //         '<option value="' + array[i] + '">' + array[i] + '</option>';
                            // }
                            //console.log(typeof(myObj));
                            // $.each(newObj, function(key, value) {
                            //     $("#subcategoryid_" + count + "").append('<option value="' + key + '">' + value + '</option>');
                            // });
                            console.log(myObj);
                            document.getElementById("subcategoryid_" + count + "").value.append = myObj;
                        }
                    };

                    // xhttp.open("GET", "filename", true);
                    xmlhttp.open("GET", "load-data-appened.php?categoryid_1=" + str, true);

                    // Sends the request to the server
                    xmlhttp.send();
                }
            }
        </script>

        <!-- <script type="text/javascript">
            $(document).ready(function() {
                function loadDataFor(type, category_Id, cid) {
                    console.log(cid);
                    $.ajax({
                        url: "load-data-appened.php",
                        type: "POST",
                        data: {
                            type: type,
                            id: category_Id,
                            cid: cid
                        },
                        success: function(data) {
                            //alert(data);
                            var results = data.d.results; //only assumption here this is a array of element with required option value. if it is not we need to print response data and check where all the value of options are stored.
                            var option = '';
                            console.log(hi);
                            if (type == "Category") {
                                $("#subcategoryid_" + cid).html('');
                                for (var i = 0; i < results.length; i++) {
                                    option += '<option value="' + results[i] + '">' + results[i] + '</option>';
                                }
                                $("#subcategoryid_" + cid).append(option);
                            }
                        }
                    });
                }

                loadDataFor();

                $(document).on("change", "[id^='categoryid_']", function() {
                    var c_id = $(this).attr('id');
                    c_id = c_id.replace("categoryid_", '');
                    console.log(c_id);
                    var cat_id = $('#categoryid_' + c_id).val();
                    //var country = $("#categoryid_1").val();
                    //console.log(cat_id);
                    if (cat_id != "") {
                        loadDataFor("Category", cat_id, c_id);
                    } else {
                        $("#subcategoryid_" + c_id).html("");
                    }
                })
            });
        </script> -->

        <script>
            function calculateTotal() {
                $("[id^='ExpensesAmount_']").each(function() {
                    //var id = $(this).val();

                    var id = $(this).attr('id');
                    id = id.replace("ExpensesAmount_", '');
                    //console.log(id);

                    var expenses = $('#ExpensesTypeid_' + id).val();


                    //var expenses =  $('#ExpensesTypeid_' + id).val();
                    //console.log(expenses);
                    if (expenses == 'paid' || expenses == 'prepaid') {
                        $('#ExpensesPaymentMode_' + id).prop('disabled', false);
                        $('#ExpensesPaymentMode_' + id).css('background', '#ffffff');
                    } else {
                        $('#ExpensesPaymentMode_' + id).fadeOut(400, function() {
                            $('#ExpensesPaymentMode_' + id).prop('disabled', true);
                            $(this).css('background', '#c0c0c0').fadeIn("slow", function() {});
                        });
                    }

                    if (id == 5) {
                        $('#addRows').prop('disabled', true);
                        //$(this).css('background', '#c0c0c0').fadeIn("slow", function() {});
                    } else {
                        $('#addRows').prop('disabled', false);
                    }
                });
            }
        </script>

        <script>
            $('#id1').on('change', function(e) {
                var values = $(this).val()
                $("#id2 option").hide() //hide all options
                $('#id2').selectpicker('deselectAll') //if want to remove all selcted optn
                if (values.length > 0) {
                    for (var i = 0; i < values.length; i++) {
                        //show where value is same..
                        $("#id2 option[value=" + values[i] + "]").show()
                    }
                } else {
                    $("#id2 option").show() //show all options 
                }
                $('#id2').selectpicker('refresh'); //refresh selctpicker
            });
        </script>



        <!-- jQuery -->
        <!-- <script src="assets/js/jquery-3.2.1.min.js"></script>  -->
        <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>        -->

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

<!-- Mirrored from dreamguys.co.in/demo/doccure/admin/appointment-list.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 30 Nov 2019 04:12:49 GMT -->

</html>