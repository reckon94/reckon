<!-- Add Category Modal -->
<div class="modal custom-modal fade none-border" id="addInventorySupplierModal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Add Supplier</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body">
                <form action="action.php" method="POST">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="addSuppliery">Add Supplier</label>
                                    <input type="text" class="form-control" name="addInventorySupplier" id="addInventorySupplier" placeholder="Add Supplier" required>
                                </div>
                            </div>
                        </div>
                        <div>
                            <button class="btn bg-primary btn-sm" style="color:#fff; float:right;" name="addInventorySupplierName" id="addInventorySupplierName">Add Supplier</button>
                        </div>
                        <!-- <div class="row mt-5">
                            <div class="col-md-12">
                                <label for="addItemSubCategoryName" style="color:red;">Delete Supplier</label>
                                <br>
                                <select name="deleteSupplier" id="deleteSupplier" class="select" style="width: 76%;">
                                    <?php
                                    $whereSupplier = array("is_deleted" =>  '0');
                                    $myRowSup = $obj->select_record_where("supplier", $whereSupplier);
                                    foreach ($myRowSup as $rowSup) {
                                    ?>
                                        <option value="<?php echo $rowSup["supplier_id"]; ?>"><?php echo $rowSup["supplier_name"]; ?></option>

                                    <?php
                                    }
                                    ?>
                                </select>
                                <span><button class="btn btn-danger" style="width: 23%;" onclick="removeSupplier(this)">Delete</button></span>
                            </div>
                        </div> -->
                    </div>
                </form>
            </div>
            <div class="modal-footer justify-content-end">
                <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- /Add Category Modal -->


<!-- Delete Supplier -->
<!-- <script>
    function removeSupplier() {
        var x = document.getElementById("deleteSupplier");
        var id = x.value;
        console.log(id);
        $.ajax({
            type: "POST",
            url: "action.php",
            data: {
                deleteSupplier: id
            },
            dataType: "text",
            success: function(data) {
                location.reload(true);
                //$("#deleteCategory").('inventory-add-items.php');
            }
        });
    }
</script> -->