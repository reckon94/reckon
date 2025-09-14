<script type="text/javascript">
    /** 
==============================================
* ? Add More Rows to DataTable
==============================================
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
            htmlRows += '<td style="display: none;"><input type="text" name="itmeNo[]" value="' + count + '" id="itemCode_' + count + '" class="form-control" autocomplete="off"></td>';
            htmlRows += '<td><input type="text" name="itemName[]" id="itemName_' + count + '" class="form-control itemName" autocomplete="off" required></td>';
            htmlRows += '<td><select name="itemCategory[]" class="select_' + count + ' form-control" id="itemCategory_' + count + '" required><option readonly selected disabled>Select</option> <?php $whereCategory = array("is_deleted" =>  '0');
                                                                                                                                                                                                    $myRow = $obj->select_record_where("category", $whereCategory);
                                                                                                                                                                                                    foreach ($myRow as $rowCat) { ?><option value="<?php echo $rowCat["category_name"]; ?>"><?php echo $rowCat["category_name"]; ?></option><?php } ?></select></td>';
            htmlRows += '<td><select name="itemSupplier[]" class="select_' + count + ' form-control" id="itemSupplier_' + count + '" required><option readonly selected disabled>Select</option><?php $whereSupplier = array("is_deleted" =>  '0');
                                                                                                                                                                                                $myRowSup = $obj->select_record_where("supplier", $whereSupplier);
                                                                                                                                                                                                foreach ($myRowSup as $rowSup) { ?><option value="<?php echo $rowSup["supplier_name"]; ?>"><?php echo $rowSup["supplier_name"]; ?></option><?php } ?></select></td>';
            htmlRows += '<td><select name="itemManufacturer[]" class="select_' + count + ' form-control" id="itemManufacturer_' + count + '" required><option readonly selected disabled>Select</option><?php $whereManufacturer = array("is_deleted" =>  '0');
                                                                                                                                                                                                        $myRowManu = $obj->select_record_where("manufacturer", $whereManufacturer);
                                                                                                                                                                                                        foreach ($myRowManu as $rowManu) { ?> <option value="<?php echo $rowManu["manufacturer_name"]; ?>"><?php echo $rowManu["manufacturer_name"]; ?></option> <?php } ?></select></td>';
            htmlRows += '<td><select onchange="addCol(this);" name="itemType[]" class="select_' + count + ' form-control" id="itemType_' + count + '" required><option readonly selected disabled>Select</option><option value="Inventory">Inventory</option><option value="Asset">Asset</option></select></td>';
            htmlRows += '<td style="display:none;" class="showAssets_' + count + '"><select name="itemTypeColumn1[]" class="select form-control" id="itemTypeColumn1_' + count + '" style="display:none;"><option readonly selected disabled>Select</option><option value="RMB 50">RMB 50</option><option value="RMB 100">RMB 100</option><option value="RMB 150">RMB 150</option><option value="RMB 200">RMB 200</option></select></td>';
            htmlRows += '<td style="display:none;" class="showInventory_' + count + '"><input type="text" name="itemTypeColumn1[]" style="display:none;" class="form-control" id="itemTypeColumn2_' + count + '" readonly></td>';
            htmlRows += '<td><input type="number" name="itemPrice[]" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" value="0" id="itemPrice_' + count + '" class="form-control" autocomplete="off" required></td>';
            // htmlRows += '<td><input type="date" name="itemOpeningInv[]" style="height:35px;" class="form-control mt-2" value="" id="itemOpeningInv_' + count + '"></td>';
            htmlRows += '<td><input type="number" name="itemReorderLevel[]" min="0" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" value="0" id="itemReorderLevel_' + count + '" class="form-control" autocomplete="off"></td>';
            htmlRows += '<td class="text-center"><label for="itemImage_' + count + '" style="display: inline-block; color:#fff; padding:6px 9px;" class="bg-primary mt-1">Choose file</label><input type="file" name="itemImage[]" id="itemImage_' + count + '" hidden required></td>';
            htmlRows += '</tr>';
            $('#inventoryItem').append(htmlRows);
            console.log(count);
            //Select2
            $('.select_' + count + '').select2();
        });

        $(document).on('click', '#removeRows', function() {
            $(".itemRow:checked").each(function() {
                $(this).closest('tr').remove();
                count = count - 1;
            });
        });

    });

    //Select2 Dropdown 
    $(document).ready(function() {
        $(".select").select2();
    });



    /**
     ==============================================
     * ? Add Column Next to Type
     ==============================================
     */

    function addCol(val) {
        let count = $(".itemRow").length;
        if (val.value == 'Asset') {
            $('.show').show();
            $('.showAssets_' + count + '').show();
            $('.showInventory_' + count + '').hide();
            $('#itemTypeColumn1_' + count + '').show();
            //$('#itemTypeColumn2_' + count + '').hide();

        }
        if (val.value == 'Inventory') {
            $('.show').show();
            $('.showInventory_' + count + '').show();
            $('.showAssets_' + count + '').hide();
            //$('#itemTypeColumn1_' + count + '').hide();
            $('#itemTypeColumn2_' + count + '').show();
        }
    }



    /**
     ==============================================
     * ! SideBar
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
</script>