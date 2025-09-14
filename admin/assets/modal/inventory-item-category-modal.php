<!-- Add Category Modal -->
<div class="modal custom-modal fade none-border" id="addItemCategoryModal">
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
                                    <label for="addItemSubCategoryName">Add Category</label>
                                    <input type="text" class="form-control" name="addItemSubCategoryName" id="addItemSubCategoryName" placeholder="Add Category" required>
                                </div>
                            </div>
                        </div>
                        <div>
                            <button class="btn bg-primary btn-sm" style="color:#fff; float:right;;" name="addItemSubCategory" id="addItemSubCategory">Add Category</button>
                        </div>
                        <div class="row mt-5">
                            <div class="col-md-12">
                                <label for="addItemSubCategoryName" style="color:red;">Delete Category</label>
                                <br>
                                <select name="deleteCategory" id="deleteCategory" class="select" style="width: 76%;">
                                    <?php
                                    $whereCategory = array("is_deleted" =>  '0');
                                    $myRow = $obj->select_record_where("category", $whereCategory);
                                    foreach ($myRow as $rowCat) {
                                    ?>
                                        <option value="<?php echo $rowCat["category_id"]; ?>"><?php echo $rowCat["category_name"]; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                                <span><button class="btn btn-danger" style="width: 23%;" onclick="removeCategory(this)">Delete</button></span>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="row mt-4">
                        <class class="col-md-12">
                            <select name="" id="" class="form-control">
                                <option value=""> Hamza </option>
                                <a href="#" class="dropdown-item" data-toggle="modal" data-target="#exampleModal-<?php echo $specialistrow["ID"]; ?>"><i class="fa fa-trash-o m-r-5"></i> Delete</a>
                            </select>
                        </class>
                    </div> -->
                </form>
            </div>
            <div class="modal-footer justify-content-end">
                <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- /Add Category Modal -->


<!-- Delete Category -->
<script>
    function removeCategory() {
        var x = document.getElementById("deleteCategory");
        var id = x.value;
        console.log(id);
        $.ajax({
            type: "POST",
            url: "action.php",
            data: {
                deleteCatyegor: id
            },
            dataType: "text",
            success: function(data) {
                location.reload(true);
                //$("#deleteCategory").('inventory-add-items.php');
            }
        });
    }
</script>