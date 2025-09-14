<?php
include "action.php";
//echo $_REQUEST['categoryid_1'];
// $id = $_GET['id'];
// $query = mysql_query("select category_name from product_categories where Line_Code='$id'");
// $retval="";
// while($data = mysql_fetch_assoc($query)){
//    $retval=$retval."<option value='".$data['category_name']."'>".$data['category_name']."</option>";
// }
// if (isset($_GET['id'])) {
//     //$retval = "";
//     $c_id = $_GET['id'];
//     $sql = "SELECT subCategory FROM expenses_subcategory_list WHERE c_id = '$c_id' AND BusniessId =" . $_SESSION['User'];

//     //$arr = array();
//     $query = mysqli_query($obj->conn, $sql);

//     while ($row = mysqli_fetch_assoc($query)) {
//         $arr[] = $row["subCategory"];
//     }
//         $myJSON = json_encode($arr);
//         echo $myJSON;
// }

if (isset($_REQUEST['categoryid_1'])) {

    $c_id = $_REQUEST['categoryid_1'];
    if ($c_id !== "") {


        // Get corresponding first name and
        // last name for that user id	
        $sql = "SELECT subCategory FROM expenses_subcategory_list WHERE c_id ='$c_id' AND BusniessId =" . $_SESSION['User'];

        //$arr = array();
        $query = mysqli_query($obj->conn, $sql);
        //$row = mysqli_fetch_array($query);
        // Get the ServiceName


        // Get the Price
        //$first_name = $row["subCategory"];
        while ($row = mysqli_fetch_assoc($query)) {
            echo $arr[] = $row["subCategory"];
        }
    }
    //$result = array($arr);

    // Store it in a array


    // Send in JSON encoded form
    $myJSON = json_encode($arr);
    echo $myJSON;
}
// if ($_POST["type"] == "") {
//     $sql = "SELECT * FROM expenses_category_list where BusniessId =" . $_SESSION['User'];

//     $query = mysqli_query($obj->conn, $sql) or die("Query Unsuccessful.");

//     $str = "";
//     while ($row = mysqli_fetch_assoc($query)) {
//         $str .= "<option value='{$row['c_id']}'>{$row['Category']}</option>";
//     }
//     echo $str;
// } 
// if ($_POST["type"] == "Category") {

//     $sql = "SELECT * FROM expenses_subcategory_list WHERE c_id = {$_POST['id']}";

//     $query = mysqli_query($obj->conn, $sql) or die("Query Unsuccessful.");
//     $str = "";
//     while ($row = mysqli_fetch_assoc($query)) {
//         $str .= "<option value='{$row['s_id']}'>{$row['subCategory']}</option>";
//     }
//     echo $str;
// }