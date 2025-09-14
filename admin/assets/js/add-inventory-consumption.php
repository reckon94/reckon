<script type="text/javascript">
    /**
 ==============================================
 * * Add More Rows to DataTable
 ==============================================
 */


    $(document).ready(function() {
        $(".select").select2();
    });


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


    /**
     ==============================================
     * ! Sidebar
     ==============================================
     */

    let sidebar = document.querySelector(".sidebar");
    let closeBtn = document.querySelector("#btn");
    let searchBtn = document.querySelector(".bx-search");

    closeBtn.addEventListener("click", () => {
        sidebar.classList.toggle("open");
        menuBtnChange(); //calling the function(optional)
    });

    searchBtn.addEventListener("click", () => { // Sidebar open when you click on the search icon
        sidebar.classList.toggle("open");
        menuBtnChange(); //calling the function(optional)
    });

    // following are the code to change sidebar button(optional)
    function menuBtnChange() {
        if (sidebar.classList.contains("open")) {
            closeBtn.classList.replace("bx-menu", "bx-menu-alt-right"); //replacing the icons class
        } else {
            closeBtn.classList.replace("bx-menu-alt-right", "bx-menu"); //replacing the icons class
        }
    }

    /**
     * =============================================*
     * ? *******************************************
     * ! *********Get Data From Database***********  
     * ? *******************************************
     * =============================================*
     */


    function getVal(str) {
        var count = $(".itemRow").length;
        if (str.length == 0) {
            document.getElementById("itemBatch_" + count + "").value = "";
            return;
        } else {
            var xmlhttp = new XMLHttpRequest();
            xmlhttp.onreadystatechange = function() {

                if (this.readyState == 4 &&
                    this.status == 200) {

                    var myObj1 = (xmlhttp.responseText);

                    console.log(myObj1);

                    document.getElementById("itemBatch_" + count + "").value = (myObj1[0]);
                }
            };

            // xhttp.open("GET", "filename", true);
            xmlhttp.open("GET", "action.php?itemConsumption_1=" + str, true);

            // Sends the request to the server
            xmlhttp.send();
        }
    }
</script>