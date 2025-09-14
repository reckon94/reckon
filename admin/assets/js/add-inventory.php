<script type="text/javascript">
    /**
     * ========================================================
     * ? Add More Rows To Data Table
     * ========================================================
     */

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
            htmlRows += '<td><input type="text" name="inventoryNo[]" value="' + count + '" id="inventoryItemCode_' + count + '" class="form-control" autocomplete="off"></td>';
            htmlRows += '<td><select name="itemName[]" onchange="val(this.value)" class="select_' + count + ' form-control" id="itemId_1" required><option aria-readonly="true" disabled selected required>Select</option><?php $where = array("is_deleted" =>  '0');
                                                                                                                                                                                                                                        $myrow = $obj->select_record_where("inventory_item", $where);
                                                                                                                                                                                                                                        foreach ($myrow as $row) { ?> <option value="<?php echo $row["inventory_item_id"]; ?>"><?php echo $row["item_name"]; ?></option> <?php } ?></select></td>';
            htmlRows += '<td> <input type="text" name="categoryName[]" value="" class="categoryName_1 form-control" id="categoryId_' + count + '"></td>'
            htmlRows += '<td><input type="number" name="batch[]" id="batch_' + count + '" value="1"  min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" class="form-control price" autocomplete="off" required></td>';
            htmlRows += '<td><input type="number" name="cost[]" id="cost_' + count + '" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" class="form-control cost" autocomplete="off" required></td>';
            htmlRows += '<td><input type="number" name="quantity[]" id="quantity_' + count + '" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" class="form-control quantity" autocomplete="off"></td>';
            htmlRows += '<td><input type="number" name="amount[]" id="amount_' + count + '" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" class="form-control amount" autocomplete="off" required></td>';
            htmlRows += '<td><div class="row"><div class="col-md-4"><input type="number" name="discount[]" value="0" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" value="0" id="discount_' + count + '" class="form-control discount" autocomplete="off"></div><div class="col-md-4"><select name="discountValue[]" class="form-control" id="discountValue_' + count + '"><option value="va">va</option><option value="%">%</option></select></div><div class="col-md-4"><select name="discountValue2[]" class="form-control" id="discountValue2_' + count + '"><option value="Lump_sum">Lump_sum</option><option value="individual">individual</option></select></div></div></td>';
            htmlRows += '<td><div class="row"><div class="col-md-4"><input type="number" name="tax[]" value="0" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" id="tax_' + count + '" class="form-control tax" autocomplete="off"></div><div class="col-md-4"><select name="taxValue[]" class="form-control" id="taxValue_' + count + '"><option value="va">va</option><option value="%">%</option></select></div><div class="col-md-4"><select name="taxValue2[]" class="form-control" id="taxValue2_' + count + '"><option value="Lump_sum">Lump_sum</option><option value="individual">individual</option></select></div></div></td>';
            htmlRows += '<td><input type="number" name="sellingPrice[]" id="sellingPrice_' + count + '" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" class="form-control sellingPrice" autocomplete="off"></td>';
            htmlRows += '<td><input type="date" name="expiryDate[]" style="width: 80%;" id="expiryDate_' + count + '" class="form-control expiryDate"></td>';
            htmlRows += '</tr>';
            $('#inventoryItem').append(htmlRows);

            /**
             * ========================================*
             * ? **************************************
             * ! **********Select2 Dropdown***********  
             * ? **************************************
             * ========================================*
             */
            $('.select_' + count + '').select2();
        });

        $(document).on('click', '#removeRows', function() {
            $(".itemRow:checked").each(function() {
                $(this).closest('tr').remove();
                count = count - 1;
            });
            $('#checkAll').prop('checked', false);
            calculateTotal();
        });
        $(document).on('keyup blur', "[id^=cost_]", function() {
            calculateTotal();
        });
        $(document).on('keyup blur', "[id^=quantity_]", function() {
            calculateTotal();
        });
        $(document).on('keyup blur', "[id^=amount_]", function() {
            calculateTotal();
        });
        $(document).on('keyup blur', "[id^=discount_]", function() {
            calculateTotal();
        });
        $(document).on('change keyup blur', "[id^=discountValue_]", function() {
            calculateTotal();
        });
        $(document).on('change keyup blur', "[id^=discountValue2_]", function() {
            calculateTotal();
        });
        $(document).on('keyup blur', "[id^=tax_]", function() {
            calculateTotal();
        });
        $(document).on('change keyup blur', "[id^=taxValue_]", function() {
            calculateTotal();
        });
        $(document).on('change keyup blur', "[id^=taxValue2_]", function() {
            calculateTotal();
        });

        $(document).on('keyup blur', "#amountPaid", function() {
            var amountPaid = $(this).val();
            var totalAftertax = $('#totalAftertax').val();

            if (totalAftertax > amountPaid) {
                var totalAftertax1 = (totalAftertax - amountPaid);
                $('#amountDue').val(totalAftertax1);
                $('#balanced').val(0)
            }

            if (amountPaid == totalAftertax) {
                $('#balanced').val(0)
                $('#amountDue').val(0)
            }

            if (amountPaid > totalAftertax) {
                var totalAftertax0 = (amountPaid - totalAftertax);
                $('#balanced').val(totalAftertax0)
                $('#amountDue').val(0)
            }

        });

    });

    $(document).ready(function() {
        $(".select").select2();
    });


    /**
     * ===========================================*
     * ? ******************************************
     * ! *********Inventory Calculation***********  
     * ? ******************************************
     * ============================================*
     */

    function calculateTotal() {
        var totalAmount = 0;
        var netAmount = 0;
        var calculate_value_discount = 0;
        var calculate_value_tax = 0;
        var calculate_individual_discount = 0;
        var calculate_percentage_discount = 0;
        var calculate_percentage_tax = 0;
        var calculate_individual_tax = 0;
        var sum_value_discount = 0;
        var sum_percentage_discount = 0;
        var total_sum_discount = 0;
        var sum_value_tax = 0;
        var sum_percentage_tax = 0;
        var refundAmount1 = 0;
        var refundAmountTotal = 0;
        var total_sum_tax = 0;

        $("[id^='cost_']").each(function() {
            var id = $(this).attr('id');
            id = id.replace("cost_", '');
            var cost = $('#cost_' + id).val();
            //console.log(price); 
            var quantity = $('#quantity_' + id).val();
            var discount = $('#discount_' + id).val();
            var discountValue1 = $('#discountValue_' + id).val();
            var discountValue2 = $('#discountValue2_' + id).val();
            var tax = $('#tax_' + id).val();
            var taxValue1 = $('#taxValue_' + id).val();
            var taxValue2 = $('#taxValue2_' + id).val();
            var taxvalue = $('#taxvalue_' + id).val();
            if (!quantity) {
                quantity = 0;
            }
            var total = cost * quantity;
            $('#amount_' + id).val(parseFloat(total));
            $('#netAmount_' + id).val(parseFloat(total));
            totalAmount += total;


            /**
             * * *************************
             * ? Lump_Sum Discount Calculation
             * * *************************
             */
            if (discountValue1 == 'va' && discountValue2 == 'Lump_sum') {
                calculate_value_discount = parseFloat(total) - parseFloat(discount);
                $('#discount' + id).val(parseFloat(discount));
                total_sum_discount = parseFloat(total_sum_discount) + parseFloat(discount);
                if (taxValue1 == 'va' && taxValue2 == 'Lump_sum') {
                    calculate_value_tax = parseFloat(calculate_value_discount) + parseFloat(tax);
                    $('#discount' + id).val(parseFloat(tax));
                    total_sum_tax = parseFloat(total_sum_tax) + parseFloat(tax);
                    $('#netAmount_' + id).val(parseFloat(calculate_value_tax));
                }
            }



            /**
             * ========================================*
             * * ***************************************
             * ? Individual Discount and Tax Calculation
             * * ***************************************
             * ========================================* 
             */
            if (discountValue1 == 'va' && discountValue2 == 'individual') {
                calculate_individual_discount = quantity * parseFloat(discount)
                calculate_value_discount = parseFloat(total) - parseFloat(calculate_individual_discount);
                $('#discount' + id).val(parseFloat(discount));
                total_sum_discount = parseFloat(total_sum_discount) + parseFloat(calculate_individual_discount);
                if (taxValue1 == 'va' && taxValue2 == 'individual') {
                    calculate_individual_tax = quantity * parseFloat(tax);
                    //console.log(calculate_individual_tax);
                    calculate_value_tax = parseFloat(calculate_value_discount) + parseFloat(calculate_individual_tax);
                    //console.log(calculate_value_tax);
                    $('#discount' + id).val(parseFloat(tax));
                    total_sum_tax = parseFloat(total_sum_tax) + parseFloat(calculate_individual_tax);
                    $('#netAmount_' + id).val(parseFloat(calculate_value_tax));
                }
            }




            /**
             * * *************************
             * ! Lump_Sum Tax Calculation
             * * *************************
             */
            if (discountValue1 == '%' && discountValue2 == 'Lump_sum') {
                calculate_percentage_discount = (total - (total * discount / 100));
                sum_percentage_discount = (total * discount / 100);
                $('#discount' + id).val(parseFloat(sum_percentage_discount));
                total_sum_discount += sum_percentage_discount;
                if (taxValue1 == '%' && taxValue2 == 'Lump_sum') {
                    calculate_percentage_tax = (calculate_percentage_discount + (total * tax / 100));
                    sum_percentage_tax = (total * tax / 100);
                    $('#discount' + id).val(parseFloat(sum_percentage_tax));
                    total_sum_tax += sum_percentage_tax;
                    $('#netAmount_' + id).val(parseFloat(calculate_percentage_tax));
                }
            }
            if (discountValue1 == 'va' && taxValue1 == '%') {
                calculate_value_discount = parseFloat(total) - parseFloat(discount);
                calculate_percentage_tax = (calculate_value_discount + (total * tax / 100));
                sum_percentage_tax = (total * tax / 100);
                $('#discount' + id).val(parseFloat(sum_percentage_tax));
                total_sum_tax += sum_percentage_tax;
                $('#netAmount_' + id).val(parseFloat(calculate_percentage_tax));
            }
            if (discountValue1 == '%' && taxValue1 == 'va') {
                calculate_percentage_discount = (total - (total * discount / 100));
                calculate_value_tax = parseFloat(calculate_percentage_discount) + parseFloat(tax);
                $('#discount' + id).val(parseFloat(tax));
                total_sum_tax = parseFloat(total_sum_tax) + parseFloat(tax);
                $('#netAmount_' + id).val(parseFloat(calculate_value_tax));
            }
        });


        $('#subTotal').val(parseFloat(totalAmount));
        var taxRate = $("#taxRate").val();
        var subTotal = $('#subTotal').val();
        var netAmount = $("#netAmount_1").val();
        $('#totaDiscountAfter').val(parseFloat(total_sum_discount));
        $('#totalTax').val(parseFloat(total_sum_tax));
        var sumtotaldiscount = $("#totaDiscountAfter").val();
        var sumtotaltax = $("#totalTax").val();
        var grandtotal = 0;
        grandtotal = parseFloat(sumtotaltax) + (parseFloat(subTotal) - parseFloat(sumtotaldiscount));
        $('#totalAftertax').val(parseFloat(grandtotal));

        // var amountPaid = $('#amountPaid').val();
        // var totalAftertax = $('#totalAftertax').val();
        // if (amountPaid > totalAftertax) {
        // 	totalAftertax = -(totalAftertax - amountPaid);
        // 	$('#balanced').val(totalAftertax)
        // 	$('#amountDue').val(0)
        // } else {
        // 	totalAftertax = -(totalAftertax - amountPaid);
        // 	$('#amountDue').val(totalAftertax);
        // 	$('#balanced').val(0)
        // }
    }


    /**
     * ===========================*
     * ? **************************
     * ! ********Sidebar***********  
     * ? **************************
     * ===========================*
     */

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


    /**
     * =============================================*
     * ? *******************************************
     * ! *********Get Data From Database***********  
     * ? *******************************************
     * =============================================*
     */


    function val(str) {
        var count = $(".itemRow").length;
        if (str.length == 0) {
            document.getElementsById("categoryId_" + count + "").value = "";
            return;
        } else {
            var xmlhttp = new XMLHttpRequest();
            xmlhttp.onreadystatechange = function() {

                if (this.readyState == 4 &&
                    this.status == 200) {

                    var myObj1 = (xmlhttp.responseText);

                    document.getElementById("categoryId_" + count + "").value = (myObj1);
                }
            };

            // xhttp.open("GET", "filename", true);
            xmlhttp.open("GET", "action.php?itemId_1=" + str, true);

            // Sends the request to the server
            xmlhttp.send();
        }
    }
</script>