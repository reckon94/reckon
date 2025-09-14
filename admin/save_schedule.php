<?php
include "action.php";


if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    echo "<script> alert('Error: No data to save.'); location.replace('./') </script>";
    $obj->conn->close();
    exit;
}

extract($_POST);
$allday = isset($allday);

if (empty($id)) {
    //$sql = "INSERT INTO `schedule_list` (`customers`,`title`,`description`,`start_datetime`,`end_datetime`) VALUES ('$appointment_customer_id','$title','$description','$start_datetime','$end_datetime')";
    $sql = "SELECT *from add_customers WHERE CustomerID = '$appointment_customer_id' and BusniessId = '" . $_SESSION['User'] . "'";
    $query = mysqli_query($obj->conn, $sql);
    while ($row = mysqli_fetch_array($query)) {
        $sql2 = "SELECT *from pricing_list WHERE ServiceName = '$appointment_service_name' and BusniessId = '" . $_SESSION['User'] . "'";
        $query2 = mysqli_query($obj->conn, $sql2);
        while ($row2 = mysqli_fetch_array($query2)) {
            $appointmentId = "SELECT MAX(id) AS max_appointment_id FROM appointment WHERE BusniessId = $_SESSION[User] ";
            $updateAppointmentId = '';
            $query = mysqli_query($obj->conn, $appointmentId);
            while ($row3 = mysqli_fetch_array($query)) {
                $updateAppointmentId = $row3['max_appointment_id'];
            }
            $updateAppointmentId = $updateAppointmentId + 1;
            $data = "INSERT INTO `appointment` (`id`,`start_date`,`end_date`,`appointment_date`,`appointment_customer_id`,`appointment_customerid_name`,`appointment_customer_name`,`appointment_specialist_name`,`appointment_service_id`,`appointment_service_name`,`appointment_comment`,`BusniessId`) VALUES ('$updateAppointmentId','$start_datetime','$end_datetime','$appointment_date','$appointment_customer_id','" . $row['CustomerName'] . "','$appointment_customer_name','$appointment_specialist_name','" . $row2['ID'] . "','" . $row2['ServiceName'] . "','$appointment_comment','$_SESSION[User]')";
            if ($obj->conn->query($data) == TRUE) {
                header("Location:scheduling.php");
            } else {
                echo $obj->conn->error;
                $obj->conn->close();
            }
        }
    }
} else {
    $updatesql = "SELECT *from add_customers WHERE CustomerID = '$appointment_customer_id' and BusniessId = '" . $_SESSION['User'] . "'";
    $query = mysqli_query($obj->conn, $updatesql);
    while ($row = mysqli_fetch_array($query)) {
        $sql2 = "SELECT *from pricing_list WHERE ServiceName = '$appointment_service_name' and BusniessId = '" . $_SESSION['User'] . "'";
        $query2 = mysqli_query($obj->conn, $sql2);
        while ($row2 = mysqli_fetch_array($query2)) {
        $sql = "UPDATE `appointment` set `start_date` = '{$start_datetime}', `end_date` = '{$end_datetime}', `appointment_date` = '{$appointment_date}' ,`appointment_customer_id` = '{$appointment_customer_id}', `appointment_customerid_name` = '" . $row['CustomerName'] . "' ,`appointment_customer_name` = '{$appointment_customer_name}', `appointment_specialist_name` = '{$appointment_specialist_name}', `appointment_service_id` = '" . $row2['ID'] . "',`appointment_service_name` =  '" . $row2['ServiceName'] . "', `appointment_comment` = '{$appointment_comment}', `BusniessId` = '{$_SESSION['User']}' where `id` = '{$id}' AND BusniessID = '{$_SESSION['User']}'";
        if ($obj->conn->query($sql) == TRUE) {
            header("Location:scheduling.php");
        } else {
            echo $obj->conn->error;
        }
    }
}
}


//$save = $obj->conn->query($sql);
//$datasave = $obj->conn->query($data);

// if ($datasave) {
//     echo "<script> alert('Schedule Successfully Saved.'); location.replace('./scheduling.php') </script>";
// } else {
//     echo "<pre>";
//     echo "An Error occured.<br>";
//     echo "Error: " . $conn->error . "<br>";
//     echo "SQL: " . $data . "<br>";
//     echo "</pre>";
// }

// $conn->close();
