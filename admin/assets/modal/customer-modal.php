<!-- Add Customer Modal -->
<div class="modal fade" id="add_customer_modal" aria-hidden="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Add Customer </h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-content p-2">
                    <form action="action.php" id="customerForm" method="POST">
                        <div class="">
                            <div class="">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <label for="inputName3" style="font-weight: 600;"><i></i>Customer ID</label>
                                                <input type="text" class="form-control" name="cid" id="inputName3" placeholder="CustomerID" disabled>
                                            </div>
                                            <div class="col-sm-6">
                                                <label for="inputName3" style="font-weight: 600;"><i></i>Customer Name<span style="color: red;">*</span></label>
                                                <input type="text" class="form-control" name="name" id="inputName3" placeholder="Name" required>
                                            </div>
                                        </div>
                                        <div class="row pt-4">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label style="font-weight: 600;">Gender</label>
                                                    <select name="gender" class="form-control">
                                                        <option value="Male">Male</option>
                                                        <option value="Female">Female</option>
                                                        <option value="Others">Other</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <label for="inputdob3" style="font-weight: 600;"><i></i>Date of Birth<span style="color: red;">*</span></label>
                                                <input type="date" class="form-control" name="dob" id="inputdob3" placeholder="DOB" required>
                                            </div>
                                        </div>
                                        <div class="row pt-4">
                                            <div class="col-sm-6">
                                                <label for="inputage3" style="font-weight: 600;">Age<span style="color: red;">*</span></label>
                                                <input type="text" class="form-control" id="inputage3" name="age" placeholder="Age" required>
                                            </div>
                                            <div class="col-sm-6">
                                                <label for="inputPhone3" style="font-weight: 600;">Contact Number<span style="color: red;">*</span></label>
                                                <input type="text" class="customerNumber form-control" maxlength="12" id="inputPhone3" name="phone" placeholder="03xx-xxxxxxx" required>
                                            </div>
                                        </div>
                                        <div class="row pt-4">
                                            <div class="col-sm-6">
                                                <div>
                                                    <label for="inputEmail3" style="font-weight: 600;">Email</label>
                                                    <input type="email" class="form-control" id="inputEmail3" name="email" placeholder="Email">
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <label for="inputAddress3" style="font-weight: 600;">Address</label>
                                                <input type="text" class="form-control" id="inputAddress3" name="address" placeholder="Address">
                                            </div>
                                        </div>
                                        <div class="row pt-4">
                                            <div class="col-sm-6">
                                                <label for="inputCnic3" style="font-weight: 600;">CNIC<span style="color: red;">*</span></label>
                                                <input type="text" class="cnicnumber form-control" id="inputcnic3" maxlength="15" name="cnic" placeholder="CNIC: 3xxxx-xxxxxxx-x" required>
                                            </div>
                                            <div class="col-sm-6">
                                                <label for="inputSpecialist3" style="font-weight: 600;">Specialist</label>
                                                <input type="text" class="form-control" id="inputSpecialist3" name="Specialist" placeholder="Specialist">
                                            </div>
                                        </div>
                                        <div class="row pt-4">
                                            <div class="col-sm-6">
                                                <label for="inputRefferedby3" style="font-weight: 600;">Reffered by</label>
                                                <input type="text" class="form-control" id="inputRefferedby3" name="Refferedby" placeholder="Reffered by">
                                            </div>
                                            <div class="col-sm-6">
                                                <label for="inputTag3" style="font-weight: 600;">Tag</label>
                                                <input type="text" class="form-control" id="inputTag3" name="Tag" placeholder="Tag">
                                            </div>
                                        </div>
                                        <div class="row pt-4">
                                            <div class="col-sm-12">
                                                <label for="inputTag3" style="font-weight: 600;">Add Attachment</label>
                                                <div class="upload-img">
                                                    <div class="change-photo-btn">
                                                        <span><i class="fe fe-upload"></i> Upload Photo</span>
                                                        <input type="file" class="upload">
                                                    </div>
                                                    <small class="form-text text-muted">Allowed JPG, GIF or PNG. Max size of 2MB</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 text-right mb-4">
                                <div class="btn-group shadow-0" role="group">
                                    <input type="reset" class="btn btn-light" value="Cancel"></input>
                                    <input class="btn bg-primary" type="submit" style="color:#fff ;" name="add-customer" value="Save"></input>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Add Customer-->


<!-- Phone Validation -->
<script>
    $(document).ready(function() {

        $('.customerNumber').keydown(function(e) {
            var key = e.charCode || e.keyCode || 0;
            $text = $(this);
            if (key !== 8 && key !== 9) {
                if ($text.val().length === 4) {
                    $text.val($text.val() + '-');
                }

            }

            return (key == 8 || key == 9 || key == 46 || (key >= 48 && key <= 57) || (key >= 96 && key <= 105));
        });
        $(function() {

            $('.cnicnumber').keydown(function(e) {
                var key = e.charCode || e.keyCode || 0;
                $text = $(this);
                if (key !== 8 && key !== 9) {
                    if ($text.val().length === 5) {
                        $text.val($text.val() + '-');
                    }
                    if ($text.val().length === 13) {
                        $text.val($text.val() + '-');
                    }
                }

                return (key == 8 || key == 9 || key == 46 || (key >= 48 && key <= 57) || (key >= 96 && key <= 105));
            })
        });
    });
</script>

<!-- <script src="https://code.jquery.com/jquery-3.4.1.js"></script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>


<script>
    $("#customerForm").validate({
        /**
         * *********************************
         * !Showing Error Below Select2 Dropdown
         * *********************************
         */
        // errorPlacement: function(error, element) {
        // 	if (element.hasClass('show-error-below')) {
        // 		error.insertAfter(element.next('.select2-container'));
        // 	} else {
        // 		error.insertAfter(element);
        // 	}
        // },
        rules: {
            /**
             * *********************************
             * ? Customer Validation Rules
             * *********************************
             */
            name: {
                required: true,
            },
            dob: {
                required: true,
            },
            age: {
                required: true,
            },
            phone: {
                required: true,
            },
            cnic: {
                required: true,
            },
        },
        /**
         * *********************************
         * ? Validation Errpor Messages
         * *********************************
         */
        messages: {
            name: {
                required: "Name is Required",
            },
            dob: {
                required: "DOB is Required",
            },
            age: {
                required: "Age is Required",
            },
            phone: {
                required: "Phone is Required",
            },
            cnic: {
                required: "CNIC is Required",
            },
            // email: {
            //     required: "Email is requied",
            // },
        }
    });
</script>