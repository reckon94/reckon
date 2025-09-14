<?php 
include "action.php";

    if(!isset($_GET['id'])){
        echo "<script> alert('Undefined Schedule ID.'); location.replace('./') </script>";
        $obj->conn->close();
        exit;
    }

    //$delete = $obj->conn->query("DELETE FROM `appointment` where id = '{$_GET['id']}' AND BusniessId = '{$_SESSION['User']}'");
    $update = $obj->conn->query("UPDATE `appointment` SET is_deleted = 1 where id = '{$_GET['id']}' AND BusniessId = '{$_SESSION['User']}'");
   // UPDATE " . $table . " SET " . $sql . " WHERE " . $condition . " AND BusniessId = " . $_SESSION['User'];

    if($update){
        header("location:scheduling.php?appointmentDeleted");
        echo "<script> alert('Event has deleted successfully.'); </script>";
    }else{
        echo "<pre>";
        echo "An Error occured.<br>";
        echo "Error: ".$obj->conn->error."<br>";
        echo "SQL: ".$sql."<br>";
        echo "</pre>";
    }
    
    $conn->close();
?>