<!-- Add Category Modal -->
<div class="modal custom-modal fade none-border" id="addItemManufacturerModal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Add Manufacturer</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body">
                <form action="action.php" method="POST">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="addManufacturer">Add Manufacturer</label>
                                    <input type="text" class="form-control" name="addManufacturer" id="addManufacturer" placeholder="Add Manufacturer" required>
                                </div>
                            </div>
                        </div>
                        <div>
                            <button class="btn bg-primary btn-sm" style="color:#fff; float:right;" name="addManufacturerName" id="addManufacturerName">Add Manufacturer</button>
                        </div>
                        <div class="row mt-5">
                            <div class="col-md-12">
                                <label for="addItemSubManufacturerName" style="color:red;">Delete Manufacturer</label>
                                <br>
                                <select name="deleteManufacturer" id="deleteManufacturer" class="select" style="width: 76%;">
                                    <?php
                                    $whereManufacturer = array("is_deleted" =>  '0');
                                    $myRowManu = $obj->select_record_where("manufacturer", $whereManufacturer);
                                    foreach ($myRowManu as $rowManu) {
                                    ?>
                                        <option value="<?php echo $rowManu["manufacturer_id"]; ?>"><?php echo $rowManu["manufacturer_name"]; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                                <span><button class="btn btn-danger" style="width: 23%;" onclick="removeManufacturer(this)">Delete</button></span>
                            </div>
                        </div>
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
<script>
    function removeManufacturer() {
        var x = document.getElementById("deleteManufacturer");
        var id = x.value;
        $.ajax({
            type: "POST",
            url: "action.php",
            data: {
                deleteManufacturer: id
            },
            dataType: "text",
            success: function(data) {
                location.reload(true);
                //$("#deleteCategory").('inventory-add-items.php');
            }
        });
    }
</script>