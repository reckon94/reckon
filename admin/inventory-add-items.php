<?php
include "action.php";
$obj->checkLoggedIn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Reckon - Inventory Add Items Page</title>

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

    <!-- Jquery-->
    <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.jquery.min.js"></script> -->

    <!-- Jquery Chosen CSS-->
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.min.css"> -->

    <!-- Tom Select -->
    <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css"> -->

    <!-- Select2 -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

    <!-- Main CSS -->
    <link rel="stylesheet" href="assets/css/style.css">


    <style>
        .form-row {
            margin-top: 10px;
        }
    </style>

    <!-- Include Style -->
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
                            if (isset($_GET["update_inventory_item_id"])) {
                                $inventoryItemId = $_GET["update_inventory_item_id"];
                                $itemId = $_GET["update_inventory_item"];
                                $whereInventoryItemId = array("inventory_item_id" => $inventoryItemId);
                                $whereItemId = array("item_id" => $itemId);
                                $rowUpdateInventory = $obj->select_record_where_more("inventory_item", $whereInventoryItemId, $whereItemId);
                                foreach ($rowUpdateInventory as $rowUpdateInventoryData)  {
                            ?>
                                <form action="action.php" method="POST" enctype="multipart/form-data">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="table-responsive">
                                                        <table class="table table-bordered table-hover table-center mb-0" id="inventoryItem">
                                                            <tr>
                                                                <th width="2%"><input id="checkAll" class="ml-1" type="checkbox"></th>
                                                                <th style="display: none;">Sr No.</th>
                                                                <th width="14%">Item</th>
                                                                <th width="12%">Category <span> <button type="button" class="btn bg-primary collapsible float-right" style="color:#fff; padding:1px 5px;" data-toggle="modal" data-target="#addItemCategoryModal"><i class="fa fa-plus"></i></button></span></th>
                                                                <th width="12%">Supplier <span> <button type="button" class="btn bg-primary collapsible float-right" style="color:#fff; padding:1px 5px;" data-toggle="modal" data-target="#addItemSupplierModal"><i class="fa fa-plus"></i></button></span></th>
                                                                <th width="14%">Manufacturer <span> <button type="button" class="btn bg-primary collapsible float-right" style="color:#fff; padding:1px 5px;" data-toggle="modal" data-target="#addItemManufacturerModal"><i class="fa fa-plus"></i></button></span></th>
                                                                <th width="10%">Type</th>
                                                                <th width="10%" style="display:none;" class="show">Depreciation type</th>
                                                                <th width="10%">Depreciation type</th>
                                                                <th width="12%">Price</th>
                                                                <th width="8%">Reorder Level</th>
                                                                <th width="10%">Upload Image</th>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <input class="itemRow mt-2" type="checkbox" disabled readonly>
                                                                </td>
                                                                <td><input type="text" name="itemName" value="<?php echo $rowUpdateInventoryData["item_name"]; ?>" id="itemName_1" class="form-control itemName" autocomplete="off" required></td>
                                                                <td>
                                                                    <select name="itemCategory" class="select form-control" Placeholder="Select" id="itemCategory_1" required>
                                                                        <!-- <option readonly selected disabled>Select</option> -->
                                                                        <option value="<?php echo $rowUpdateInventoryData["item_category"]; ?>"><?php echo $rowUpdateInventoryData["item_category"]; ?></option>
                                                                        <?php
                                                                        $whereCategory = array("is_deleted" =>  '0');
                                                                        $myRow = $obj->select_record_where("category", $whereCategory);
                                                                        foreach ($myRow as $rowCat) {
                                                                        ?>
                                                                            <?php if($rowUpdateInventoryData["item_category"] != $rowCat["category_name"]) { ?>
                                                                                <option value="<?php echo $rowCat["category_name"]; ?>"><?php echo $rowCat["category_name"]; ?></option>
                                                                            <?php } ?>
                                                                        <?php
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select name="itemSupplier" class="select form-control" Placeholder="Select" id="itemSupplier_1" required>
                                                                        <!-- <option readonly selected disabled>Select</option> -->
                                                                        <option value="<?php echo $rowUpdateInventoryData["item_supplier"]; ?>"><?php echo $rowUpdateInventoryData["item_supplier"]; ?></option>
                                                                        <?php
                                                                        $whereSupplier = array("is_deleted" =>  '0');
                                                                        $myRowSup = $obj->select_record_where("supplier", $whereSupplier);
                                                                        foreach ($myRowSup as $rowSup) {
                                                                        ?>
                                                                            <?php if($rowUpdateInventoryData["item_supplier"] != $rowSup["supplier_name"]) { ?>
                                                                                <option value="<?php echo $rowSup["supplier_name"]; ?>"><?php echo $rowSup["supplier_name"]; ?></option>
                                                                            <?php } ?>
                                                                        <?php
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select name="itemManufacturer" class="select form-control" Placeholder="Select" id="itemManufacturer_1" required>
                                                                        <!-- <option readonly selected disabled>Select</option> -->
                                                                        <option value="<?php echo $rowUpdateInventoryData["item_manufacturer"]; ?>"><?php echo $rowUpdateInventoryData["item_manufacturer"]; ?></option>
                                                                        <?php
                                                                        $whereManufacturer = array("is_deleted" =>  '0');
                                                                        $myRowManu = $obj->select_record_where("manufacturer", $whereManufacturer);
                                                                        foreach ($myRowManu as $rowManu) {
                                                                        ?>
                                                                            <?php if($rowUpdateInventoryData["item_manufacturer"] != $rowManu["manufacturer_name"]) { ?>
                                                                                <option value="<?php echo $rowManu["manufacturer_name"]; ?>"><?php echo $rowManu["manufacturer_name"]; ?></option>
                                                                            <?php } ?>
                                                                        <?php
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select name="itemType" class="select form-control" Placeholder="Type" id="itemType_1" required>
                                                                        <!-- <option readonly selected disabled>Select</option> -->
                                                                        <option value="<?php echo $rowUpdateInventoryData["item_type"]; ?>"><?php echo $rowUpdateInventoryData["item_type"]; ?></option>
                                                                        <?php if($rowUpdateInventoryData["item_type"] != 'Inventory') { ?>
                                                                        <option value="Inventory">Inventory</option>
                                                                        <?php } if ($rowUpdateInventoryData["item_type"] != 'Asset'){ ?>
                                                                        <option value="Asset">Asset</option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </td>
                                                                <td style="display:none;" class="showAssets_1">
                                                                    <select name="itemTypeColumn1" class="select form-control" id="itemTypeColumn1_1" style="display:none;">
                                                                        <option readonly selected disabled>Select</option>
                                                                        <option value="RMB 50">RMB 50</option>
                                                                        <option value="RMB 100">RMB 100</option>
                                                                        <option value="RMB 150">RMB 150</option>
                                                                        <option value="RMB 200">RMB 200</option>
                                                                    </select>
                                                                    <!-- <input type="text" name="itemTypeColumn1[]" value="RBM 50, RBM 100, RBM 150, RBM 200" style="display:none;" class="form-control" id="itemTypeColumn1_1"> -->
                                                                </td>
                                                                <td class="showAssets_1">
                                                                    <select name="updateItemTypeColumn1" class="select form-control" id="updateItemTypeColumn1_1">
                                                                        <!-- <option readonly selected disabled>Select</option> -->
                                                                        <option value="<?php echo $rowUpdateInventoryData["item_depreciation_type"]; ?>"><?php echo $rowUpdateInventoryData["item_depreciation_type"]; ?></option>
                                                                        <?php if($rowUpdateInventoryData["item_depreciation_type"] != 'RMB 50'){ ?>
                                                                        <option value="RMB 50">RMB 50</option>
                                                                        <?php } if($rowUpdateInventoryData["item_depreciation_type"] != 'RMB 100'){ ?>
                                                                        <option value="RMB 100">RMB 100</option>
                                                                        <?php } if($rowUpdateInventoryData["item_depreciation_type"] != 'RMB 150'){ ?>
                                                                        <option value="RMB 150">RMB 150</option>
                                                                        <?php } if($rowUpdateInventoryData["item_depreciation_type"] != 'RMB 200'){ ?>
                                                                        <option value="RMB 200">RMB 200</option>
                                                                        <?php } ?>
                                                                    </select>
                                                                    <!-- <input type="text" name="itemTypeColumn1[]" value="RBM 50, RBM 100, RBM 150, RBM 200" style="display:none;" class="form-control" id="itemTypeColumn1_1"> -->
                                                                </td>
                                                                <td style="display:none;" class="showInventory_1">
                                                                    <input type="text" name="itemTypeColumn1" value="" style="display:none;" class="form-control" id="itemTypeColumn2_1" readonly>
                                                                </td>
                                                                <td>
                                                                    <input type="number" name="itemPrice" value="<?php echo $rowUpdateInventoryData["item_price"]; ?>" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" value="0" id="itemPrice_1" class="form-control" autocomplete="off" required>
                                                                </td>
                                                                <td>
                                                                    <input type="number" name="itemReorderLevel" value="<?php echo $rowUpdateInventoryData["item_reorder_level"]; ?>" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" value="0" id="itemReorderLevel_1" class="form-control" autocomplete="off">
                                                                </td>
                                                                <td class="text-center">
                                                                    <label for="itemImage_1" style="display: inline-block; color:#fff; padding:6px 9px;" class="bg-primary mt-1">Choose file</label>
                                                                    <input type="file" name="itemImage[]" value="<?php echo $rowUpdateInventoryData["item_image"]; ?>" class="form-control" id="itemImage_1" hidden>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                </div>
                                            </div>
                                            <!-- <div class="row pt-2">
                                                <div class="">
                                                    <div class="btn-group" role="group">
                                                        <input type="button" class="btn btn-light delete" id="removeRows" value="- Delete"></input>
                                                        <button class="btn bg-primary btn-block" id="addRows" style="color: #fff;" type="button"> + Add Items </button>
                                                    </div>
                                                </div>
                                            </div> -->
                                        </div>
                                    </div>
                                    <!-- Update Items-->
                                    <div class="row">
                                        <div class="col-sm-12 text-right mb-4">
                                            <div>
                                                <input type="hidden" name="itemNo" value="<?php echo $rowUpdateInventoryData["item_id"]; ?>" id="itemCode_1" class="form-control">
                                                <input type="hidden" name="inventoryItemNo" value="<?php echo $rowUpdateInventoryData["inventory_item_id"]; ?>" id="inventoryItemCode_1" class="form-control">
                                                <button class="btn bg-primary" id="update_inventory_item" style="color: #fff;" name="update_inventory_item" type="submit">Update</button>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Update Items-->
                                </form>
                            <?php } } else { ?>
                                <form action="action.php" method="POST" enctype="multipart/form-data">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-hover table-center mb-0" id="inventoryItem">
                                                        <tr>
                                                            <th width="2%"><input id="checkAll" class="ml-1" type="checkbox"></th>
                                                            <th style="display: none;">Sr No.</th>
                                                            <th width="14%">Item</th>
                                                            <th width="12%">Category <span> <button type="button" class="btn bg-primary collapsible float-right" style="color:#fff; padding:1px 5px;" data-toggle="modal" data-target="#addItemCategoryModal"><i class="fa fa-plus"></i></button></span></th>
                                                            <th width="12%">Supplier <span> <button type="button" class="btn bg-primary collapsible float-right" style="color:#fff; padding:1px 5px;" data-toggle="modal" data-target="#addItemSupplierModal"><i class="fa fa-plus"></i></button></span></th>
                                                            <th width="14%">Manufacturer <span> <button type="button" class="btn bg-primary collapsible float-right" style="color:#fff; padding:1px 5px;" data-toggle="modal" data-target="#addItemManufacturerModal"><i class="fa fa-plus"></i></button></span></th>
                                                            <th width="10%">Type</th>
                                                            <th width="10%" style="display:none;" class="show">Depreciation type</th>
                                                            <th width="12%">Price</th>
                                                            <th width="8%">Reorder Level</th>
                                                            <th width="10%">Upload Image</th>
                                                        </tr>
                                                        <tr>
                                                            <td><input class="itemRow mt-2" type="checkbox" disabled readonly></td>
                                                            <td style="display: none;"><input type="text" name="itmeNo[]" value="1" id="itemCode_1" class="form-control" autocomplete="off"></td>
                                                            <td><input type="text" name="itemName[]" id="itemName_1" class="form-control itemName" autocomplete="off" required></td>
                                                            <td>
                                                                <select name="itemCategory[]" class="select form-control" Placeholder="Select" id="itemCategory_1" required>
                                                                    <option readonly selected disabled>Select</option>
                                                                    <?php
                                                                    $whereCategory = array("is_deleted" =>  '0');
                                                                    $myRow = $obj->select_record_where("category", $whereCategory);
                                                                    foreach ($myRow as $rowCat) {
                                                                    ?>
                                                                        <option value="<?php echo $rowCat["category_name"]; ?>"><?php echo $rowCat["category_name"]; ?></option>
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select name="itemSupplier[]" class="select form-control" Placeholder="Select" id="itemSupplier_1" required>
                                                                    <option readonly selected disabled>Select</option>
                                                                    <?php
                                                                    $whereSupplier = array("is_deleted" =>  '0');
                                                                    $myRowSup = $obj->select_record_where("supplier", $whereSupplier);
                                                                    foreach ($myRowSup as $rowSup) {
                                                                    ?>
                                                                        <option value="<?php echo $rowSup["supplier_name"]; ?>"><?php echo $rowSup["supplier_name"]; ?></option>
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select name="itemManufacturer[]" class="select form-control" Placeholder="Select" id="itemManufacturer_1" required>
                                                                    <option readonly selected disabled>Select</option>
                                                                    <?php
                                                                    $whereManufacturer = array("is_deleted" =>  '0');
                                                                    $myRowManu = $obj->select_record_where("manufacturer", $whereManufacturer);
                                                                    foreach ($myRowManu as $rowManu) {
                                                                    ?>
                                                                        <option value="<?php echo $rowManu["manufacturer_name"]; ?>"><?php echo $rowManu["manufacturer_name"]; ?></option>
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select onchange="addCol(this);" name="itemType[]" class="select form-control" Placeholder="Type" id="itemType_1" required>
                                                                    <option readonly selected disabled>Select</option>
                                                                    <option value="Inventory">Inventory</option>
                                                                    <option value="Asset">Asset</option>
                                                                </select>
                                                            </td>
                                                            <td style="display:none;" class="showAssets_1">
                                                                <select name="itemTypeColumn1[]" class="select form-control" id="itemTypeColumn1_1" style="display:none;">
                                                                    <option readonly selected disabled>Select</option>
                                                                    <option value="RMB 50">RMB 50</option>
                                                                    <option value="RMB 100">RMB 100</option>
                                                                    <option value="RMB 150">RMB 150</option>
                                                                    <option value="RMB 200">RMB 200</option>
                                                                </select>
                                                                <!-- <input type="text" name="itemTypeColumn1[]" value="RBM 50, RBM 100, RBM 150, RBM 200" style="display:none;" class="form-control" id="itemTypeColumn1_1"> -->
                                                            </td>
                                                            <td style="display:none;" class="showInventory_1">
                                                                <input type="text" name="itemTypeColumn1[]" style="display:none;" class="form-control" id="itemTypeColumn2_1" readonly>
                                                            </td>
                                                            <td>
                                                                <input type="number" name="itemPrice[]" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" value="0" id="itemPrice_1" class="form-control" autocomplete="off" required>
                                                            </td>
                                                            <!-- <td>
                                                            <input type="date" name="itemOpeningInv[]" style="height:35px;" class="form-control mt-2" id="itemOpeningInv_1">
                                                        </td> -->
                                                            <td>
                                                                <input type="number" name="itemReorderLevel[]" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" value="0" id="itemReorderLevel_1" class="form-control" autocomplete="off">
                                                            </td>
                                                            <td class="text-center">
                                                                <label for="itemImage_1" style="display: inline-block; color:#fff; padding:6px 9px;" class="bg-primary mt-1">Choose file</label>
                                                                <input type="file" name="itemImage[]" id="itemImage_1" hidden required>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="row pt-2">
                                                <div class="">
                                                    <div class="btn-group" role="group">
                                                        <input type="button" class="btn btn-light delete" id="removeRows" value="- Delete"></input>
                                                        <button class="btn bg-primary btn-block" id="addRows" style="color: #fff;" type="button"> + Add Items </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--Add Or Create Items-->
                                    <div class="row">
                                        <div class="col-sm-12 text-right mb-4">
                                            <div class="btn-group">
                                                <button class="btn bg-primary" id="create_inventory_item" style="color: #fff;" name="create_inventory_item" type="submit"> Save </button>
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

                    <!-- Add Category Modal -->
                    <?php require 'assets/modal/inventory-item-category-modal.php'; ?>
                    <!-- Add Category Modal-->

                    <!-- Add Supplier Modal -->
                    <?php require 'assets/modal/inventory-supplier-modal.php'; ?>
                    <!-- Add Supplier Modal-->

                    <!-- Add Manufacturer Modal -->
                    <?php require 'assets/modal/inventory-manufacturer-modal.php'; ?>
                    <!-- Add Manufacturer Modal-->

                </div>
            </div>
        </div>
        <!-- /Page Wrapper -->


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
        <?php include "assets/js/inventory-add-items.php"; ?>
        <!-- <script src="assets/js/inventory-add-items.php" type="text/javascript"></script> -->

</body>

</html>