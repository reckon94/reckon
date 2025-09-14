<?php

include "action.php";

if ($_POST["type"] == "") {
    $sql = "SELECT * FROM expenses_category_list where is_deleted = 0 AND BusniessId =" . $_SESSION['User'];

    $query = mysqli_query($obj->conn, $sql) or die("Query Unsuccessful.");

    $str = "";
    while ($row = mysqli_fetch_assoc($query)) {
        $str .= "<option value='{$row['c_id']}'>{$row['Category']}</option>";
    }
    echo $str;
} else if ($_POST["type"] == "CategoryData") {

    $sql = "SELECT * FROM expenses_subcategory_list WHERE is_deleted = 0 AND c_id = {$_POST['id']}";

    $query = mysqli_query($obj->conn, $sql) or die("Query Unsuccessful.");
    $str = "";
    while ($row = mysqli_fetch_assoc($query)) {
        $str .= "<option value='{$row['s_id']}'>{$row['subCategory']}</option>";
    }
    echo $str;
} else if($_POST["type"] == "Category"){
    $sql = "SELECT * FROM expenses_subcategory_list WHERE is_deleted = 0 AND c_id = {$_POST['id']}";

    $query = mysqli_query($obj->conn, $sql) or die("Query Unsuccessful.");
    $str = "";
    while ($row = mysqli_fetch_assoc($query)) {
        $str .= "<option value='{$row['s_id']}'>{$row['subCategory']}</option>";
    }
    echo $str;
}

// if ($_POST["type"] == "") {
//     $sql = "SELECT * FROM expenses_category_list where BusniessId =" . $_SESSION['User'];

//     $query = mysqli_query($obj->conn, $sql) or die("Query Unsuccessful.");

//     $str = "";
//     while ($row = mysqli_fetch_assoc($query)) {
//         $str .= "<option value='{$row['c_id']}'>{$row['Category']}</option>";
//     }
//     echo $str;
// } else if ($_POST["type"] == "CategoryDataFor") {

//     $sql = "SELECT * FROM expenses_subcategory_list WHERE c_id = {$_POST['id']}";

//     $query = mysqli_query($obj->conn, $sql) or die("Query Unsuccessful.");
//     $str = "";
//     while ($row = mysqli_fetch_assoc($query)) {
//         $str .= "<option value='{$row['s_id']}'>{$row['subCategory']}</option>";
//     }
//     echo $str;
// }
?>