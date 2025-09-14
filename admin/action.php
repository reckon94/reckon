<?php

include "db.php";
session_start();
$BName = "";
$bCode = "";
$email = "";
$_SESSION['success'] = "";

class dataOperation extends Database
{


    public function loginCheck()
    {
        //$id = $_GET["BusniessId"];
        $email = $_POST["email"];
        $password = $_POST["password"];
        $sql = "SELECT ID,BusniessId,Email,Password,Role FROM add_user WHERE Email = '$email' and Password = '$password'";
        $query = mysqli_query($this->conn, $sql);
        while ($row = mysqli_fetch_array($query)) {
            $username = $row['Email'];
            $userpassword = $row['Password'];
            $_SESSION['User'] = $row['BusniessId'];
            $_SESSION['UserId'] = $row["ID"];
            $_SESSION['UserRole'] = $row['Role'];
            $_SESSION['Useremail'] = $row["Email"];
            $_SESSION['success'] = "You have logged in!";
        }
        if ($email == $username && $password == $userpassword) {
            header("Location: index.php");
        } else {
            header("Location:../login.php?wrong_input");
        }
    }


    public function checkPermission($permissionName, $permissionDesc)
    {

        $sql = "SELECT permission_name, permission_desc FROM roles_has_permission WHERE permission_name = '$permissionName' AND permission_desc = '$permissionDesc' AND user_id =  " . $_SESSION['UserId'] . " AND BusniessId = " . $_SESSION['User'] . "";
        $query = mysqli_query($this->conn, $sql);
        while ($row = mysqli_fetch_array($query)) {
            if ($permissionName == $row["permission_name"] && $permissionDesc == $row["permission_desc"]) {
                return true;
            }
        }
    }
    public function checkLoggedIn()
    {
        if (!$_SESSION['UserId']) {
            header("Location:../login.php");
        }

        if (!$_SESSION['User']) {
            header('location: ../login.php');
        }

        if (!$_SESSION['UserId']) {
            header('location: ../login.php');
        }

        if (!$_SESSION['UserRole']) {
            header('location: ../login.php');
        }

        if ($_SESSION['success']) {
            header('location: ../login.php');
        }
    }

    public function fetch_record_all($table)
    {

        $sql = "SELECT * FROM " . $table . "";
        $arr = array();
        $query = mysqli_query($this->conn, $sql);
        while ($row = mysqli_fetch_assoc($query)) {
            $arr[] = $row;
        }
        return $arr;
    }

    public function fetch_record_all_condition($table, $condition)
    {

        $sql = "SELECT * FROM " . $table . " WHERE  'ticket_date' =" . $condition . "";
        $arr = array();
        $query = mysqli_query($this->conn, $sql);
        while ($row = mysqli_fetch_assoc($query)) {
            $arr[] = $row;
        }
        return $arr;
    }

    public function fetch_record_super_admin($table)
    {

        $sql = "SELECT * FROM " . $table . " WHERE Role IN('Admin','Super Admin')";
        $arr = array();
        $query = mysqli_query($this->conn, $sql);
        while ($row = mysqli_fetch_assoc($query)) {
            $arr[] = $row;
        }
        return $arr;
    }

    public function fetch_record_c($table)
    {

        $sql = "SELECT * FROM " . $table . " WHERE BusniessId =" . $_SESSION['User'];
        $arr = array();
        $query = mysqli_query($this->conn, $sql);
        while ($row = mysqli_fetch_assoc($query)) {
            $arr[] = $row;
        }
        return $arr;
    }

    public function fetch_record_b($table)
    {

        $sql = "SELECT * FROM " . $table . "";
        $arr = array();
        $query = mysqli_query($this->conn, $sql);
        while ($row = mysqli_fetch_assoc($query)) {
            $arr[] = $row;
        }
        return $arr;
    }

    public function fetch_record($table)
    {

        $sql = "SELECT *FROM " . $table . "
            WHERE  Role = 'Receptionlist' and Busniessid =" . $_SESSION['User'];
        $arr = array();
        $query = mysqli_query($this->conn, $sql);
        while ($row = mysqli_fetch_assoc($query)) {
            $arr[] = $row;
        }
        return $arr;
    }

    // public function fetch_record1($table)
    // {

    //     //$sql = "SELECT * FROM ".$table." WHERE Busniessid =" .$_SESSION['User'];
    //     $sql = "SELECT *FROM " . $table . "
    //         WHERE  Role = 'Speciallist' and Busniessid =" . $_SESSION['User'];
    //     $arr = array();
    //     $query = mysqli_query($this->conn, $sql);
    //     while ($row = mysqli_fetch_assoc($query)) {
    //         $arr[] = $row;
    //     }
    //     return $arr;
    // }

    // public function fetch_record2($table)
    // {

    //     $sql = "SELECT *FROM " . $table . "
    //         WHERE  Role = 'Receptionlist' and Busniessid =" . $_SESSION['User'];
    //     $arr = array();
    //     $query = mysqli_query($this->conn, $sql);
    //     while ($row = mysqli_fetch_assoc($query)) {
    //         $arr[] = $row;
    //     }
    //     return $arr;
    // }

    // public function fetch_record3($table)
    // {

    //     $sql = "SELECT *FROM " . $table . "
    //         WHERE  Role = 'Accountant' and Busniessid =" . $_SESSION['User'];
    //     $arr = array();
    //     $query = mysqli_query($this->conn, $sql);
    //     while ($row = mysqli_fetch_assoc($query)) {
    //         $arr[] = $row;
    //     }
    //     return $arr;
    // }

    // public function fetch_record4($table)
    // {

    //     $sql = "SELECT *FROM " . $table . "
    //         WHERE  Role = 'Admin' and Busniessid =" . $_SESSION['User'];
    //     $arr = array();
    //     $query = mysqli_query($this->conn, $sql);
    //     while ($row = mysqli_fetch_assoc($query)) {
    //         $arr[] = $row;
    //     }
    //     return $arr;
    // }

    // public function fetch_specialuser_record($table)
    // {
    //     $sql = "SELECT *FROM " . $table . "
    //         WHERE  SpecialistUser = 'Tickets' and Busniessid =" . $_SESSION['User'];
    //     $arr = array();
    //     $query = mysqli_query($this->conn, $sql);
    //     while ($row = mysqli_fetch_assoc($query)) {
    //         $arr[] = $row;
    //     }
    //     return $arr;
    // }

    // public function fetch_specialist_record_2($table)
    // {
    //     $sql = "SELECT *FROM " . $table . "
    //         WHERE  SpecialistUser = 'Appointment' and Busniessid =" . $_SESSION['User'];
    //     $arr = array();
    //     $query = mysqli_query($this->conn, $sql);
    //     while ($row = mysqli_fetch_assoc($query)) {
    //         $arr[] = $row;
    //     }
    //     return $arr;
    // }

    public function fetch_serviceItem_record($table)
    {

        $sql = "SELECT *FROM " . $table . "
            WHERE  invoice_id =" . $_SESSION['invoiceId'];
        $arr = array();
        $query = mysqli_query($this->conn, $sql);
        while ($row = mysqli_fetch_assoc($query)) {
            $arr[] = $row;
        }
        return $arr;
    }

    public function fetch_trail_record($table)
    {

        $sql = "SELECT * FROM request_a_demo";
        $arr = array();
        $query = mysqli_query($this->conn, $sql);
        while ($row = mysqli_fetch_assoc($query)) {
            $arr[] = $row;
        }
        return $arr;
    }


    public function count_customers_ageBetween($table)
    {
        $sql = "SELECT count(BusniessId) FROM " . $table . "
            WHERE Age IN('1', '15') AND is_deleted = 0 AND Busniessid =" . $_SESSION['User'];
        $query = mysqli_query($this->conn, $sql);
        while ($row = mysqli_fetch_array($query)) {
            return $row['count(BusniessId)'];
        }
    }


    public function count_customers_ageBetween1($table)
    {
        $sql = "SELECT count(BusniessId) FROM " . $table . "
            WHERE Age Between 16 AND 30 AND is_deleted = 0 AND Busniessid =" . $_SESSION['User'];
        $query = mysqli_query($this->conn, $sql);
        while ($row = mysqli_fetch_array($query)) {
            return $row['count(BusniessId)'];
        }
    }

    public function count_customers_ageBetween2($table)
    {
        $sql = "SELECT count(BusniessId) FROM " . $table . "
            WHERE Age Between 31 AND 45 AND is_deleted = 0 AND Busniessid =" . $_SESSION['User'];
        $query = mysqli_query($this->conn, $sql);
        while ($row = mysqli_fetch_array($query)) {
            return $row['count(BusniessId)'];
        }
    }

    public function count_record_all($table)
    {

        $sql = "SELECT count(*) FROM " . $table . "";
        $query = mysqli_query($this->conn, $sql);
        while ($row = mysqli_fetch_array($query)) {
            return $row['count(*)'];
        }
    }

    public function count_invoiceTotal($table)
    {
        $sql = "SELECT sum(service_total_after_tax) FROM " . $table . "
            WHERE Busniessid =" . $_SESSION['User'];
        $query = mysqli_query($this->conn, $sql);
        while ($row = mysqli_fetch_array($query)) {
            return $row['sum(service_total_after_tax)'];
        }
    }

    public function count_invoiceTotalToday($table)
    {
        $sql = "SELECT sum(service_total_after_tax) FROM " . $table . "
            WHERE DATE(service_date) = CURDATE() AND Busniessid =" . $_SESSION['User'];
        $query = mysqli_query($this->conn, $sql);
        while ($row = mysqli_fetch_array($query)) {
            return $row['sum(service_total_after_tax)'];
        }
    }

    public function count_expensesTotal($table)
    {

        $sql = "SELECT sum(expenses_amount) FROM " . $table . "
            WHERE Busniessid =" . $_SESSION['User'];
        $query = mysqli_query($this->conn, $sql);
        while ($row = mysqli_fetch_array($query)) {
            return $row['sum(expenses_amount)'];
        }
    }

    public function count_expensesTotalToday($table)
    {

        $sql = "SELECT sum(expenses_amount) FROM " . $table . "
            WHERE  DATE(expenses_dateTime) = CURDATE() AND Busniessid =" . $_SESSION['User'];
        $query = mysqli_query($this->conn, $sql);
        while ($row = mysqli_fetch_array($query)) {
            return $row['sum(expenses_amount)'];
        }
    }

    public function count_receiveableTotal($table)
    {

        $sql = "SELECT sum(service_total_amount_due) FROM " . $table . "
            WHERE Busniessid =" . $_SESSION['User'];
        $query = mysqli_query($this->conn, $sql);
        while ($row = mysqli_fetch_array($query)) {
            return $row['sum(service_total_amount_due)'];
        }
    }


    public function count_totalDiscount($table)
    {
        $sql = "SELECT sum(service_total_discount) FROM " . $table . "
            WHERE Busniessid =" . $_SESSION['User'];
        $query = mysqli_query($this->conn, $sql);
        while ($row = mysqli_fetch_array($query)) {
            return $row['sum(service_total_discount)'];
        }
    }

    public function count_totalTax($table)
    {
        $sql = "SELECT sum(service_total_tax) FROM " . $table . "
            WHERE Busniessid =" . $_SESSION['User'];
        $query = mysqli_query($this->conn, $sql);
        while ($row = mysqli_fetch_array($query)) {
            return $row['sum(service_total_tax)'];
        }
    }

    public function count_record($table, $where)
    {
        $sql = "";
        $condition = "";
        foreach ($where as $key => $value) {
            $condition .= $key . "='" . $value . "'";
            $sql .= "SELECT count(*) FROM " . $table . " WHERE  " . $condition . " AND ticket_date = '" . date('Y-m-d') . "' AND BusniessId = " . $_SESSION['User'];
            $query = mysqli_query($this->conn, $sql);
            $row = mysqli_fetch_array($query);
            return $row['count(*)'];
        }
    }

    public function count_record_for_all($table, $where)
    {
        $sql = "";
        $condition = "";
        foreach ($where as $key => $value) {
            $condition .= $key . "='" . $value . "'";
            $sql .= "SELECT count(*) FROM " . $table . " WHERE  " . $condition . " AND BusniessId = " . $_SESSION['User'];
            $query = mysqli_query($this->conn, $sql);
            $row = mysqli_fetch_array($query);
            return $row['count(*)'];
        }
    }


    public function sum_record_for_all($table, $where)
    {
        $sql = "";
        $condition = "";
        foreach ($where as $key => $value) {
            $condition .= $key . "='" . $value . "'";
            $sql .= "SELECT sum(*) FROM " . $table . " WHERE  " . $condition . " AND BusniessId = " . $_SESSION['User'];
            $query = mysqli_query($this->conn, $sql);
            $row = mysqli_fetch_array($query);
            return $row['sum(*)'];
        }
    }

    public function count_record_for_all_2($table, $where, $where1)
    {
        $sql = "";
        $condition = "";
        $condition1 = "";
        foreach ($where as $key => $value) {
            $condition .= $key . "='" . $value . "'";
            foreach ($where1 as $key => $value) {
                $condition1 .= $key . "='" . $value . "'";
                $sql .= "SELECT count(*) FROM " . $table . " WHERE  " . $condition . " AND  " . $condition1 . " AND BusniessId = " . $_SESSION['User'];
                $query = mysqli_query($this->conn, $sql);
                $row = mysqli_fetch_array($query);
                return $row['count(*)'];
            }
        }
    }


    public function select_record($table, $where)
    {
        $sql = "";
        $condition = "";
        foreach ($where as $key => $value) {
            $condition .= $key . "='" . $value . "'";
            $sql .= "SELECT * FROM " . $table . " WHERE  " . $condition . "";
            $query = mysqli_query($this->conn, $sql);
            $row = mysqli_fetch_array($query);
            return $row;
        }
    }

    public function select_single_record_where($table, $where)
    {

        $sql = "";
        $condition = "";
        foreach ($where as $key => $value) {
            $condition .= $key . "='" . $value . "'";
            $sql .= "SELECT * FROM " . $table . " WHERE  " . $condition . " AND BusniessId =" . $_SESSION['User'];
            $query = mysqli_query($this->conn, $sql);
            $row = mysqli_fetch_array($query);
            return $row;
        }
    }

    public function select_record_where($table, $where)
    {

        $sql = "";
        $condition = "";
        $arr = array();
        foreach ($where as $key => $value) {
            $condition .= $key . "='" . $value . "'";
            $sql .= "SELECT * FROM " . $table . " WHERE  " . $condition . " AND BusniessId =" . $_SESSION['User'];
            $query = mysqli_query($this->conn, $sql);
            while ($row = mysqli_fetch_assoc($query)) {
                $arr[] = $row;
            }
            return $arr;
        }
    }


    public function select_user_record_where($table, $where)
    {

        $sql = "";
        $condition = "";
        $arr = array();
        foreach ($where as $key => $value) {
            $condition .= $key . "='" . $value . "'";
            $sql .= "SELECT * FROM " . $table . " WHERE  " . $condition . " AND is_deleted = '0' AND BusniessId =" . $_SESSION['User'];
            $query = mysqli_query($this->conn, $sql);
            while ($row = mysqli_fetch_assoc($query)) {
                $arr[] = $row;
            }
            return $arr;
        }
    }


    public function select_record_where_more($table, $where, $where1)
    {

        $sql = "";
        $condition = "";
        $condition1 = "";
        $arr = array();
        foreach ($where as $key => $value) {
            $condition .= $key . "='" . $value . "'";
            foreach ($where1 as $key => $value) {
                $condition1 .= $key . "='" . $value . "'";
                $sql .= "SELECT * FROM " . $table . " WHERE  " . $condition . " AND " . $condition1 . " AND BusniessId =" . $_SESSION['User'];
                $query = mysqli_query($this->conn, $sql);
                while ($row = mysqli_fetch_assoc($query)) {
                    $arr[] = $row;
                }
                return $arr;
            }
        }
    }

    public function sum_record_where($table, $sum, $where)
    {
        $sql = "";
        $condition = "";
        $arr = array();
        foreach ($where as $key => $value) {
            $condition .= $key . "='" . $value . "'";
            $sql .= "SELECT consumption_item,sum(" . $sum . ") as total_quantity_con from " . $table . " where " . $condition . " AND  BusniessId = " . $_SESSION['User'] . " GROUP by consumption_item ORDER BY consumption_item";
            $query = mysqli_query($this->conn, $sql);
            while ($row = mysqli_fetch_assoc($query)) {
                $arr[] = $row;
            }
            return $arr;
        }
    }

    public function sum_record_where_more($table, $sum, $where, $where1)
    {

        $sql = "";
        $condition = "";
        $condition1 = "";
        $arr = array();
        foreach ($where as $key => $value) {
            $condition .= $key . "='" . $value . "'";
            foreach ($where1 as $key => $value) {
                $condition1 .= $key . "='" . $value . "'";
                $sql .= "SELECT inventory_item_name,inventory_item_name_id , sum(" . $sum . ") as total_quantity from " . $table . " where " . $condition . " AND " . $condition1 . " AND  BusniessId = " . $_SESSION['User'] . " GROUP by inventory_item_name ORDER BY inventory_item_name";
                $query = mysqli_query($this->conn, $sql);
                while ($row = mysqli_fetch_assoc($query)) {
                    $arr[] = $row;
                }
                return $arr;
            }
        }
    }


    public function select_dropdown_record_where($record, $table, $where)
    {

        $sql = "";
        $condition = "";
        $arr = array();
        foreach ($where as $key => $value) {
            $condition .= $key . "='" . $value . "'";
            $sql .= "SELECT DISTINCT " . $record . " FROM " . $table . " WHERE  " . $condition . " AND BusniessId =" . $_SESSION['User'];
            $query = mysqli_query($this->conn, $sql);
            while ($row = mysqli_fetch_assoc($query)) {
                $arr[] = $row;
            }
            return $arr;
        }
    }


    public function select_invoice_record($invoiceId)
    {
        $sqlQuery = "
			SELECT * FROM service_order 
			WHERE BusniessId = '" . $_SESSION['User'] . "' AND invoice_id = '$invoiceId'";
        $result = mysqli_query($this->conn, $sqlQuery);
        $row = mysqli_fetch_array($result);
        return $row;
    }

    public function select_invoice_item($invoiceId)
    {
        $sqlQuery = "
			SELECT * FROM invoice_service_item 
			WHERE BusniessId = '" . $_SESSION['User'] . "' AND invoice_id = '$invoiceId'";
        $arr = array();
        $query = mysqli_query($this->conn, $sqlQuery);
        while ($row = mysqli_fetch_assoc($query)) {
            $arr[] = $row;
        }
        return $arr;
    }

    public function select_invoice_payment($table, $where)
    {
        $sql = "";
        $condition = "";
        foreach ($where as $key => $value) {
            $condition .= $key . "='" . $value . "'";
            $sql .= "SELECT * FROM " . $table . " WHERE  " . $condition . " AND BusniessId = " . $_SESSION['User'];
            $query = mysqli_query($this->conn, $sql);
            $row = mysqli_fetch_array($query);
            return $row;
        }
    }

    public function select_general_setting()
    {
        $sql = "
			SELECT * FROM gereral_setting
			WHERE BusniessId = '" . $_SESSION['User'] . "'";
        $arr = array();
        $query = mysqli_query($this->conn, $sql);
        while ($row = mysqli_fetch_assoc($query)) {
            $arr[] = $row;
        }
        return $arr;
    }

    public function select_admin_record($table, $where)
    {
        $sql = "";
        $condition = "";
        foreach ($where as $key => $value) {
            $condition .= $key . "='" . $value . "'";
            $sql .= "SELECT *FROM " . $table . " WHERE  " . $condition . ";";
            $query = mysqli_query($this->conn, $sql);
            $row = mysqli_fetch_array($query);
            return $row;
        }
    }

    public function get_invoice_record($table, $where)
    {
        $sql = "";
        $condition = "";
        foreach ($where as $key => $value) {
            $condition .= $key . "='" . $value . "'";
            $sql .= "SELECT * FROM " . $table . " WHERE  " . $condition . " AND BusniessId = " . $_SESSION['User'];
            $query = mysqli_query($this->conn, $sql);
            $row = mysqli_fetch_array($query);
            return $row;
        }
    }

    public function select_appointment_record($customerid)
    {
        $sqlQuery = "
			SELECT * FROM add_customers 
			WHERE BusniessId = '" . $_SESSION['User'] . "' AND CustomerID = '$customerid'";
        $arr = array();
        $query = mysqli_query($this->conn, $sqlQuery);
        while ($row = mysqli_fetch_assoc($query)) {
            $arr[] = $row;
        }
        return $arr;
    }

    public function update_record($table, $where, $my_array)
    {
        $sql = "";
        $condition = "";
        foreach ($where as $key => $value) {
            $condition .= $key . "='" . $value . "'";
        }
        foreach ($my_array as $key => $value) {
            $sql .= $key . "='" . $value . "', ";
        }
        $sql = substr($sql, 0, -2);
        $sql = "UPDATE " . $table . " SET " . $sql . " WHERE " . $condition . " AND BusniessId = " . $_SESSION['User'];
        if (mysqli_query($this->conn, $sql)) {
            return true;
        }
    }

    public function update_busniess_record($table, $where, $my_array)
    {
        $sql = "";
        $condition = "";
        foreach ($where as $key => $value) {
            $condition .= $key . "='" . $value . "'";
        }
        foreach ($my_array as $key => $value) {
            $sql .= $key . "='" . $value . "', ";
        }
        $sql = substr($sql, 0, -2);
        $sql = "UPDATE " . $table . " SET " . $sql . " WHERE " . $condition . "";
        if (mysqli_query($this->conn, $sql)) {
            return true;
        }
    }

    public function update_record_multi($table, $where, $where1, $my_array)
    {
        $sql = "";
        $condition = "";
        foreach ($where as $key => $value) {
            $condition .= $key . "='" . $value . "'";
        }
        $condition1 = "";
        foreach ($where1 as $key => $value) {
            $condition1 .= $key . "='" . $value . "'";
        }
        foreach ($my_array as $key => $value) {
            $sql .= $key . "='" . $value . "', ";
        }
        $sql = substr($sql, 0, -2);
        $sql = "UPDATE " . $table . " SET " . $sql . " WHERE " . $condition . " AND " . $condition1 . " AND BusniessId = " . $_SESSION['User'];
        if (mysqli_query($this->conn, $sql)) {
            return true;
        }
    }


    public function delete_record($table, $where)
    {
        $sql = "";
        $condition = "";
        foreach ($where as $key => $value) {
            $condition .= $key . "='" . $value . "'";
        }
        $sql = "DELETE FROM " . $table . " WHERE " . $condition . " AND BusniessId = " . $_SESSION['User'];
        if (mysqli_query($this->conn, $sql)) {
            return true;
        }
    }
}

$obj = new dataOperation;

if (isset($_POST["add-busniess-account"])) {
    $bcode = $_POST["bcode"];
    $BName = $_POST["bname"];
    $bcode = $_POST["bcode"];
    $name = $_POST["name"];
    $phone = $_POST["phone"];
    $address = $_POST["address"];
    $cnic = $_POST["cnic"];
    $status = $_POST["status"];
    $email = $_POST["email"];
    $city = $_POST["city"];
    $type = $_POST["type"];

    $data = "insert into add_busniess_account(BusniessCode,Name,BusniessName,Phone,CNIC,Status,Address,Email,City,Type) values ('" . $bcode . "','" . $name . "','" . $BName . "','" . $phone . "','" . $cnic . "','" . $status . "','" . $address . "','" . $email . "','" . $city . "','" . $type . "')";

    if ($obj->conn->query($data) == TRUE) {
        $lastInserId = mysqli_insert_id($obj->conn);
        // echo  $lastInsert Id;
        $data1 = "insert into add_user(ID,Name,Gender,Phone,Address,CNIC,Email,Password,ConfirmPassword,Role,Busniessid) values ('1','" . $name . "','Male','" . $phone . "','" . $address . "','" . $cnic . "','" . $email . "','Admin1234','Admin1234','Admin','" . $lastInserId . "')";
        if ($obj->conn->query($data1) == TRUE) {
            $busniessRoleHasPermission = "insert into user_has_role (user_id,role_id,BusniessId) values ('1','2','" . $lastInserId . "')";
            if ($obj->conn->query($busniessRoleHasPermission) == TRUE) {
                $sqlInsertItem = "INSERT INTO roles_has_permission (user_id,role_id,permission_id,permission_name,permission_desc,BusniessId) 
                VALUES ('1','2','1','Dashboard','Read','" . $lastInserId . "');";
                $sqlInsertItem .= "INSERT INTO roles_has_permission (user_id,role_id,permission_id,permission_name,permission_desc,BusniessId) 
                VALUES ('1','2','2','User','Read','" . $lastInserId . "');";
                $sqlInsertItem .= "INSERT INTO roles_has_permission (user_id,role_id,permission_id,permission_name,permission_desc,BusniessId) 
                VALUES ('1','2','2','User','Create','" . $lastInserId . "');";
                $sqlInsertItem .= "INSERT INTO roles_has_permission (user_id,role_id,permission_id,permission_name,permission_desc,BusniessId) 
                VALUES ('1','2','2','User','Update','" . $lastInserId . "');";
                $sqlInsertItem .= "INSERT INTO roles_has_permission (user_id,role_id,permission_id,permission_name,permission_desc,BusniessId) 
                VALUES ('1','2','2','User','Delete','" . $lastInserId . "');";
                $sqlInsertItem .= "INSERT INTO roles_has_permission (user_id,role_id,permission_id,permission_name,permission_desc,BusniessId) 
                VALUES ('1','2','3','Customers','Read','" . $lastInserId . "');";
                $sqlInsertItem .= "INSERT INTO roles_has_permission (user_id,role_id,permission_id,permission_name,permission_desc,BusniessId) 
                VALUES ('1','2','3','Customers','Create','" . $lastInserId . "');";
                $sqlInsertItem .= "INSERT INTO roles_has_permission (user_id,role_id,permission_id,permission_name,permission_desc,BusniessId) 
                VALUES ('1','2','3','Customers','Update','" . $lastInserId . "');";
                $sqlInsertItem .= "INSERT INTO roles_has_permission (user_id,role_id,permission_id,permission_name,permission_desc,BusniessId) 
                VALUES ('1','2','3','Customers','Delete','" . $lastInserId . "')";
                if (mysqli_multi_query($obj->conn, $sqlInsertItem) == TRUE) {
                    header("location:busniess-account.php");
                }
            }
        } else {
            echo $obj->conn->error;
            $obj->conn->close();
        }
    } else {
        echo $obj->conn->error;
        $obj->conn->close();
    }
}

if (isset($_POST["add-busniess-trail-account"])) {
    $bcode = $_POST["bcode"];
    $BName = $_POST["bname"];
    $bcode = $_POST["bcode"];
    $name = $_POST["name"];
    $phone = $_POST["phone"];
    $address = $_POST["address"];
    $cnic = $_POST["cnic"];
    $email = $_POST["email"];
    $city = $_POST["city"];
    $type = $_POST["type"];

    $data = "insert into add_busniess_account(BusniessCode,Name,BusniessName,Phone,Address,CNIC,Email,City,Type) values ('" . $bcode . "','" . $name . "','" . $BName . "','" . $phone . "','" . $address . "','" . $cnic . "','" . $email . "','" . $city . "','" . $type . "')";

    if ($obj->conn->query($data) == TRUE) {

        $data1 = "insert into add_user(ID,Name,Gender,Phone,Address,CNIC,Email,Password,ConfirmPassword,Role,Busniessid) values ('1','" . $name . "','Male','" . $phone . "','" . $address . "','" . $cnic . "','" . $email . "','Admin1234','Admin1234','Admin','" . $bcode . "')";
        if ($obj->conn->query($data1) == TRUE) {
            //$where = array('ID' =>  $bcode);
            // $obj->delete_record("request_a_demo", $where);
            $trailBusniessRoleHasPermission = "insert into user_has_role (user_id,role_id,BusniessId) values ('1','2','" . $bcode . "')";
            if ($obj->conn->query($trailBusniessRoleHasPermission) == TRUE) {
                $sqlInsertItem = "INSERT INTO roles_has_permission (user_id,role_id,permission_id,permission_name,permission_desc,BusniessId) 
                VALUES ('1','2','1','Dashboard','Read','" . $bcode . "');";
                $sqlInsertItem .= "INSERT INTO roles_has_permission (user_id,role_id,permission_id,permission_name,permission_desc,BusniessId) 
                VALUES ('1','2','2','User','Read','" . $bcode . "');";
                $sqlInsertItem .= "INSERT INTO roles_has_permission (user_id,role_id,permission_id,permission_name,permission_desc,BusniessId) 
                VALUES ('1','2','2','User','Create','" . $bcode . "');";
                $sqlInsertItem .= "INSERT INTO roles_has_permission (user_id,role_id,permission_id,permission_name,permission_desc,BusniessId) 
                VALUES ('1','2','2','User','Update','" . $bcode . "');";
                $sqlInsertItem .= "INSERT INTO roles_has_permission (user_id,role_id,permission_id,permission_name,permission_desc,BusniessId) 
                VALUES ('1','2','2','User','Delete','" . $bcode . "');";
                $sqlInsertItem .= "INSERT INTO roles_has_permission (user_id,role_id,permission_id,permission_name,permission_desc,BusniessId) 
                VALUES ('1','2','3','Customers','Read','" . $bcode . "');";
                $sqlInsertItem .= "INSERT INTO roles_has_permission (user_id,role_id,permission_id,permission_name,permission_desc,BusniessId) 
                VALUES ('1','2','3','Customers','Create','" . $bcode . "');";
                $sqlInsertItem .= "INSERT INTO roles_has_permission (user_id,role_id,permission_id,permission_name,permission_desc,BusniessId) 
                VALUES ('1','2','3','Customers','Update','" . $bcode . "');";
                $sqlInsertItem .= "INSERT INTO roles_has_permission (user_id,role_id,permission_id,permission_name,permission_desc,BusniessId) 
                VALUES ('1','2','3','Customers','Delete','" . $bcode . "')";
                if (mysqli_multi_query($obj->conn, $sqlInsertItem) == TRUE) {
                    header("location:trail-request.php?trail_request_complete=1&BusniessCode=$bcode");
                }
            }
        } else {
            echo $obj->conn->error;
            $obj->conn->close();
        }
    } else {
        echo $obj->conn->error;
        $obj->conn->close();
    }
}

if (isset($_POST["edit-busniess-account"])) {
    $id = $_POST["bcode"];
    $where = array("BusniessCode" => $id);
    $my_array = array(
        'BusniessName' => $_POST["bname"],
        'Name' => $_POST["name"],
        'Email' => $_POST["email"],
        'Phone' => $_POST["phone"],
        'Address' => $_POST["address"],
        'CNIC' => $_POST["cnic"],
        'Status' => $_POST["status"],
        'City' => $_POST["city"],
        'Type' => $_POST["type"]
    );
    if ($obj->update_busniess_record("add_busniess_account", $where, $my_array)) {
        header("location:busniess-account.php");
    }
}


if (isset($_POST["add_pricing_list"])) {
    $name = $_POST["sname"];
    $time = $_POST["stime"];
    $price = $_POST["price"];
    $discount = $_POST["discount"];
    $discountype = $_POST["discountvalue"];
    $tax = $_POST["tax"];
    $taxtype = $_POST["taxvalue"];

    $User = $_SESSION['User'];

    if (isset($_SESSION['User'])) {
        $pricingListId = "SELECT MAX(ID) AS max_pricing_id FROM pricing_list WHERE BusniessId = $_SESSION[User] ";
        $updatePricingListId = '';
        $query = mysqli_query($obj->conn, $pricingListId);
        while ($row = mysqli_fetch_array($query)) {
            $updatePricingListId = $row['max_pricing_id'];
        }
        $updatePricingListId = $updatePricingListId + 1;
        $data = "insert into pricing_list(ID,ServiceName,ServiceTime,Price,Discount,DiscountType,Tax,TaxType,BusniessId) values ($updatePricingListId,'" . $name . "','" . $time . "','" . $price . "','" . $discount . "','" . $discountype . "','" . $tax . "','" . $taxtype . "','$_SESSION[User]')";

        if ($obj->conn->query($data) == TRUE) {
            header("Location:pricing-list.php");
        } else {
            echo $obj->conn->error;
            $obj->conn->close();
        }
    } else {
        header("location:add-pricing-list.php");
    }
}


//User Roles 
if (isset($_POST["add_user"])) {
    $name = $_POST["name"];
    $gender = $_POST["gender"];
    $phone = $_POST["phone"];
    $address = $_POST["address"];
    $cnic = $_POST["cnic"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirmpassword = $_POST["confirmpassword"];
    $addrole = $_POST["role"];
    //$permissionDec = array();
    // $permissionDec = $_POST["crud"];
    $count = count($_POST['permissionNo']);
    $roleHasPermissions = [];



    //check role
    $role_id = '';
    if ($addrole == 'Super Admin') {
        $role_id = 1;
    } elseif ($addrole == 'Admin') {
        $role_id = 2;
    } elseif ($addrole == 'Specialist') {
        $role_id = 4;
    } elseif ($addrole == 'Receptionlist') {
        $role_id = 5;
    } elseif ($addrole == 'Accountant') {
        $role_id = 3;
    }
    $userCheckingCnic = '';
    $userCheckingEmail = '';
    $userCheckingPhone = '';

    if ($password != $confirmpassword) {
        header("Location:add-user.php?passwordNotMatch");
    } else {

        $wheres = array("CNIC" =>  $cnic);
        $delStatus = array("is_deleted" => 0);
        $userCheckingCnic = $obj->select_single_record_where("add_user", $wheres);

        $wheres1 = array("Email" =>  $email);
        $delStatus1 = array("is_deleted" => 0);
        $userCheckingEmail = $obj->select_single_record_where("add_user", $wheres1);

        $wheres2 = array("Phone" =>  $phone);
        $delStatus2 = array("is_deleted" => 0);
        $userCheckingPhone = $obj->select_single_record_where("add_user", $wheres2);

        if ($email ==  $userCheckingEmail["Email"] || $cnic == $userCheckingCnic["CNIC"] || $phone == $userCheckingPhone["Phone"]) {
            header("Location:add-user.php?userExits");
        } else {

            if (isset($_SESSION['User'])) {
                $userId = "SELECT MAX(ID) AS max_user_id FROM add_user WHERE BusniessId = $_SESSION[User] ";
                $updateuserId = '';
                $query = mysqli_query($obj->conn, $userId);
                while ($row = mysqli_fetch_array($query)) {
                    $updateuserId = $row['max_user_id'];
                }
                $updateuserId = $updateuserId + 1;
                $data = "insert into add_user(ID,Name,Gender,Phone,Address,CNIC,Email,Password,ConfirmPassword,Role,BusniessId) values ($updateuserId,'" . $name . "','" . $gender . "','" . $phone . "','" . $address . "','" . $cnic . "','" . $email . "','" . $password . "','" . $confirmpassword . "','" . $addrole . "','" . $_SESSION['User'] . "')";

                if ($obj->conn->query($data) == TRUE) {
                    $roleHasPermission = "insert into user_has_role (user_id,role_id,BusniessId) values ($updateuserId,$role_id,'" . $_SESSION['User'] . "')";
                    if ($obj->conn->query($roleHasPermission) == TRUE) {
                        $permissionName = [];
                        $permissionDec1 = [];
                        for ($i = 1; $i <= $count; $i++) {
                            $permissionName = (($_POST['userPermission'][$i]));
                            //echo $permissionName;
                            for ($j = 1; $j <= $count; $j++) {
                                if ($j == $i) {
                                    $permissionDec1 = (array($_POST["crud_$j"]));
                                    foreach ($permissionDec1 as $value) {
                                        foreach ($value as $k => $v) {
                                            //echo $k . " " . $v;
                                            $sqlInsertItem = "INSERT INTO roles_has_permission (user_id,role_id,permission_id,permission_name,permission_desc,BusniessId) 
                                            VALUES ($updateuserId,$role_id,'" . $j . "','" . $permissionName . "','" . $v . "','" . $_SESSION['User'] . "')";
                                            if ($obj->conn->query($sqlInsertItem) == TRUE) {
                                                header("location:user.php");
                                            } else {
                                                echo $obj->conn->error;
                                                die();
                                                $obj->conn->close();
                                                header("location:add-user.php");
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    } else {
                        echo $obj->conn->error;
                        $obj->conn->close();
                    }
                    //header("Location:user.php");
                } else {
                    echo $obj->conn->error;
                    $obj->conn->close();
                }
            } else {
                header("location:add-user.php");
            }
        }
    }
}


//Update User
if (isset($_POST["edit"])) {
    $id = $_POST["id"];
    $where = array("ID" => $id);
    $my_array = array(
        'Name' => $_POST["name"],
        'Gender' => $_POST["gender"],
        'Phone' => $_POST["phone"],
        'Email' => $_POST["email"],
        'Address' => $_POST["address"],
        'CNIC' => $_POST["cnic"],
        'Role' => $_POST["role"],
        'Password' => $_POST["password"],
        'ConfirmPassword' => $_POST["confirmpassword"],
        'SpecialistUser' => $_POST["specialuser"]
    );


    //Update Permiison
    $count = count($_POST['permissionNo']);
    $roleHasPermissions = [];
    $addrole = $_POST["role"];
    //check role
    $role_id = '';
    if ($addrole == 'Super Admin') {
        $role_id = 1;
    } elseif ($addrole == 'Admin') {
        $role_id = 2;
    } elseif ($addrole == 'Specialist') {
        $role_id = 4;
    } elseif ($addrole == 'Receptionlist') {
        $role_id = 5;
    } elseif ($addrole == 'Accountant') {
        $role_id = 3;
    }
    if ($obj->update_record("add_user", $where, $my_array)) {
        $permissionName = [];
        $permissionDec1 = [];
        for ($i = 1; $i <= $count; $i++) {
            $permissionName = (($_POST['userPermission'][$i]));
            //echo $permissionName;
            for ($j = 1; $j <= $count; $j++) {
                if ($j == $i) {
                    $permissionDec1 = (array($_POST["crud_$j"]));
                    foreach ($permissionDec1 as $value) {
                        foreach ($value as $k => $v) {
                            //echo $k . " " . $v;
                            $sqlInsertItem = "INSERT INTO roles_has_permission (user_id,role_id,permission_id,permission_name,permission_desc,BusniessId) 
                            VALUES ($id,$role_id,'" . $j . "','" . $permissionName . "','" . $v . "','" . $_SESSION['User'] . "')";
                            if ($obj->conn->query($sqlInsertItem) == TRUE) {
                                header("location:user.php");
                            } else {
                                echo $obj->conn->error;
                                die();
                                $obj->conn->close();
                                header("location:add-user.php");
                            }
                        }
                    }
                }
            }
        }
        header("location:user.php");
    }
}


// if (isset($_POST["add_speciallist"])) {
//     $name = $_POST["name"];
//     $gender = $_POST["gender"];
//     $phone = $_POST["phone"];
//     $address = $_POST["address"];
//     $cnic = $_POST["cnic"];
//     $email = $_POST["email"];
//     $password = $_POST["password"];
//     $confirmpassword = $_POST["confirmpassword"];

//     $User = $_SESSION['User'];

//     if ($password != $confirmpassword) {
//         header("Location:add-user.php?passwordNotMatch");
//     } else {

//         $wheres = array("CNIC" =>  $cnic);
//         $userCheckingCnic = $obj->select_record("add_user", $wheres);

//         $wheres = array("Email" =>  $email);
//         $userCheckingEmail = $obj->select_record("add_user", $wheres);

//         $wheres = array("Phone" =>  $phone);
//         $userCheckingPhone = $obj->select_record("add_user", $wheres);

//         echo $userChecking["Phone"];
//         if ($email ==  $userCheckingEmail["Email"] || $cnic == $userCheckingCnic["CNIC"] || $phone == $userCheckingPhone["Phone"]) {
//             header("Location:add-user.php?userExits");
//         } else {

//             if (isset($_SESSION['User'])) {
//                 $specialistUserId = "SELECT MAX(ID) AS max_user_id FROM add_user WHERE BusniessId = $_SESSION[User] ";
//                 $updateSpecialistUserId = '';
//                 $query = mysqli_query($obj->conn, $specialistUserId);
//                 while ($row = mysqli_fetch_array($query)) {
//                     $updateSpecialistUserId = $row['max_user_id'];
//                 }
//                 $updateSpecialistUserId = $updateSpecialistUserId + 1;
//                 $data = "insert into add_user(ID,Name,Gender,Phone,Address,CNIC,Email,Password,ConfirmPassword,Role,Busniessid) values ($updateSpecialistUserId,'" . $name . "','" . $gender . "','" . $phone . "','" . $address . "','" . $cnic . "','" . $email . "','" . $password . "','" . $confirmpassword . "','Speciallist','$_SESSION[User]')";

//                 if ($obj->conn->query($data) == TRUE) {
//                     header("Location:user.php");
//                 } else {
//                     echo $obj->conn->error;
//                     $obj->conn->close();
//                 }
//             } else {
//                 header("location:user.php");
//             }
//         }
//     }
// }

// if (isset($_POST["add_receptionlist"])) {
//     $name = $_POST["name"];
//     $gender = $_POST["gender"];
//     $phone = $_POST["phone"];
//     $address = $_POST["address"];
//     $cnic = $_POST["cnic"];
//     $email = $_POST["email"];
//     $password = $_POST["password"];
//     $confirmpassword = $_POST["confirmpassword"];

//     $User = $_SESSION['User'];

//     if ($password != $confirmpassword) {
//         header("Location:add-user.php?passwordNotMatch");
//     } else {
//         $wheres = array("CNIC" =>  $cnic);
//         $userCheckingCnic = $obj->select_record("add_user", $wheres);

//         $wheres = array("Email" =>  $email);
//         $userCheckingEmail = $obj->select_record("add_user", $wheres);

//         $wheres = array("Phone" =>  $phone);
//         $userCheckingPhone = $obj->select_record("add_user", $wheres);

//         echo $userChecking["Phone"];
//         if ($email ==  $userCheckingEmail["Email"] || $cnic == $userCheckingCnic["CNIC"] || $phone == $userCheckingPhone["Phone"]) {
//             header("Location:add-user.php?userExits");
//         } else {

//             if (isset($_SESSION['User'])) {
//                 $receptionlistUserId = "SELECT MAX(ID) AS max_res_id FROM add_user WHERE BusniessId = $_SESSION[User] ";
//                 $updateReceptionlistUserId = '';
//                 $query = mysqli_query($obj->conn, $receptionlistUserId);
//                 while ($row = mysqli_fetch_array($query)) {
//                     $updateReceptionlistUserId = $row['max_res_id'];
//                 }
//                 $updateReceptionlistUserId = $updateReceptionlistUserId + 1;
//                 $data = "insert into add_user(ID,Name,Gender,Phone,Address,CNIC,Email,Password,ConfirmPassword,Role,Busniessid) values ($updateReceptionlistUserId,'" . $name . "','" . $gender . "','" . $phone . "','" . $address . "','" . $cnic . "','" . $email . "','" . $password . "','" . $confirmpassword . "','Receptionlist','$_SESSION[User]')";

//                 if ($obj->conn->query($data) == TRUE) {
//                     header("Location:user.php");
//                 } else {
//                     echo $obj->conn->error;
//                     $obj->conn->close();
//                 }
//             } else {
//                 header("location:add-user.php");
//             }
//         }
//     }
// }

// if (isset($_POST["add_accountant"])) {
//     $name = $_POST["name"];
//     $gender = $_POST["gender"];
//     $phone = $_POST["phone"];
//     $address = $_POST["address"];
//     $cnic = $_POST["cnic"];
//     $email = $_POST["email"];
//     $password = $_POST["password"];
//     $confirmpassword = $_POST["confirmpassword"];

//     $User = $_SESSION['User'];

//     if ($password != $confirmpassword) {
//         header("Location:add-user.php?passwordNotMatch");
//     } else {
//         $wheres = array("CNIC" =>  $cnic);
//         $userCheckingCnic = $obj->select_record("add_user", $wheres);

//         $wheres = array("Email" =>  $email);
//         $userCheckingEmail = $obj->select_record("add_user", $wheres);

//         $wheres = array("Phone" =>  $phone);
//         $userCheckingPhone = $obj->select_record("add_user", $wheres);

//         echo $userChecking["Phone"];
//         if ($email ==  $userCheckingEmail["Email"] || $cnic == $userCheckingCnic["CNIC"] || $phone == $userCheckingPhone["Phone"]) {
//             header("Location:add-user.php?userExits");
//         } else {

//             if (isset($_SESSION['User'])) {
//                 $accountantUserId = "SELECT MAX(ID) AS max_res_id FROM add_user WHERE BusniessId = $_SESSION[User] ";
//                 $updateAccountantUserId = '';
//                 $query = mysqli_query($obj->conn, $accountantUserId);
//                 while ($row = mysqli_fetch_array($query)) {
//                     $updateAccountantUserId = $row['max_res_id'];
//                 }
//                 $updateAccountantUserId = $updateAccountantUserId + 1;
//                 $data = "insert into add_user(ID,Name,Gender,Phone,Address,CNIC,Email,Password,ConfirmPassword,Role,Busniessid) values ($updateAccountantUserId,'" . $name . "','" . $gender . "','" . $phone . "','" . $address . "','" . $cnic . "','" . $email . "','" . $password . "','" . $confirmpassword . "','Accountant','$_SESSION[User]')";

//                 if ($obj->conn->query($data) == TRUE) {
//                     header("Location:user.php");
//                 } else {
//                     echo $obj->conn->error;
//                     $obj->conn->close();
//                 }
//             } else {
//                 header("location:add-user.php");
//             }
//         }
//     }
// }

// if (isset($_POST["add_admin"])) {
//     $name = $_POST["name"];
//     $gender = $_POST["gender"];
//     $phone = $_POST["phone"];
//     $address = $_POST["address"];
//     $cnic = $_POST["cnic"];
//     $email = $_POST["email"];
//     $password = $_POST["password"];
//     $confirmpassword = $_POST["confirmpassword"];

//     $User = $_SESSION['User'];


//     if ($password != $confirmpassword) {
//         header("Location:add-user.php?passwordNotMatch");
//     } else {
//         $wheres = array("CNIC" =>  $cnic);
//         $userCheckingCnic = $obj->select_record("add_user", $wheres);

//         $wheres = array("Email" =>  $email);
//         $userCheckingEmail = $obj->select_record("add_user", $wheres);

//         $wheres = array("Phone" =>  $phone);
//         $userCheckingPhone = $obj->select_record("add_user", $wheres);

//         echo $userChecking["Phone"];
//         if ($email ==  $userCheckingEmail["Email"] || $cnic == $userCheckingCnic["CNIC"] || $phone == $userCheckingPhone["Phone"]) {
//             header("Location:add-user.php?userExits");
//         } else {

//             if (isset($_SESSION['User'])) {
//                 $adminUserId = "SELECT MAX(ID) AS max_res_id FROM add_user WHERE BusniessId = $_SESSION[User] ";
//                 $updateAdminUserId = '';
//                 $query = mysqli_query($obj->conn, $adminUserId);
//                 while ($row = mysqli_fetch_array($query)) {
//                     $updateAdminUserId = $row['max_res_id'];
//                 }
//                 $updateAdminUserId = $updateAdminUserId + 1;
//                 $data = "insert into add_user(ID,Name,Gender,Phone,Address,CNIC,Email,Password,ConfirmPassword,Role,Busniessid) values ($updateAdminUserId,'" . $name . "','" . $gender . "','" . $phone . "','" . $address . "','" . $cnic . "','" . $email . "','" . $password . "','" . $confirmpassword . "','Admin','$_SESSION[User]')";

//                 if ($obj->conn->query($data) == TRUE) {
//                     header("Location:user.php");
//                 } else {
//                     echo $obj->conn->error;
//                     $obj->conn->close();
//                 }
//             } else {
//                 header("location:add-user.php");
//             }
//         }
//     }
// }

if (isset($_POST["add-customer"])) {
    //$cid = $_POST ["cid"];
    $name = $_POST["name"];
    $gender = $_POST["gender"];
    $dob = $_POST["dob"];
    $age = $_POST["age"];
    $phone = $_POST["phone"];
    $address = $_POST["address"];
    $cnic = $_POST["cnic"];
    $email = $_POST["email"];
    $specialist = $_POST["Specialist"];
    $Refferedby = $_POST["Refferedby"];
    $tag = $_POST["Tag"];

    $adminId = "SELECT MAX(CustomerID) AS max_customer_id FROM add_customers WHERE BusniessId = $_SESSION[User] ";
    $updateAdminId = '';
    $query = mysqli_query($obj->conn, $adminId);
    while ($row = mysqli_fetch_array($query)) {
        $updateAdminId = $row['max_customer_id'];
    }
    $updateAdminId = $updateAdminId + 1;

    //echo $updateAdminId;
    if (isset($_SESSION['User'])) {
        $data = "insert into add_customers(CustomerID,CustomerName,Gender,DateofBirth,Age,Phone,Email,Cnic,Address,Speciallist,Referredby,Tag,BusniessId) values ($updateAdminId,'" . $name . "','" . $gender . "','" . $dob . "','" . $age . "','" . $phone . "','" . $email . "','" . $cnic . "','" . $address . "','" . $specialist . "','" . $Refferedby . "','" . $tag . "','$_SESSION[User]')";

        if ($obj->conn->query($data) == TRUE) {
            //echo "Information Stored";
            header("Location:customers.php");
            return true;
        } else {
            echo $obj->conn->error;
            $obj->conn->close();
        }
    } else {
        header("Location:customer.php");
    }
}

if (isset($_POST["update_pricing_list"])) {
    $id = $_POST["id"];
    $where = array("ID" => $id);
    $my_array = array(
        'ServiceName' => $_POST["sname"],
        'ServiceTime' => $_POST["stime"],
        'Price' => $_POST["price"],
        'Discount' => $_POST["discount"],
        'DiscountType' => $_POST["discountvalue"],
        'Tax' => $_POST["tax"],
        'TaxType' => $_POST["taxvalue"]
    );
    if ($obj->update_record("pricing_list", $where, $my_array)) {
        header("location:pricing-list.php");
    }
}

//update Todays Appointment
if (isset($_POST["update_appointment_todays"])) {
    $T_id = $_POST["appointment_id"];
    $wheres = array("ID" => $_POST["appointment_updated_appointment_services"]);
    $appointment_service_data = $obj->select_record("pricing_list", $wheres);

    $wheres2 = array("CustomerID" => $T_id);
    $appointment_customer_data = $obj->select_record("add_customers", $wheres2);



    $where = array("appointment_customer_id" => $T_id);
    $my_array = array(
        'start_date' => $_POST["updated_start_datetime"],
        'end_date' => $_POST["updated_end_datetime"],
        'appointment_date' => $_POST["updated_appointment_date"],
        'appointment_customer_id' => $_POST["appointment_id"],
        'appointment_customerid_name' => $appointment_customer_data["CustomerName"],
        'appointment_customer_name' => $_POST["appointment_updated_appointment_name"],
        'appointment_specialist_name' => $_POST["appointment_updated_appointment_specialist"],
        'appointment_service_id' => $_POST["appointment_updated_appointment_services"],
        'appointment_service_name' => $appointment_service_data["ServiceName"],
        'appointment_comment' => $_POST["updated_appointment_comment"],
    );
    if ($obj->update_record("appointment", $where, $my_array)) {
        header("location:scheduling.php/bottomtab-2");
    }
}
if (isset($_GET["delete_pricing_list"])) {
    $id = $_GET["pricingId"] ?? null;
    $where = array('ID' => $id);
    $my_array = array(
        'is_deleted' => '1'
    );
    //echo $id;
    if ($obj->update_record("pricing_list", $where, $my_array)) {
        header("location:pricing-list.php");
    }
    // if ($obj->delete_record("pricing_list", $where)) {
    //     header("location:pricing-list.php");
    // }
}

if (isset($_GET["edit_admin"])) {
    $id = $_GET["ID"];
    $sql = "UPDATE add_user set Role = 'Super Admin' WHERE ID = '$id'";
    if ($query = mysqli_query($obj->conn, $sql)) {
        header("location:super-admin.php");
    } else {
        echo $obj->conn->error;
        $obj->conn->close();
    }
}

if (isset($_GET["edit_admin_role"])) {
    $id = $_GET["ID"];
    $sql = "UPDATE add_user set Role = 'Admin' WHERE ID = '$id' AND BusniessId = ";
    if ($query = mysqli_query($obj->conn, $sql)) {
        header("location:super-admin.php");
    } else {
        echo $obj->conn->error;
        $obj->conn->close();
    }
}

if (isset($_POST["update_busniessId"])) {
    $id = $_SESSION['UserId'];
    $updateBusniessid = $_POST["busniessidupdate"];
    $sql = "UPDATE add_user SET BusniessId = '$updateBusniessid' where ID = '$id'";
    if ($query = mysqli_query($obj->conn, $sql)) {
        $_SESSION['User'] = $updateBusniessid;
        header("location:user-setting.php");
    } else {
        echo $obj->conn->error;
        $obj->conn->close();
    }
    //header("location:user.php");
}


if (isset($_POST["edit_customer"])) {
    $cid = $_POST["cid"];
    $where = array("CustomerID" => $cid);
    $my_array = array(
        'CustomerName' => $_POST["name"],
        'Gender' => $_POST["gender"],
        'DateofBirth' => $_POST["dob"],
        'Age' => $_POST["age"],
        'Phone' => $_POST["phone"],
        'Email' => $_POST["email"],
        'Cnic' => $_POST["cnic"],
        'Address' => $_POST["address"],
        'Speciallist' => $_POST["Specialist"],
        'Referredby' => $_POST["Refferedby"],
        'Tag' => $_POST["Tag"]
    );
    if ($obj->update_record("add_customers", $where, $my_array)) {
        header("location:customers.php");
    }
}

if (isset($_GET["delete_user"])) {
    $id = $_GET["ID"] ?? null;
    $where = array('ID' => $id);
    //echo $id;
    $my_array = array(
        'is_deleted' => '1'
    );
    if ($obj->update_record("add_user", $where, $my_array)) {
        header("location:user.php");
    }
    // if ($obj->delete_record("add_user", $where)) {
    //     header("location:user.php");
    // }
}

if (isset($_GET["delete_customer"])) {
    $id = $_GET["CustomerID"] ?? null;
    $where = array('CustomerID' => $id);
    echo $id;
    $my_array = array(
        'is_deleted' => '1'
    );
    if ($obj->update_record("add_customers", $where, $my_array)) {
        header("location:customers.php");
    }
    // if ($obj->delete_record("add_customers", $where)) {
    //     header("location:customers.php");
    // }
}

if (isset($_GET["delete_busniess"])) {
    $id = $_GET["BusniessCode"] ?? null;
    $where = array('BusniessCode' => $id);
    if ($obj->delete_record("add_busniess_account", $where)) {
        header("location:busniess-account.php");
    }
}

if (isset($_GET["delete_user_invoice"])) {
    //header("location:user.php");
    $id = $_GET["ID"] ?? null;
    $where = array('ID' => $id);
    if ($obj->delete_record("invoice_service_item", $where)) {
        header("location:invoice-list.php");
    }
    //if ($obj->delete_record("service_order", $where)) {

    //}
}

if (isset($_POST["request-a-demo"])) {
    $name = $_POST["name"];
    $bname = $_POST["bname"];
    $phone = $_POST["phone"];
    $email = $_POST["email"];
    $city = $_POST["city"];
    $type = $_POST["softwaretypes"];

    $data = "insert into request_a_demo(Name,BusniessName,Phone,Email,City,SoftwareTypes) values ('" . $name . "','" . $bname . "','" . $phone . "','" . $email . "','" . $city . "','" . $type . "')";
    //echo $data;

    if ($obj->conn->query($data) == TRUE) {
        header("Location:../request-a-demo.php?request_done");
    } else {
        echo $obj->conn->error;
        $obj->conn->close();
    }
}

if (isset($_POST["create_ticket"])) {
    $ticketId = "SELECT MAX(id) AS max_ticket_id FROM ticket WHERE BusniessId = $_SESSION[User] ";
    $updateTicketId = '';
    $query = mysqli_query($obj->conn, $ticketId);
    while ($row = mysqli_fetch_array($query)) {
        $updateTicketId = $row['max_ticket_id'];
    }
    $updateTicketId = $updateTicketId + 1;
    $sqlInsert = "INSERT INTO ticket (id,token_id,token_date,ticket_date,ticket_customer_id,ticket_customer_name,ticket_specialist_name,ticket_service_id, ticket_status ,ticket_comment,BusniessId) VALUES ($updateTicketId,'" . $_POST["token_idd"] . "','" . $_POST["token_idd"] . ' ' . $_POST["tokendate"] . "','" . $_POST["tokendate"] . "','" . $_POST["Ticket_Customer"] . "', '" . $_POST["Ticket_Customer_Name"] . "', '" . $_POST["Ticket_specialist_Name"] . "','" . $_POST["Ticket_service_Name"] . "','" . $_POST["ticketStatus"] . "','" . $_POST["Ticket_comment"] . "' ,'" . $_SESSION['User'] . "')";
    if ($obj->conn->query($sqlInsert) == TRUE) {
        header("Location:scheduling.php");
    } else {
        echo $obj->conn->error;
        $obj->conn->close();
    }
}

if (isset($_POST["login"])) {
    if ($obj->loginCheck()) {
        echo '<script>alert("Login Successfully")</script>';
        //header("location:../login.php");
    }
}

if (isset($_POST["create_invoice"])) {
    $invoiceId = "SELECT MAX(invoice_id) AS max_invoice_id FROM service_order WHERE BusniessId = $_SESSION[User] ";
    $updateInvoiceId = '';
    $query = mysqli_query($obj->conn, $invoiceId);
    while ($row = mysqli_fetch_array($query)) {
        $updateInvoiceId = $row['max_invoice_id'];
    }
    $updateInvoiceId = $updateInvoiceId + 1;
    $sqlInsert = "
		   INSERT INTO service_order (invoice_id,service_receiver_name,service_total_before_tax, service_total_tax, service_total_discount, service_total_after_tax, service_amount_paid, service_total_amount_due,service_total_balance_amount,BusniessId) 
		    VALUES ($updateInvoiceId,'" . $_POST["Customer_Name"] . "', '" . $_POST["subTotal"] . "', '" . $_POST["totalTaxAmountAfter"] . "', '" . $_POST["totalDiscountAfter"] . "', '" . $_POST["totalAftertax"] . "', '" . $_POST["amountPaid"] . "', '" . $_POST["amountDue"] . "','" . $_POST["balanced"] . "' ,'" . $_SESSION['User'] . "')";
    //mysqli_query($obj->conn, $sqlInsert);
    // echo $lastInsertId = last_insert_id($obj->conn);
    if ($obj->conn->query($sqlInsert) == TRUE) {
        $getLastId = "SELECT invoice_id as last_invoice_id FROM service_order where BusniessId  = '" . $_SESSION['User'] . "' ORDER BY invoice_id DESC LIMIT 1";
        $getLastInvoiceId = '';
        $query = mysqli_query($obj->conn,  $getLastId);
        while ($row = mysqli_fetch_array($query)) {
            $getLastInvoiceId = $row['last_invoice_id'];
        }
        //echo  $getLastInvoiceId;
        $sqlInsertpayment = "INSERT INTO invoice_payment(payment_invoice_id,add_payment_invoice_id,invoice_total_after_tax,invoice_amount_paid,invoice_total_amount_due,invoice_total_balanced,BusniessId)
        VALUES('" .  $getLastInvoiceId . "','" . $getLastInvoiceId . "' '' '" . "_0" . "','" . $_POST["totalAftertax"] . "','" . $_POST["amountPaid"] . "','" . $_POST["amountDue"] . "','" . $_POST["balanced"] . "','" . $_SESSION['User'] . "')";
        if ($obj->conn->query($sqlInsertpayment) == TRUE) {
            for ($i = 0; $i < count($_POST['serviceNo']); $i++) {
                $sqlInsertItem = "
                            INSERT INTO invoice_service_item (invoice_id, service_no, service_name, service_price, service_quantity,service_discount,service_discount_type,service_tax, service_tax_type ,service_final_amount,service_amount_after_tax,BusniessId) 
                            VALUES ('" . $getLastInvoiceId . "', '" . $_POST['serviceNo'][$i] . "', '" . $_POST['serviceName'][$i] . "', '" . $_POST['quantity'][$i] . "','" . $_POST['price'][$i] . "','" . $_POST['discount'][$i] . "','" . $_POST['discountvalue'][$i] . "','" . $_POST['tax'][$i] . "','" . $_POST['taxvalue'][$i] . "' ,'" . $_POST['total'][$i] . "','" . $_POST['netAmount'][$i] . "','" . $_SESSION['User'] . "')";
                if ($obj->conn->query($sqlInsertItem) == TRUE) {
                    header("location:invoice.php?InvoiceId=$getLastInvoiceId");
                } else {
                    echo $obj->conn->error;
                    $obj->conn->close();
                    header("location:invoice.php");
                }
            }
            // header("location:invoice.php");
        } else {
            echo $obj->conn->error;
            $obj->conn->close();
            header("location:invoice.php");
        }
    } else {
        header("location:user.php");
        echo $obj->conn->error;
        $obj->conn->close();
    }
}

if (isset($_POST["update_invoice"])) {
    if ($_POST["updateinvoiceId"]) {
        $where = array("invoice_id" => $_POST["updateinvoiceId"]);
        $convert = (int)$_POST["amountPaid"] + (int)$_POST["newpayment"] + (int)$_POST["newpayment2"];
        echo $convert;
        $my_array = array(
            'service_receiver_name' => $_POST["Customer_Name"],
            'service_total_before_tax' => $_POST["subTotal"],
            'service_total_tax' => $_POST["totalTaxAmountAfter"],
            'service_total_discount' => $_POST["totalDiscountAfter"],
            ' service_total_after_tax' => $_POST["totalAftertax"],
            'service_amount_paid' => $convert,
            'service_total_amount_due' => $_POST["amountDue"],
            'service_total_balance_amount' => $_POST["balanced"]
        );
        if ($_POST["newpaymentcount1"] == 1) {
            $sqlInsertpayment1 = "INSERT INTO invoice_payment(payment_invoice_id,add_payment_invoice_id,invoice_created_date,invoice_total_after_tax,invoice_amount_paid,invoice_total_amount_due,invoice_total_balanced,BusniessId)
            VALUES('" . $_POST["updateinvoiceId"] . "','" . $_POST["updateinvoiceId"] . "' '' '" . "_1" . "','" . $_POST["newpaymentdate"] . "','" . $_POST["totalAftertax"] . "','" . $_POST["newpayment"] . "','" . $_POST["amountDue"] . "','" . $_POST["balanced"] . "','" . $_SESSION['User'] . "')";
            if ($obj->conn->query($sqlInsertpayment1) == TRUE) {
            } else {
                echo $obj->conn->error;
                $obj->conn->close();
                header("location:invoice.php");
            }
        }
        if ($_POST["newpaymentcount2"] == 2) {
            $sqlInsertpayment2 = "INSERT INTO invoice_payment(payment_invoice_id,add_payment_invoice_id,invoice_created_date,invoice_total_after_tax,invoice_amount_paid,invoice_total_amount_due,invoice_total_balanced,BusniessId)
            VALUES('" . $_POST["updateinvoiceId"] . "','" . $_POST["updateinvoiceId"] . "' '' '" . "_2" . "','" . $_POST["newpaymentdate2"] . "','" . $_POST["totalAftertax"] . "','" . $_POST["newpayment2"] . "','" . $_POST["amountDue"] . "','" . $_POST["balanced"] . "','" . $_SESSION['User'] . "')";
            if ($obj->conn->query($sqlInsertpayment2) == TRUE) {
            } else {
                echo $obj->conn->error;
                $obj->conn->close();
                header("location:invoice.php");
            }
        }
        if ($obj->update_record("service_order", $where, $my_array)) {
            for ($i = 0; $i < count($_POST['serviceNo']); $i++) {
                $sqlInsertItem = "
            INSERT INTO invoice_service_item (invoice_id, service_no, service_name,service_price,service_quantity,service_discount,service_discount_type,service_tax, service_tax_type ,service_final_amount,service_amount_after_tax,BusniessId) 
            VALUES ('" . $_POST["updateinvoiceId"] . "', '" . $_POST['serviceNo'][$i] . "', '" . $_POST['serviceName'][$i] . "','" . $_POST['price'][$i] . "', '" . $_POST['quantity'][$i] . "','" . $_POST['discount'][$i] . "','" . $_POST['discountvalue'][$i] . "','" . $_POST['tax'][$i] . "','" . $_POST['taxvalue'][$i] . "' ,'" . $_POST['total'][$i] . "','" . $_POST['netAmount'][$i] . "','" . $_SESSION['User'] . "')";
                if ($obj->conn->query($sqlInsertItem) == TRUE) {
                    header("location:financial-reports.php");
                } else {
                    echo $obj->conn->error;
                    $obj->conn->close();
                    header("location:financial-reports.php");
                }
            }
        }
    }
}

if (isset($_GET["delete_invoice"])) {
    $id = $_GET["invoiceId"] ?? null;
    $where = array('invoice_id' => $id);
    $my_array = array(
        'is_deleted' => '1'
    );
    if ($obj->update_record("service_order", $where, $my_array)) {
        header("location:financial-reports.php");
    }
    // if ($obj->delete_record("add_customers", $where)) {
    //     header("location:customers.php");
    // }
}

//Refund Invoice List
if (isset($_POST["refund_invoice_list"])) {
    $refundListId = $_POST["updateinvoiceId"];
    if ($_POST["updateinvoiceId"]) {
        $where = array("invoice_id" => $_POST["updateinvoiceId"]);
        $my_array = array(
            'service_receiver_name' => $_POST["Customer_Name"],
            'service_total_before_tax' => $_POST["subTotal"],
            'service_total_tax' => $_POST["totalTaxAmountAfter"],
            'service_total_discount' => $_POST["totalDiscountAfter"],
            ' service_total_after_tax' => $_POST["totalAftertax"],
            'service_amount_paid' => $_POST["amountPaid"],
            'service_total_amount_due' => $_POST["amountDue"],
            'service_total_balance_amount' => $_POST["balanced"],
            'refund_amount_date' => $_POST["refundpaymentdate"],
            'refund_amount_total' => $_POST["refundAmountDue"],
            'refund_amount_deduction' => $_POST["refundDeduction"],
        );

        if ($obj->update_record("service_order", $where, $my_array)) {
            // $obj->delete_record("invoice_service_item", $where);
            for ($i = 0; $i < count($_POST['serviceNo']); $i++) {
                $sqlInsertItem = "
            INSERT INTO invoice_service_Item (invoice_id, service_no, service_name,service_quantity,service_price,service_discount,service_discount_type,service_tax, service_tax_type ,service_final_amount,service_amount_after_tax,refund_quantity,refund_quantity_amount,BusniessId) 
            VALUES ('" . $_POST["updateinvoiceId"] . "', '" . $_POST['serviceNo'][$i] . "', '" . $_POST['serviceName'][$i] . "', '" . $_POST['quantity'][$i] . "','" . $_POST['price'][$i] . "','" . $_POST['discount'][$i] . "','" . $_POST['discountvalue'][$i] . "','" . $_POST['tax'][$i] . "','" . $_POST['taxvalue'][$i] . "' ,'" . $_POST['total'][$i] . "','" . $_POST['netAmount'][$i] . "','" . $_POST['refundAmount'][$i] . "','" . $_POST['refundAmountTotal'][$i] . "','" . $_SESSION['User'] . "')";
                if ($obj->conn->query($sqlInsertItem) == TRUE) {
                    header("location:financial-reports.php?InvoiceId=$refundListId");
                } else {
                    echo $obj->conn->error;
                    $obj->conn->close();
                    header("location:financial-reports.php");
                }
            }
        }
    }
}

/**
 * =============================================================== *
 ***********************Inventory Module*************************
 * *-----------------------------------------------------------*
 * * Item
 * ! Inventory
 * ? Consumptions
 * Todo: Supplier-1
 * Todo: Consumption-2
 * Todo: Add Category-3
 * Todo: Add Manufacturer-4
 * 
 * *-----------------------------------------------------------*
 * =============================================================== *
 */


/** 
 * =============================================================== *
 * 
 * 
 * * Create Inventory 
 * 
 * 
 * =============================================================== *
 */
if (isset($_POST["create_inventory_list"])) {
    //Get  Item Name From Database
    $item_name = '';
    $itemName = $_POST['itemName'];

    //Get Max Inventory Id
    $invoiceId = "SELECT MAX(inventory_id) AS max_inventory_id FROM inventory_payment WHERE BusniessId = $_SESSION[User] ";
    $inventory_id = '';
    $query = mysqli_query($obj->conn, $invoiceId);
    while ($row = mysqli_fetch_array($query)) {
        $inventory_id = $row['max_inventory_id'];
    }
    $inventory_id = $inventory_id + 1;
    $sqlInsert = "
		   INSERT INTO inventory_payment (inventory_id,inventory_grn,inventory_supplier_name,inventory_invoice_no,inventory_invoice_date,inventory_before_tax,inventory_total_discount,inventory_total_tax, inventory_total_after_tax, inventory_payment_date, inventory_payment,is_deleted,BusniessId) 
		    VALUES ($inventory_id,'" . $_POST["inventory_grn"] . "', '" . $_POST["inventory_supplier"] . "', '" . $_POST["inventory_invoice_no"] . "', '" . $_POST["inventory_invoice_date"] . "', '" . $_POST["subTotal"] . "', '" . $_POST["totalDiscountAfter"] . "', '" . $_POST["totalTax"] . "','" . $_POST["totalAftertax"] . "','" . $_POST["InventoryPaymentDate"] . "','" . $_POST["InventoryPayment"] . "' ,'0','" . $_SESSION['User'] . "')";
    if ($obj->conn->query($sqlInsert) == TRUE) {
        $getLastId = "SELECT inventory_id as last_inventory_id FROM inventory_payment where BusniessId  = '" . $_SESSION['User'] . "' ORDER BY inventory_id DESC LIMIT 1";
        $getLastInventoryId = '';
        $query = mysqli_query($obj->conn,  $getLastId);
        while ($row = mysqli_fetch_array($query)) {
            $getLastInventoryId = $row['last_inventory_id'];
        }
        $inventoryId = "SELECT MAX(inventory_item_id) AS max_inventory_id FROM inventory WHERE BusniessId = $_SESSION[User] ";
        $updateinventoryId = '';
        $query = mysqli_query($obj->conn, $inventoryId);
        while ($row = mysqli_fetch_array($query)) {
            $updateinventoryId = $row['max_inventory_id'];
        }
        $updateinventoryId = $updateinventoryId + 1;
        for ($i = 0; $i < count($_POST['inventoryNo']); $i++) {
            $inventory_item_name = "SELECT item_name AS inventory_item_name FROM inventory_item WHERE inventory_item_id = $itemName[$i] and BusniessId = $_SESSION[User] ";
            $inventory_item_name_data = '';
            $query = mysqli_query($obj->conn, $inventory_item_name);
            while ($row = mysqli_fetch_array($query)) {
                $inventory_item_name_data = $row['inventory_item_name'];
            }
            $sqlInsertItem = "
    INSERT INTO inventory (inventory_item_id,inventory_id,inventory_item_no,inventory_item_name_id,inventory_item_name,inventory_category_name,inventory_batch,inventory_cost,inventory_quantity,inventory_amount,inventory_discount,inventory_discount_amount_type,inventory_discount_type,inventory_tax,inventory_tax_amount_type,inventory_tax_type,inventory_selling_price,inventory_exp_date,is_deleted,BusniessId) 
    VALUES ('" . $updateinventoryId . "','" . $getLastInventoryId . "','" . $_POST['inventoryNo'][$i] . "','" . $_POST['itemName'][$i] . "','" . $inventory_item_name_data . "','" . $_POST['categoryName'][$i] . "','" . $_POST['batch'][$i] . "' ,'" . $_POST['cost'][$i] . "','" . $_POST["quantity"][$i] . "','" . $_POST["amount"][$i] . "','" . $_POST["discount"][$i] . "','" . $_POST["discountValue"][$i] . "','" . $_POST["discountValue2"][$i] . "','" . $_POST["tax"][$i] . "','" . $_POST["taxValue"][$i] . "','" . $_POST["taxValue2"][$i] . "','" . $_POST["sellingPrice"][$i] . "','" . $_POST["expiryDate"][$i] . "', '0' ,'" . $_SESSION['User'] . "')";
            if ($obj->conn->query($sqlInsertItem) == TRUE) {
                header("location:inventory.php");
            } else {
                echo $obj->conn->error;
                $obj->conn->close();
                header("location:add-inventory.php");
            }
            $updateinventoryId = $updateinventoryId + 1;
        }
    } else {
        echo $obj->conn->error;
        $obj->conn->close();
        header("location:add-inventory.php");
    }
}
/** 
 * =============================================================== *
 * 
 * 
 * ? Update Inventory 
 * 
 * 
 * =============================================================== *
 */
if (isset($_POST["update_inventory_list"])) {
    $inventory_Id = $_POST["updateInventoryId"];
    $where = array("inventory_id" => $_POST["updateInventoryId"]);
    $my_array = array(
        "inventory_id" => $_POST["updateInventoryId"],
        "inventory_grn" =>  $_POST["inventory_grn"],
        "inventory_supplier_name" => $_POST["inventory_supplier"],
        "inventory_invoice_no" => $_POST["inventory_invoice_no"],
        "inventory_invoice_date" => $_POST["inventory_invoice_date"],
        "inventory_before_tax" => $_POST["subTotal"],
        "inventory_total_discount" => $_POST["totalDiscountAfter"],
        "inventory_total_tax" => $_POST["totalTax"],
        "inventory_total_after_tax" => $_POST["totalAftertax"],
        "inventory_payment_date" => $_POST["InventoryPaymentDate"],
        "inventory_payment" => $_POST["InventoryPayment"]
    );

    $inventoryId = "SELECT MAX(inventory_item_id) AS max_inventory_id FROM inventory WHERE inventory_id = '" . $_POST["updateInventoryId"] . "' and  BusniessId = $_SESSION[User] ";
    $updateinventoryId = '';
    $query = mysqli_query($obj->conn, $inventoryId);
    while ($row = mysqli_fetch_array($query)) {
        $updateinventoryId = $row['max_inventory_id'];
    }

    if ($obj->update_record("inventory_payment", $where, $my_array)) {
        $where = array('inventory_id' => $_POST["updateInventoryId"]);
        if ($obj->delete_record("inventory", $where)) {
            //header("location:invoice-list.php");
        }
        for ($i = 0; $i < count($_POST['inventoryNo']); $i++) {
            echo $_POST['itemName'][$i];
            $inventory_item_name = "SELECT item_name AS inventory_item_name FROM inventory_item WHERE inventory_item_id = '" . $_POST['itemName'][$i] . "' and BusniessId = $_SESSION[User] ";
            $inventory_item_name_data = '';
            $query = mysqli_query($obj->conn, $inventory_item_name);
            while ($row = mysqli_fetch_array($query)) {
                $inventory_item_name_data = $row['inventory_item_name'];
            }
            echo $inventory_item_name_data;

            $sqlInsertItem = "
    INSERT INTO inventory (inventory_item_id,inventory_id,inventory_item_no,inventory_item_name_id,inventory_item_name,inventory_category_name,inventory_batch,inventory_cost,inventory_quantity,inventory_amount,inventory_discount,inventory_discount_amount_type,inventory_discount_type,inventory_tax,inventory_tax_amount_type,inventory_tax_type,inventory_selling_price,inventory_exp_date,is_deleted,BusniessId) 
    VALUES ('" . $updateinventoryId . "','" . $_POST["updateInventoryId"] . "','" . $_POST['inventoryNo'][$i] . "','" . $_POST['itemName'][$i] . "','" . $inventory_item_name_data . "','" . $_POST['categoryName'][$i] . "','" . $_POST['batch'][$i] . "' ,'" . $_POST['cost'][$i] . "','" . $_POST["quantity"][$i] . "','" . $_POST["amount"][$i] . "','" . $_POST["discount"][$i] . "','" . $_POST["discountValue"][$i] . "','" . $_POST["discountValue2"][$i] . "','" . $_POST["tax"][$i] . "','" . $_POST["taxValue"][$i] . "','" . $_POST["taxValue2"][$i] . "','" . $_POST["sellingPrice"][$i] . "','" . $_POST["expiryDate"][$i] . "', '0' ,'" . $_SESSION['User'] . "')";
            if ($obj->conn->query($sqlInsertItem) == TRUE) {
                header("location:inventory.php");
            } else {
                echo $obj->conn->error;
                $obj->conn->close();
                header("location:add-inventory.php");
            }
            $updateinventoryId = $updateinventoryId + 1;
        }
        header("location:inventory.php");
    }
}


/** 
 * =============================================================== *
 * 
 * 
 * ! Delete Inventory 
 * 
 * 
 * =============================================================== *
 */
if (isset($_GET["delete_inventory"])) {

    $itemId = $_GET["delete_inventory"];
    echo $inventoryId = $_GET["DeleteInventoryId"] ?? null;
    $where = array("inventory_id" => $inventoryId);
    $myData = $obj->select_record_where("inventory", $where);
    $count = 0;
    $my_array = array(
        'is_deleted' => '1'
    );
    foreach ($myData as $val) {
        if ($obj->update_record("inventory", $where, $my_array)) {
            //header("location:inventory.php");
        }
    }
    if ($obj->update_record("inventory_payment", $where, $my_array)) {
        header("location:inventory.php");
    }
    //$where = array('inventory_item_id' => $inventoryItemId);
    //$where1 = array('item_id' => $itemId);
}

/** 
 * =============================================================== *
 * 
 * 
 * * Inventory Dropndwon Data Selection
 * 
 * 
 * =============================================================== *
 */
if (isset($_REQUEST['itemId_1'])) {

    $item_id = $_REQUEST['itemId_1'];
    if ($item_id !== "") {

        // Get corresponding first name and
        // last name for that user id	
        $query = mysqli_query($obj->conn, "SELECT item_category FROM inventory_item WHERE inventory_item_id ='$item_id' AND is_deleted = 0 AND BusniessId =" . $_SESSION['User']);

        $row = mysqli_fetch_array($query);
        // Get the ServiceName


        // Get the Category Name
        $category_name = $row["item_category"];
    }

    // Store it in a array
    $result = ("$category_name");

    // Send in JSON encoded form
    $myJSON = ($result);
    echo $myJSON;
}

/** 
 * =============================================================== *
 * 
 * 
 * * Add Item
 * 
 * 
 * =============================================================== *
 */
if (isset($_POST["create_inventory_item"])) {
    $itemId = "SELECT MAX(inventory_item_id) AS max_item_id FROM inventory_item WHERE BusniessId = $_SESSION[User] ";
    $updateItemId = '';
    $query = mysqli_query($obj->conn, $itemId);
    while ($row = mysqli_fetch_array($query)) {
        $updateItemId = $row['max_item_id'];
    }
    $updateItemId = $updateItemId + 1;

    for ($i = 0; $i < count($_POST['itmeNo']); $i++) {
        $statusMsg = $errorMsg = $insertValuesSQL = $errorUpload = $errorUploadType = '';
        $fileNames = ($_FILES['itemImage']['name'][$i]);
        if (move_uploaded_file($_FILES["itemImage"]["tmp_name"][$i], './image/' . $fileNames)) {
            $sqlInsertItem = " 
                INSERT INTO inventory_item(inventory_item_id,item_id,item_name,item_category,item_supplier,item_manufacturer,item_type,item_depreciation_type,item_price,item_reorder_level,item_image,is_deleted,BusniessId) 
                VALUES ('" . $updateItemId . "', '" . $_POST['itmeNo'][$i] . "', '" . $_POST['itemName'][$i] . "','" . $_POST['itemCategory'][$i] . "', '" . $_POST['itemSupplier'][$i] . "','" . $_POST['itemManufacturer'][$i] . "','" . $_POST['itemType'][$i] . "','" . $_POST['itemTypeColumn1'][$i] . "','" . $_POST['itemPrice'][$i] . "' ,'" . $_POST['itemReorderLevel'][$i] . "','" . $fileNames . "', '0' ,'" . $_SESSION['User'] . "')";
            if ($obj->conn->query($sqlInsertItem) == TRUE) {
                header("location:items.php");
            } else {
                echo $obj->conn->error;
                $obj->conn->close();
                header("location:inventory-add-items.php");
            }
            $updateItemId = $updateItemId + 1;
        } else {
            echo 'Error in uploading file - ' . $_FILES['itemImage']['name'][$i] . '<br/>';
        }
    }
}


/**
 * =============================================================== *
 * 
 * 
 * * Delete Item
 * 
 * 
 * =============================================================== *
 */
if (isset($_GET["delete_inventory_item"])) {

    $itemId = $_GET["delete_inventory_item"];
    $inventoryItemId = $_GET["DeleteItemID"] ?? null;
    $where = array('inventory_item_id' => $inventoryItemId);
    $where1 = array('item_id' => $itemId);
    $my_array = array(
        'is_deleted' => '1'
    );
    if ($obj->update_record_multi("inventory_item", $where, $where1, $my_array)) {
        header("location:items.php");
    }
}


/**
 * =============================================================== *
 * 
 * 
 * * Update Item
 * 
 * 
 * =============================================================== *
 */
if (isset($_POST["update_inventory_item"])) {
    $getInventoryId = $_POST["inventoryItemNo"];
    $getItemId = $_POST["itemNo"];
    $whereInventoryItemId = array('inventory_item_id' => $getInventoryId);
    $whereItemId = array('item_id' => $getItemId);
    $my_array = array(
        'item_name' => $_POST["itemName"],
        'item_category' => $_POST["itemCategory"],
        'item_supplier' => $_POST["itemSupplier"],
        'item_manufacturer' => $_POST["itemManufacturer"],
        'item_type' => $_POST["itemType"],
        'item_depreciation_type' => $_POST["updateItemTypeColumn1"],
        'item_price' => $_POST["itemPrice"],
        'item_reorder_level' => $_POST["itemReorderLevel"],
        'item_image' => $_POST["itemImage"]
    );
    if ($obj->update_record("inventory_item", $whereInventoryItemId, $my_array)) {
        header("location:items.php");
    }
}


/** 
 * =============================================================== *
 * 
 * 
 * ? Create Supplier
 * 
 * 
 * =============================================================== *
 */
if (isset($_POST["add-supplier"])) {
    $supplierId = "SELECT MAX(supplier_id) AS max_supplier_id FROM supplier WHERE BusniessId = $_SESSION[User] ";
    $updatesupplierId = '';
    $query = mysqli_query($obj->conn, $supplierId);
    while ($row = mysqli_fetch_array($query)) {
        $updatesupplierId = $row['max_supplier_id'];
    }
    echo $updatesupplierId = $updatesupplierId + 1;
    $sqlInsert = "INSERT INTO supplier (supplier_id,supplier_name,supplier_contact,supplier_address,supplier_ntn,supplier_sla_date,supplier_created_date,is_deleted,BusniessId) VALUES ($updatesupplierId,'" . $_POST["supplierName"] . "','" . $_POST["supplierPhone"] . "','" . $_POST["supplierAddress"] . "','" . $_POST["supplierNTN"] . "','" . $_POST["supplierSLA"] . "', '" . $_POST["supplierCreated"] . "',' 0 ','" . $_SESSION['User'] . "')";
    if ($obj->conn->query($sqlInsert) == TRUE) {
        header("Location:inventory-suppliers.php");
    } else {
        echo $obj->conn->error;
        $obj->conn->close();
    }
}


/** 
 * =============================================================== *
 * 
 * 
 * ? Create Sub-Supplier
 * 
 * 
 * =============================================================== *
 */
if (isset($_POST["addSupplierName"])) {
    $subSupplierId = "SELECT MAX(supplier_id) AS max_subSupplier_id FROM supplier WHERE BusniessId = $_SESSION[User] ";
    $updatesubSupplierId = '';
    $query = mysqli_query($obj->conn, $subSupplierId);
    while ($row = mysqli_fetch_array($query)) {
        $updatesubSupplierId = $row['max_subSupplier_id'];
    }
    $updatesubSupplierId = $updatesubSupplierId + 1;
    $sqlInsert = "INSERT INTO supplier (supplier_id,supplier_name,is_deleted,BusniessId) VALUES ($updatesubSupplierId,'" . $_POST["addSupplier"] . "',' 0 ','" . $_SESSION['User'] . "')";
    if ($obj->conn->query($sqlInsert) == TRUE) {
        header("Location:inventory-add-items.php");
    } else {
        echo $obj->conn->error;
        $obj->conn->close();
    }
}
if (isset($_POST["addInventorySupplierName"])) {
    $subSupplierId = "SELECT MAX(supplier_id) AS max_subSupplier_id FROM supplier WHERE BusniessId = $_SESSION[User] ";
    $updatesubSupplierId = '';
    $query = mysqli_query($obj->conn, $subSupplierId);
    while ($row = mysqli_fetch_array($query)) {
        $updatesubSupplierId = $row['max_subSupplier_id'];
    }
    $updatesubSupplierId = $updatesubSupplierId + 1;
    $sqlInsert = "INSERT INTO supplier (supplier_id,supplier_name,is_deleted,BusniessId) VALUES ($updatesubSupplierId,'" . $_POST["addInventorySupplier"] . "',' 0 ','" . $_SESSION['User'] . "')";
    if ($obj->conn->query($sqlInsert) == TRUE) {
        header("Location:add-inventory.php");
    } else {
        echo $obj->conn->error;
        $obj->conn->close();
    }
}

/**
 * =============================================================== *
 * 
 * 
 * ! Delete Supplier
 * 
 * 
 * =============================================================== *
 */
if (isset($_GET["delete_supplier"])) {
    $id = $_GET["DeleteSupplierID"] ?? null;
    $where = array('supplier_id' => $id);
    $my_array = array(
        'is_deleted' => '1'
    );
    if ($obj->update_record("supplier", $where, $my_array)) {
        header("location:inventory-suppliers.php");
    }
}
if (isset($_POST["deleteSupplier"])) {
    $supp_id = $_POST["deleteSupplier"] ?? null;
    $where = array('supplier_id' => $supp_id);
    $my_array = array(
        'is_deleted' => '1'
    );
    if ($obj->update_record("supplier", $where, $my_array)) {
        header("location:inventory-add-items.php");
    }
}

/**
 * =============================================================== *
 * 
 * 
 * ? Update Supplier
 * \
 * 
 * =============================================================== *
 */

if (isset($_POST["updateSupplierID"])) {
    $s_id = $_POST["s_id"];
    $_POST["updateSupplierName"];
    $where = array("supplier_id" => $s_id);
    $my_array = array(
        'supplier_name' => $_POST["updateSupplierName"],
        'supplier_contact' => $_POST["updateSupplierPhone"],
        'supplier_address' => $_POST["updateSupplierAddress"],
        'supplier_ntn' => $_POST["updateSupplierNTN"],
        'supplier_sla_date' => $_POST["updateSupplierSLA"],
        'supplier_created_date' => $_POST["updateSupplierCreated"],
    );
    if ($obj->update_record("supplier", $where, $my_array)) {
        header("location:inventory-suppliers.php");
    }
}

/**
 * =============================================================== *
 * 
 * 
 * * Create Consumption
 * 
 * 
 * =============================================================== *
 */
if (isset($_POST["create_consumption_item"])) {
    //echo "hamza";
    $consumptionId = "SELECT MAX(consumption_id) AS max_consumption_id FROM consumption WHERE BusniessId = $_SESSION[User] ";
    $updateconsumptionId = '';
    $query = mysqli_query($obj->conn, $consumptionId);
    while ($row = mysqli_fetch_array($query)) {
        $updateconsumptionId = $row['max_consumption_id'];
    }
    $updateconsumptionId = $updateconsumptionId + 1;

    $consumptionItemId = "SELECT MAX(consumption_item_id) AS max_consumption_tem_id FROM consumption WHERE BusniessId = $_SESSION[User] ";
    $updateconsumptionItemId = '';
    $query = mysqli_query($obj->conn, $consumptionItemId);
    while ($row = mysqli_fetch_array($query)) {
        $updateconsumptionItemId = $row['max_consumption_item_id'];
    }
    $updateconsumptionItemId = $updateconsumptionItemId + 1;
    for ($i = 0; $i < count($_POST['itmeNo']); $i++) {
        $sqlInsertItem = "
                    INSERT INTO consumption (consumption_id,consumption_item_id,consumption_item_no,consumption_item,consumption_batch,consumption_quantity,consumption_type,consumption_reason,is_deleted,BusniessId) 
                    VALUES ('" . $updateconsumptionId . "','" . $updateconsumptionItemId . "', '" . $_POST['itmeNo'][$i] . "', '" . $_POST['itemConsumption'][$i] . "', '" . $_POST['itemBatch'][$i] . "','" . $_POST['itemQuantity'][$i] . "','" . $_POST['itemType'][$i] . "','" . $_POST['itemReason'][$i] . "','0','" . $_SESSION['User'] . "')";
        if ($obj->conn->query($sqlInsertItem) == TRUE) {
            header("location:inventory-consumptions.php");
        } else {
            echo $obj->conn->error;
            $obj->conn->close();
            header("location:add-inventory-consumptions.php");
        }
        $updateconsumptionId = $updateconsumptionId + 1;
    }
}
/**
 * =============================================================== *
 * 
 * 
 * ! Delete Consumption
 * 
 * 
 * =============================================================== *
 */
if (isset($_GET["delete_consumption"])) {
    $id = $_GET["DeleteConsumptionID"] ?? null;
    $where = array('consumption_id' => $id);
    $my_array = array(
        'is_deleted' => '1'
    );
    if ($obj->update_record("consumption", $where, $my_array)) {
        header("location:inventory-consumptions.php");
    }
}
/**
 * =============================================================== *
 * 
 * 
 * ?Update Consumption
 * 
 * 
 * =============================================================== *
 */

if (isset($_POST["update_consumption_item"])) {
    $c_id = $_POST["updateConsumptionId"];
    $where = array("consumption_id" => $c_id);
    $my_array = array(
        'consumption_item' => $_POST["itemConsumption"],
        'consumption_batch' => $_POST['itemBatch'],
        'consumption_quantity' => $_POST['itemQuantity'],
        'consumption_type' => $_POST['itemType'],
        'consumption_reason' => $_POST['itemReason']
    );
    if ($obj->update_record("consumption", $where, $my_array)) {
        header("location:inventory-consumptions.php");
    }
}




/** 
 * =============================================================== *
 * 
 * 
 * * Consumption Dropndwon Data Selection
 * 
 * 
 * =============================================================== *
 */
if (isset($_REQUEST['itemConsumption_1'])) {

    $item_id = $_REQUEST['itemConsumption_1'];
    $arr = array();
    if ($item_id !== "") {

        // Get corresponding first name and
        // last name for that user id	
        //$sql = mysqli_query($obj->conn, "SELECT inventory_batch FROM inventory WHERE inventory_item_name_id ='$item_id' AND is_deleted = 0 AND BusniessId =" . $_SESSION['User']);
        $sql = "SELECT inventory_batch FROM inventory WHERE inventory_item_name_id = '$item_id' AND is_deleted = 0 AND BusniessId =" . $_SESSION['User'];
        $arr = array();
        //$row = mysqli_fetch_array($query);
        $query = mysqli_query($obj->conn, $sql);
        while ($row = mysqli_fetch_assoc($query)) {
            $arr[] = $row['inventory_batch'];
        }
        //return $arr;
        // Get the Inventory Batch
        //$inventory_batch = $arr;
        //echo $inventory_batch;

        // Get the Inventory Quantity
    }

    // Store it in a array
    $result = ($arr);

    // Send in JSON encoded form
    $myJSON = json_encode($result);
    echo $myJSON;
}


/**
 * =============================================================== *
 * 
 * 
 * ? Create Category
 * 
 * 
 * =============================================================== *
 */
if (isset($_POST["addItemSubCategoryName"])) {
    $categoryId = "SELECT MAX(category_id) AS max_category_id FROM category WHERE BusniessId = $_SESSION[User] ";
    $updatecategoryId = '';
    $query = mysqli_query($obj->conn, $categoryId);
    while ($row = mysqli_fetch_array($query)) {
        $updatecategoryId = $row['max_category_id'];
    }
    $updatecategoryId = $updatecategoryId + 1;
    $sqlInsertItem = "
                    INSERT INTO category (category_id,category_name,is_deleted,BusniessId) 
                    VALUES ('" . $updatecategoryId . "', '" . $_POST['addItemSubCategoryName'] . "','0','" . $_SESSION['User'] . "')";
    if ($obj->conn->query($sqlInsertItem) == TRUE) {
        header("location:inventory-add-items.php");
    } else {
        echo $obj->conn->error;
        $obj->conn->close();
        header("location:inventory-add-items.php");
    }
}
/**
 * =============================================================== *
 * 
 * 
 * ! Delete Category
 * 
 * 
 * =============================================================== *
 */
if (isset($_POST["deleteCatyegor"])) {
    $cat_id = $_POST["deleteCatyegor"] ?? null;
    $where = array('category_id' => $cat_id);
    $my_array = array(
        'is_deleted' => '1'
    );
    if ($obj->update_record("category", $where, $my_array)) {
        header("location:inventory-add-items.php");
    }
}




/**
 * =============================================================== *
 * 
 * 
 * ? Create Manufacturer
 * 
 * 
 * =============================================================== *
 */
if (isset($_POST["addManufacturerName"])) {
    $manufacturerId = "SELECT MAX(manufacturer_id) AS max_manufacturer_id FROM manufacturer WHERE BusniessId = $_SESSION[User] ";
    $updatemanufacturerId = '';
    $query = mysqli_query($obj->conn, $manufacturerId);
    while ($row = mysqli_fetch_array($query)) {
        $updatemanufacturerId = $row['max_manufacturer_id'];
    }
    $updatemanufacturerId = $updatemanufacturerId + 1;
    $sqlInsertItem = "
                    INSERT INTO manufacturer (manufacturer_id,manufacturer_name,is_deleted,BusniessId) 
                    VALUES ('" . $updatemanufacturerId . "', '" . $_POST['addManufacturer'] . "','0','" . $_SESSION['User'] . "')";
    if ($obj->conn->query($sqlInsertItem) == TRUE) {
        header("location:inventory-add-items.php");
    } else {
        echo $obj->conn->error;
        $obj->conn->close();
        header("location:inventory-add-items.php");
    }
}
/**
 * =============================================================== *
 * 
 * 
 * ! Delete Manufacturer
 * 
 * 
 * =============================================================== *
 */
if (isset($_POST["deleteManufacturer"])) {
    $supp_id = $_POST["deleteManufacturer"] ?? null;
    $where = array('manufacturer_id' => $supp_id);
    $my_array = array(
        'is_deleted' => '1'
    );
    if ($obj->update_record("manufacturer", $where, $my_array)) {
        header("location:inventory-add-items.php");
    }
}

/**
 * =============================================================== *
 * *-----------------------------------------------------------*
 * 
 ***********************Inventory Module End***********************
 *
 * *-----------------------------------------------------------*
 * =============================================================== *
 */
//Expenses Report
if (isset($_POST["create_expenses_report"])) {

    for ($i = 0; $i < count($_POST['serviceNo']); $i++) {
        $c_id = $_POST['ExpensesCategory'][$i];
        $where = array("c_id" => $c_id);
        $where1 = array("is_deleted" => '0');
        $expenses_category_data = $obj->select_record_where_more("expenses_category_list", $where, $where1);
        $s_id = $_POST['SubCategory'][$i];
        $wheres = array("s_id" => $s_id);
        $wheres1 = array("is_deleted" => '0');
        $expenses_subcategory_data = $obj->select_record_where_more("expenses_subcategory_list", $wheres, $wheres1);

        $expensesReportId = "SELECT MAX(voucher_id) AS max_voucher_id FROM expenses_report_list WHERE BusniessId = $_SESSION[User] ";
        $updateExpensesReportId = '';
        $query = mysqli_query($obj->conn, $expensesReportId);
        while ($row = mysqli_fetch_array($query)) {
            $updateExpensesReportId = $row['max_voucher_id'];
        }
        $updateExpensesReportId = $updateExpensesReportId + 1;

        $sqlInsertItem = "
                    INSERT INTO expenses_report_list (voucher_id,expenses_report_list_id,expenses_category,expenses_sub_category,description,expenses_amount,expenses_dateTime,expenses_type,expenses_payment_mode,BusniessId) 
                    VALUES ($updateExpensesReportId,'" . $_POST['serviceNo'][$i] . "', '" . $expenses_category_data['Category'] . "', '" . $expenses_subcategory_data['subCategory'] . "','" . $_POST['Description'][$i] . "','" . $_POST['ExpensesAmount'][$i] . "','" . $_POST['ExpensesDateTime'][$i] . "','" . $_POST['ExpensesType'][$i] . "','" . $_POST['ExpensesPaymentMode'][$i] . "','" . $_SESSION['User'] . "')";
        if ($obj->conn->query($sqlInsertItem) == TRUE) {
            header("location:expenses.php");
        } else {
            echo $obj->conn->error;
            $obj->conn->close();
            header("location:expenses.php");
        }
    }
}

//Update Expenses Report
if (isset($_POST["update_expenses_report"])) {
    echo $_POST["ExpensesCategory"];
    // if ($_POST["update_expenses_id"]) {
    //     $where = array("voucher_id" => $_POST["update_expenses_id"]);
    //     $my_array = array(
    //         'expenses_category' => $_POST["ExpensesCategory"],
    //         'expenses_sub_category' => $_POST["SubCategory"],
    //         'description' => $_POST["Description"],
    //         'expenses_amount' => $_POST["ExpensesAmount"],
    //         'expenses_dateTime' => $_POST["ExpensesDateTime"],
    //         'expenses_type' => $_POST["ExpensesType"],
    //         'expenses_payment_mode' => $_POST["ExpensesPaymentMode"]
    //     );
    //     //if ($obj->update_record("expenses_report_list", $where, $my_array)) {
    //         //header("location:expenses.php");
    //     //}
    // }
}

//Delete Expenses List
if (isset($_GET["delete_expenses_list"])) {
    $id = $_GET["ID"] ?? null;
    $where = array('voucher_id' => $id);
    $my_array = array(
        'is_deleted' => '1'
    );
    if ($obj->update_record("expenses_report_list", $where, $my_array)) {
        header("location:expenses.php");
    }
    // if ($obj->delete_record("expenses_report_list", $where)) {
    //     header("location:expenses.php");
    // }
}

//Add Expenses Cateory
if (isset($_POST["add_expenses_category_list"])) {
    $category =  $_POST["category"];
    $sql = "SELECT c_id, Category,BusniessId from expenses_category_list WHERE Category = '$category' AND is_deleted = 0 AND BusniessId = " . $_SESSION['User'] . "";
    $query = mysqli_query($obj->conn, $sql);
    while ($row = mysqli_fetch_array($query)) {
        $category_id = $row['c_id'];
        $categoryName = $row['Category'];
        $busniessId = $row['BusniessId'];
    }
    if ($category == $categoryName && $busniessId == $_SESSION['User']) {
        $subCategoryId = "SELECT MAX(s_id) AS max_subCategory_id FROM expenses_subcategory_list WHERE BusniessId = $_SESSION[User] ";
        $updateSubCategoryId = '';
        $query = mysqli_query($obj->conn, $subCategoryId);
        while ($row = mysqli_fetch_array($query)) {
            $updateSubCategoryId = $row['max_subCategory_id'];
        }
        $updateSubCategoryId = $updateSubCategoryId + 1;
        $sqlInsertSubCategory = "INSERT INTO expenses_subcategory_list (s_id,subCategory, c_id, BusniessId) VALUES ($updateSubCategoryId,'" . $_POST["subCategory"] . "','" . $category_id . "','" . $_SESSION['User'] . "')";
        if ($obj->conn->query($sqlInsertSubCategory) == TRUE) {
            header("location:expenses-category.php");
        } else {
            echo $obj->conn->error;
            $obj->conn->close();
        }
    } else {
        $sqlInsertCategory = "INSERT INTO expenses_category_list (c_id,Category,BusniessId) VALUES ($updateCategoryId,'" . $_POST["category"] . "','" . $_SESSION['User'] . "')";
        if ($obj->conn->query($sqlInsertCategory) == TRUE) {
            $sqlInsertSubCategory = "INSERT INTO expenses_subcategory_list (s_id,subCategory, c_id, BusniessId) VALUES ($updateSubCategoryId,'" . $_POST["subCategory"] . "','" . $category_id . "','" . $_SESSION['User'] . "')";
            if ($obj->conn->query($sqlInsertSubCategory) == TRUE) {
                header("location:expenses-category.php");
            } else {
                echo $obj->conn->error;
                $obj->conn->close();
            }
        } else {
            echo $obj->conn->error;
            $obj->conn->close();
        }
    }
}

//Update Expenses Category
if (isset($_POST["update_expenses_category_list"])) {
    if (isset($_POST["expensesCategoryId"])) {
        $where = array("c_id" => $_POST["expensesCategoryId"]);
        $my_array = array(
            'Category' => $_POST["category"],
        );
        if ($obj->update_record("expenses_category_list", $where, $my_array)) {
            if (isset($_POST["expensesSubCategoryId"])) {
                $where = array("c_id" => $_POST["expensesSubCategoryId"]);
                $my_array = array(
                    'subCategory' => $_POST["subCategory"],
                );
                if ($obj->update_record("expenses_subcategory_list", $where, $my_array)) {
                    header("location:expenses-category.php");
                }
            }
        }
    }
}

if (isset($_POST["addCategoryName"])) {
    $categoryId = "SELECT MAX(c_id) AS max_category_id FROM expenses_category_list WHERE BusniessId = $_SESSION[User] ";
    $updateCategoryId = '';
    $query = mysqli_query($obj->conn, $categoryId);
    while ($row = mysqli_fetch_array($query)) {
        $updateCategoryId = $row['max_category_id'];
    }
    echo $updateCategoryId = $updateCategoryId + 1;
    $sqlInsertAddCategory = "INSERT INTO expenses_category_list (c_id,Category,BusniessId) VALUES ($updateCategoryId,'" . $_POST["addCategory"] . "','" . $_SESSION['User'] . "')";
    if ($obj->conn->query($sqlInsertAddCategory) == TRUE) {
        header("Location:add-expenses-category.php");
    } else {
        echo $obj->conn->error;
        $obj->conn->close();
    }
}

if (isset($_GET["delete_subCategory"])) {
    $id = $_GET["subCategoryId"] ?? null;
    $where = array('s_id' => $id);
    $my_array = array(
        'is_deleted' => '1'
    );
    //echo $id;
    if ($obj->update_record("expenses_subcategory_list", $where, $my_array)) {
        header("location:expenses-category.php");
    }
    // if ($obj->delete_record("expenses_report_list", $where)) {
    //     header("location:expenses.php");
    // }
}
// $lastInsertId = mysqli_insert_id($obj->conn);
// for ($i = 0; $i < count($_POST['serviceNo']); $i++) {
//     $sqlInsertItem = "
//     INSERT INTO invoice_service_Item (invoice_id, service_no, service_name, service_price, service_discount,service_tax ,service_final_amount,BusniessId) 
//     VALUES ('".$lastInsertId."', '".$_POST['serviceNo'][$i]."', '".$_POST['serviceName'][$i]."', '".$_POST['quantity'][$i]."', '".$_POST['discount'][$i]."','".$_POST['tax'][$i]."', '".$_POST['total'][$i]."','".$_SESSION['User']."')";			
//     if($obj->conn->query($sqlInsertItem) == TRUE){
//         header("location:invoice.php");
//     } 
// }

if (isset($_POST["CustomerName"])) {
    $cname = $_POST["CustomerName"];
    $query  = "SELECT CustomerID from add_customers where CustomerName = '$cname' AND is_deleted = 0 AND BusniessId =" . $_SESSION['User'];
    $result = mysqli_query($obj->conn, $query);
    while ($row = mysqli_fetch_array($result)) {
        $_SESSION['Customerid'] = $row["CustomerID"];
    }
}


if (isset($_POST['query'])) {
    $query = "SELECT * FROM add_busniess_account WHERE BusniessName LIKE '{$_POST['query']}%' LIMIT 100";
    $result = mysqli_query($obj->conn, $query);

    if (mysqli_num_rows($result) > 0) {
        while ($res = mysqli_fetch_array($result)) {
            echo $res['BusniessName'] . "<br/>";
        }
    } else {
        echo "<div class='alert alert-danger mt-3 text-center' role='alert'>Name not found</div>";
    }
}

//appointment update code

if (isset($_POST['update_appointment'])) {
    $rowid = $_POST["appointment_row_id"];
    $appointmentid = $_POST["appointment_id"];
    $sql = "UPDATE `appointment` SET `start_date` = '{$updated_start_datetime}', `end_date` = '{$updated_end_datetime}', `appointment_date` = '{$updated_appointment_date}' ,`appointment_customer_id` = '{$appointment_customer_id}',`appointment_customer_name` = '{$appointment_customer_name}', `appointment_specialist_name` = '{$appointment_specialist_name}', `appointment_service_id` = '{$appointment_service_name}', `appointment_comment` = '{$updated_appointment_comment}', `BusniessId` = '{$_SESSION['User']}' where `appointment_customer_id` = $appointmentid AND `id` =   $rowid AND BusniessID = '{$_SESSION['User']}'";
    if ($obj->conn->query($sql) == TRUE) {
        header("Location:scheduling.php");
    } else {
        echo $obj->conn->error;
    }
}

if (isset($_POST['id-check'])) {
    $sqlInsertAddCategory = "INSERT INTO id_check(name,BusniessId) VALUES ('" . $_POST["name"] . "','" . $_SESSION['User'] . "')";
    if ($obj->conn->query($sqlInsertAddCategory) == TRUE) {
        $lastInsertId = mysqli_insert_id($obj->conn);
        //echo $lastInsertId;
        //header("Location:add-expenses-category.php");
    } else {
        echo $obj->conn->error;
        $obj->conn->close();
    }
    // $sql = "SELECT * FROM id_check";
    // $query = mysqli_query($obj->conn, $sql);
    // while ($row = mysqli_fetch_array($query)) {
    //     $lastInsertId = mysqli_insert_id($obj->conn);
    //     echo $lastInsertId;
    //     if ($row['BusniessId'] !=  $_SESSION['User']) {
    //         echo $row['name'];
    //     }
    // }
}

if (isset($_REQUEST['userid_1'])) {

    $user_id = $_REQUEST['userid_1'];
    if ($user_id !== "") {

        // Get corresponding first name and
        // last name for that user id	
        $query = mysqli_query($obj->conn, "SELECT ServiceName,Price,
            Discount,DiscountType,Tax,TaxType FROM pricing_list WHERE ServiceName ='$user_id' AND is_deleted = 0 AND BusniessId =" . $_SESSION['User']);

        $row = mysqli_fetch_array($query);
        // Get the ServiceName


        // Get the Price
        $first_name = $row["Price"];

        // Get the Discount
        $last_name = $row["Discount"];

        //Get the DiscountType
        $discount_type = $row["DiscountType"];

        // Get the Tax
        $Tax = $row["Tax"];

        //Get the TaxType
        $tax_type = $row["TaxType"];
    }

    // Store it in a array
    $result = array("$first_name", "$last_name", "$discount_type", "$Tax", "$tax_type");

    // Send in JSON encoded form
    $myJSON = json_encode($result);
    echo $myJSON;
}
