<!-- Add Supplier Modal -->
<div class="modal fade" id="add_supplier_modal" aria-hidden="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Add Supplier </h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-content p-2">
                    <form action="action.php" method="POST">
                        <div class="">
                            <div class="">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="row pt-1">
                                            <div class="col-sm-6">
                                                <label for="supplierName" style="font-weight: 600;"><i></i>Supplier Name</label>
                                                <input type="text" class="form-control" name="supplierName" id="supplierName" placeholder="Name" required>
                                            </div>
                                            <div class="col-sm-6">
                                                <label for="supplierPhone" style="font-weight: 600;">Contact Number</label>
                                                <!-- <input type="text" class="txtnumber form-control" maxlength="12" id="supplierPhone" name="supplierPhone" placeholder="03xx-xxxxxxx" required> -->
                                                <input type="text" class="supplierNumber form-control" maxlength="12" id="supplierPhone" name="supplierPhone" placeholder="03xx-xxxxxxx" required>
                                            </div>
                                        </div>
                                        <div class="row pt-4">
                                            <div class="col-sm-6">
                                                <label for="supplierAddress" style="font-weight: 600;">Address</label>
                                                <input type="text" class="form-control" id="supplierAddress" name="supplierAddress" placeholder="Address" required>
                                            </div>
                                            <div class="col-sm-6">
                                                <label for="supplierNTN" style="font-weight: 600;"><i></i>NTN</label>
                                                <input type="text" class="form-control" id="supplierNTN" name="supplierNTN" placeholder="NTN" required>
                                            </div>

                                        </div>
                                        <div class="row pt-4">
                                            <div class="col-sm-6">
                                                <label for="supplierSLA" style="font-weight: 600;">SLA Date</label>
                                                <input type="date" class="form-control" id="supplierSLA" name="supplierSLA" value="<?= date('Y-m-d') ?>" required>
                                            </div>
                                            <div class="col-sm-6">
                                                <label for="supplierCreated" style="font-weight: 600;">Created Date</label>
                                                <input type="date" class="form-control" id="supplierCreated" name="supplierCreated" value="<?= date('Y-m-d') ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-sm-12 text-right mb-4">
                                <div class="btn-group shadow-0" role="group">
                                    <!-- <input type="reset" class="btn btn-light" value="Cancel"></input> -->
                                    <input class="btn bg-primary" type="submit" style="color:#fff ;" name="add-supplier" value="Save"></input>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Phone Validation -->
<script>
    $('.addToCartButton').click(function(e) {
        e.preventDefault(); //Added this
        alert("bob");
        //addToCart($(this).attr("id"));
    });
    $(document).ready(function() {

        $('.supplierNumber').keydown(function(e) {
            var key = e.charCode || e.keyCode || 0;
            $text = $(this);
            if (key !== 8 && key !== 9) {
                if ($text.val().length === 4) {
                    $text.val($text.val() + '-');
                }

            }

            return (key == 8 || key == 9 || key == 46 || (key >= 48 && key <= 57) || (key >= 96 && key <= 105));
        })
    });
</script>