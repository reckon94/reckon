<?php
include "action.php";
$obj->checkLoggedIn();
//require_once('db-connect.php');

$schedules = $obj->conn->query("SELECT * FROM `appointment` where is_deleted = 0 and BusniessId = $_SESSION[User]");
$sched_res = [];

foreach ($schedules->fetch_all(MYSQLI_ASSOC) as $row) {
    $row['sdate'] = date("F d, Y h:i A", strtotime($row['start_date']));
    $row['edate'] = date("F d, Y h:i A", strtotime($row['end_date']));
    $sched_res[$row['id']] = $row;
}
if (isset($conn)) $conn->close();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Reckon - Scheduling List Page</title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/r" href="assets/img/r.png">

    <!-- Boxicons CDN Link -->
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="assets/css/font-awesome.min.css">
    <!-- <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" /> -->

    <!-- Feathericon CSS -->
    <link rel="stylesheet" href="assets/css/feathericon.min.css">

    <!-- Full Calander CSS -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.0/main.min.css">
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous"> -->

    <!-- Date Time Picker -->
    <link rel="stylesheet" href="assets/css/bootstrap-datetimepicker.min.css">

    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/1.9.1/jquery.js"></script> -->
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script> -->


    <!-- Main CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <?php include "style.php"; ?>


</head>

<body>

    <!-- Main Wrapper -->
    <div class="main-wrapper">

        <!-- Sidebar Satrt -->
        <?php require 'assets/sidebar/sidebar.php'; ?>
        <!-- Sidebar Satrt End -->

        <!-- Page Wrapper -->
        <div class="page-wrapper">
            <div class="content container-fluid">

                <!-- Header -->
                <?php include("upper-header.php"); ?>
                <!-- Header End -->

                <!-- Tab -->
                <div class="row">
                    <div class="col-md-12">
                        <div>
                            <div>
                                <ul class="nav nav-tabs nav-tabs-bottom">
                                    <li class="nav-item"><a class="nav-link active" href="#bottom-tab1" data-toggle="tab">Tickets</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#bottom-tab2" data-toggle="tab">Appointments</a></li>
                                </ul>
                                <?php
                                $where = array("SpecialistUser" => 'Appointment');
                                $specialistuser = $obj->select_record("add_user", $where);
                                ?>
                                <div class="tab-content">
                                    <div class="tab-pane show active" id="bottom-tab1">
                                        <div class="row">
                                            <!-- <div class="col-lg-2 form-group">
                                                <input type="id" id="myInput" onkeyup="myFunction()" class="form-control" placeholder="Search for Token..">
                                            </div> -->
                                            <form action="scheduling.php" class="form-group" method="POST" style="display: flex;">
                                                <div class="col-lg-7 auto">
                                                    <div class="form-group">
                                                        <select name="ticket-specialist-name" class="form-control">
                                                            <?php
                                                            $where = array("is_deleted" => '0');
                                                            $where1 = array("SpecialistUser" => 'Tickets');
                                                            $myrow = $obj->select_record_where_more("add_user", $where, $where1);
                                                            foreach ($myrow as $specialistuser) {

                                                            ?>
                                                                <option value="<?php echo $specialistuser["Name"]; ?>"><?php echo $specialistuser["Name"]; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-7">
                                                    <input type="date" class="form-control" value="<?= date('Y-m-d') ?>" name="ticket-date" placeholder="Search for date" required>
                                                </div>
                                                <div>
                                                    <button class="btn bg-primary" style="color: #fff;" name="filter-ticket-data" type="submit"> Apply </button>
                                                </div>
                                            </form>
                                            <div class="col-lg-3 text-right ml-auto">
                                                <div class="btn-group" role="group" aria-label="Basic example">
                                                    <button type="button" class="btn bg-primary" style="color:#fff;">Print</button>

                                                    <?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("Scheduling", "Create") == true) { ?>
                                                        <!-- <a href="#" class="btn bg-light btn-sm" style="color:#888;" data-toggle="modal" data-target="#add_leave">Leave</a> -->
                                                        <button type="button" class="btn bg-light" data-toggle="modal" data-target="#add_event">Add Ticket</button>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>

                                        <!---Card Info--->
                                        <div class="row">
                                            <div class="col mx-1">
                                                <div class="card" style="box-shadow: 10px 10px 5px blue;">
                                                    <div class="card-body">
                                                        <div class="dash-widget-info">
                                                            <span style="font-size: 25px;">Total</span>
                                                            <?php
                                                            $where = array("ticket_date" =>  date('Y-m-d'));
                                                            $totalTickets = $obj->count_record("ticket", $where);
                                                            ?>
                                                            <span style="float: right; display:inline-block;" class="mt-2 bold"><?php echo $totalTickets; ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col mx-1">
                                                <div class="card" style="box-shadow: 10px 10px 5px yellow;">
                                                    <div class="card-body">
                                                        <div class="dash-widget-info">
                                                            <span style="font-size: 25px;">Waiting</span>
                                                            <?php
                                                            $where = array("ticket_status" => 'waiting');
                                                            $totalWaitingTickets = $obj->count_record("ticket", $where);
                                                            ?>
                                                            <span style="float: right; display:inline-block;" class="mt-2 bold"><?php echo $totalWaitingTickets; ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col mx-1">
                                                <div class="card" style="box-shadow: 10px 10px 5px lightblue;">
                                                    <div class="card-body">
                                                        <div class="dash-widget-info">
                                                            <span style="font-size: 25px;">InProcess</span>
                                                            <?php
                                                            $where = array("ticket_status" => 'inprocess');
                                                            $totalProcessTickets = $obj->count_record("ticket", $where);
                                                            ?>
                                                            <span style="float: right; display:inline-block;" class="mt-2 bold"><?php echo $totalProcessTickets; ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col mx-1">
                                                <div class="card" style="box-shadow: 10px 10px 5px green;">
                                                    <div class="card-body">
                                                        <div class="dash-widget-info">
                                                            <span style="font-size: 25px;">Completed</span>
                                                            <?php
                                                            $where = array("ticket_status" => 'completed');
                                                            $totalCompletedTickets = $obj->count_record("ticket", $where);
                                                            ?>
                                                            <span style="float: right; display:inline-block;" class="mt-2 bold"><?php echo $totalCompletedTickets; ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col mx-1">
                                                <div class="card" style="box-shadow: 10px 10px 5px red;">
                                                    <div class="card-body">
                                                        <div class="dash-widget-info">
                                                            <span style="font-size: 25px;">No Show</span>
                                                            <?php
                                                            $where = array("ticket_status" => 'noshow');
                                                            $totalNotShowTickets = $obj->count_record("ticket", $where);
                                                            ?>
                                                            <span style="float: right; display:inline-block;" class="mt-2 bold"><?php echo $totalNotShowTickets; ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!---Card Info--->

                                        <!-- Page Content -->
                                        <div class="row">

                                            <!-- Calendar -->
                                            <div class="col-md-12 col-lg-12 col-xl-12">
                                                <?php
                                                if (isset($_POST["filter-ticket-data"])) {
                                                ?>
                                                    <div class="card">
                                                        <div class="card-body">
                                                            <div class="table-responsive">
                                                                <table id="myTable" class="table table-striped table-bordered">
                                                                    <thead>
                                                                        <tr>
                                                                            <th style="background-color: #fff; width:10px; text-align:center;">Token</th>
                                                                            <th>Customer Id</th>
                                                                            <th>Customer Name</th>
                                                                            <th>Customer Phone</th>
                                                                            <th>Service Name</th>
                                                                            <th>Service Amount</th>
                                                                            <th>Status</th>
                                                                            <th>Specialist</th>
                                                                            <th>Createdat</th>
                                                                            <th>Createdby</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <?php $rows = 50;
                                                                        for ($i = 1; $i <= $rows; $i++) {
                                                                        ?>
                                                                            <tr class="table-bordered" data-id="<?php echo $i; ?>">
                                                                                <?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("Scheduling", "Create") == true) { ?>
                                                                                    <td style="background-color: #fff; width:10px; text-align:center;" data-id="<?php echo $i; ?>"><?php echo $i; ?></td>
                                                                                <?php } ?>
                                                                                <?php $sql = "SELECT * FROM ticket WHERE  ticket_date = '" . $_POST["ticket-date"] . "' AND ticket_specialist_name = '" . $_POST["ticket-specialist-name"] . "' and BusniessId = $_SESSION[User] ";
                                                                                $query = mysqli_query($obj->conn, $sql);
                                                                                while ($row = mysqli_fetch_assoc($query)) {
                                                                                    $where = array("CustomerID" => $row['ticket_customer_id']);
                                                                                    $wheres = array("ID" => $row['ticket_service_id']);
                                                                                    $ticketcustomerdata = $obj->select_record("add_customers", $where);
                                                                                    $ticketservicedata = $obj->select_record("pricing_list", $wheres); ?>
                                                                                    <?php if ($row['token_id'] == $i) { ?>
                                                                                        <td style="background-color: blue; color:#fff;" data-id="<?php echo $i; ?>"><?php echo $ticketcustomerdata['CustomerID']; ?></td>
                                                                                        <td style="background-color: blue; color:#fff;" data-id="<?php echo $i; ?>"><?php echo $ticketcustomerdata['CustomerName']; ?></td>
                                                                                        <td style="background-color: blue; color:#fff;" data-id="<?php echo $i; ?>"><?php echo $ticketcustomerdata['Phone']; ?></td>
                                                                                        <td style="background-color: blue; color:#fff;" data-id="<?php echo $i; ?>"><?php echo $ticketservicedata['ServiceName']; ?></td>
                                                                                        <td style="background-color: blue; color:#fff;" data-id="<?php echo $i; ?>"><?php echo $ticketservicedata['Price']; ?></td>
                                                                                        <td style="background-color: blue; color:#fff;" data-id="<?php echo $i; ?>"><?php echo $row['ticket_specialist_name']; ?></td>
                                                                                        <td style="background-color: blue; color:#fff;" data-id="<?php echo $i; ?>"><?php echo $row['ticket_specialist_name']; ?></td>
                                                                                        <td style="background-color: blue; color:#fff;" data-id="<?php echo $i; ?>"><?php echo $row['createdat']; ?></td>
                                                                                        <td style="background-color: blue; color:#fff;" data-id="<?php echo $i; ?>"><?php echo $row['ticket_customer_name']; ?></td>
                                                                                <?php }
                                                                                } ?>
                                                                            </tr>
                                                                        <?php
                                                                        } ?>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php } else { ?>
                                                    <div class="card">
                                                        <div class="card-body">
                                                            <div class="table-responsive">
                                                                <table id="myTable" class="table table-striped table-bordered">
                                                                    <thead>
                                                                        <tr>
                                                                            <th style="background-color: #fff; width:10px; text-align:center;">Token</th>
                                                                            <th>Customer Id</th>
                                                                            <th>Customer Name</th>
                                                                            <th>Customer Phone</th>
                                                                            <th>Service Name</th>
                                                                            <th>Service Amount</th>
                                                                            <th>Specialist</th>
                                                                            <th>Createdat</th>
                                                                            <th>Createdby</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody id="testTable">
                                                                        <?php
                                                                        $row = 50;
                                                                        $ticketids = [];
                                                                        //var_dump($ticketids);
                                                                        for ($i = 1; $i <= $row; $i++) {
                                                                        ?>
                                                                            <tr class="table-bordered">
                                                                                <?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("Scheduling", "Create") == true) { ?>
                                                                                    <td style="background-color: #fff; width:10px; text-align:center;" data-id="<?php echo $i; ?>"><?php echo $i; ?></td>
                                                                                <?php } ?>
                                                                                <?php
                                                                                $sql = "SELECT * FROM ticket where ticket_date = '" . date('Y-m-d') . "' and BusniessId = $_SESSION[User]";
                                                                                $query = mysqli_query($obj->conn, $sql);
                                                                                while ($ticket = mysqli_fetch_assoc($query))
                                                                                    if ($ticket['token_id'] == $ticketids[$row] = $i) {
                                                                                ?>
                                                                                    <?php if ($ticket['ticket_status'] == 'completed') { ?>
                                                                                        <?php
                                                                                            $where = array("CustomerID" => $ticket['ticket_customer_id']);
                                                                                            $wheres = array("ID" => $ticket['ticket_service_id']);
                                                                                            $ticketcustomerdata = $obj->select_record("add_customers", $where);
                                                                                            $ticketservicedata = $obj->select_record("pricing_list", $wheres);
                                                                                        ?>
                                                                                        <td style="background-color: #fff; width:10px; text-align:center; display:none;" data-id="<?php echo $i; ?>"><?php echo $i; ?></td>
                                                                                        <td style="background-color: green; color: yellow; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticketcustomerdata['CustomerID']; ?></td>
                                                                                        <td style="background-color: green; color: yellow; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticketcustomerdata['CustomerName']; ?></td>
                                                                                        <td style="background-color: green; color: yellow; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticketcustomerdata['Phone']; ?></td>
                                                                                        <td style="background-color: green; color: yellow; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticketservicedata['ServiceName']; ?></td>
                                                                                        <td style="background-color: green; color: yellow; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticketservicedata['Price']; ?></td>
                                                                                        <td style="background-color: green; color: yellow; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticket['ticket_specialist_name']; ?></td>
                                                                                        <td style="background-color: green; color: yellow; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticket['createdat']; ?></td>
                                                                                        <td style="background-color: green; color: yellow; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticket['ticket_customer_name']; ?></td>
                                                                                    <?php } else if ($ticket['ticket_status'] == 'inprocess') { ?>
                                                                                        <?php
                                                                                            $where = array("CustomerID" => $ticket['ticket_customer_id']);
                                                                                            $wheres = array("ID" => $ticket['ticket_service_id']);
                                                                                            $ticketcustomerdata = $obj->select_record("add_customers", $where);
                                                                                            $ticketservicedata = $obj->select_record("pricing_list", $wheres);
                                                                                        ?>
                                                                                        <td style="background-color: skyblue; color:#fff; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticketcustomerdata['CustomerID']; ?></td>
                                                                                        <td style="background-color: skyblue; color:#fff; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticketcustomerdata['CustomerName']; ?></td>
                                                                                        <td style="background-color: skyblue; color:#fff; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticketcustomerdata['Phone']; ?></td>
                                                                                        <td style="background-color: skyblue; color:#fff; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticketservicedata['ServiceName']; ?></td>
                                                                                        <td style="background-color: skyblue; color:#fff; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticketservicedata['Price']; ?></td>
                                                                                        <td style="background-color: skyblue; color:#fff; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticket['ticket_specialist_name']; ?></td>
                                                                                        <td style="background-color: skyblue; color:#fff; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticket['createdat']; ?></td>
                                                                                        <td style="background-color: skyblue; color:#fff; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticket['ticket_customer_name']; ?></td>
                                                                                    <?php } else if ($ticket['ticket_status'] == 'waiting') { ?>
                                                                                        <?php
                                                                                            $where = array("CustomerID" => $ticket['ticket_customer_id']);
                                                                                            $wheres = array("ID" => $ticket['ticket_service_id']);
                                                                                            $ticketcustomerdata = $obj->select_record("add_customers", $where);
                                                                                            $ticketservicedata = $obj->select_record("pricing_list", $wheres);
                                                                                        ?>
                                                                                        <td style="background-color: yellow; color: green; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticketcustomerdata['CustomerID']; ?></td>
                                                                                        <td style="background-color: yellow; color: green; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticketcustomerdata['CustomerName']; ?></td>
                                                                                        <td style="background-color: yellow; color: green; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticketcustomerdata['Phone']; ?></td>
                                                                                        <td style="background-color: yellow; color: green; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticketservicedata['ServiceName']; ?></td>
                                                                                        <td style="background-color: yellow; color: green; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticketservicedata['Price']; ?></td>
                                                                                        <td style="background-color: yellow; color: green; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticket['ticket_specialist_name']; ?></td>
                                                                                        <td style="background-color: yellow; color: green; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticket['createdat']; ?></td>
                                                                                        <td style="background-color: yellow; color: green; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticket['ticket_customer_name']; ?></td>
                                                                                    <?php } else if ($ticket['ticket_status'] == 'noshow') { ?>
                                                                                        <?php
                                                                                            $where = array("CustomerID" => $ticket['ticket_customer_id']);
                                                                                            $wheres = array("ID" => $ticket['ticket_service_id']);
                                                                                            $ticketcustomerdata = $obj->select_record("add_customers", $where);
                                                                                            $ticketservicedata = $obj->select_record("pricing_list", $wheres);
                                                                                        ?>
                                                                                        <td style="background-color: red; color: yellow; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticketcustomerdata['CustomerID']; ?></td>
                                                                                        <td style="background-color: red; color: yellow; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticketcustomerdata['CustomerName']; ?></td>
                                                                                        <td style="background-color: red; color: yellow; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticketcustomerdata['Phone']; ?></td>
                                                                                        <td style="background-color: red; color: yellow; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticketservicedata['ServiceName']; ?></td>
                                                                                        <td style="background-color: red; color: yellow; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticketservicedata['Price']; ?></td>
                                                                                        <td style="background-color: red; color: yellow; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticket['ticket_specialist_name']; ?></td>
                                                                                        <td style="background-color: red; color: yellow; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticket['createdat']; ?></td>
                                                                                        <td style="background-color: red; color: yellow; font-weight: bold;" data-id-row="<?php echo $i; ?>"><?php echo $ticket['ticket_customer_name']; ?></td>
                                                                                    <?php } ?>
                                                                                <?php } ?>
                                                                            </tr>
                                                                        <?php
                                                                        }
                                                                        ?>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                            <!-- /Calendar -->
                                        </div>
                                        <!-- /Page Content -->
                                    </div>
                                    <div class="tab-pane" id="bottom-tab2">
                                        <div class="row">
                                            <!-- <div class="col-lg-2 form-group">
                                                <input type="id" id="myInput" onkeyup="myFunction()" class="form-control" placeholder="Search for Token..">
                                            </div> -->
                                            <form action="scheduling.php" class="form-group" method="POST" style="display: flex;">
                                                <div class="col-lg-7 auto">
                                                    <div class="form-group">
                                                        <select name="ticket-specialist-name" class="form-control">
                                                            <?php
                                                            $where = array("is_deleted" => '0');
                                                            $where1 = array("SpecialistUser" => 'Appointment');
                                                            $myrow = $obj->select_record_where_more("add_user", $where, $where1);
                                                            foreach ($myrow as $specialistuser) {

                                                            ?>
                                                                <option value="<?php echo $specialistuser["Name"]; ?>"><?php echo $specialistuser["Name"]; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-7">
                                                    <input type="date" class="form-control" value="<?= date('Y-m-d') ?>" name="ticket-date" placeholder="Search for date" required>
                                                </div>
                                                <div>
                                                    <button class="btn bg-primary" style="color: #fff;" name="filter-ticket-data" type="submit"> Apply </button>
                                                </div>
                                            </form>
                                            <div class="col-lg-3 text-right ml-auto">
                                                <div class="btn-group" role="group" aria-label="Basic example">
                                                    <button type="button" class="btn bg-primary" style="color:#fff;">Print</button>
                                                    <?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("Scheduling", "Create") == true) { ?>
                                                        <!-- <a href="#" class="btn bg-primary btn-sm" style="color:#fff;" data-toggle="modal" data-target="#add_appointment">Add Appointment</a> -->
                                                        <button type="button" class="btn bg-light" data-toggle="modal" data-target="#add_appointment">Add Appointment</button>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>

                                        <!---Card Info--->
                                        <div class="row">
                                            <div class="col mx-1">
                                                <div class="card" style="box-shadow: 10px 10px 5px blue;">
                                                    <div class="card-body">
                                                        <div class="dash-widget-info">
                                                            <span style="font-size: 25px;">Total</span>
                                                            <?php
                                                            $where = array("ticket_date" =>  date('Y-m-d'));
                                                            $totalTickets = $obj->count_record("ticket", $where);
                                                            ?>
                                                            <span style="float: right; display:inline-block;" class="mt-2 bold"><?php echo $totalTickets; ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col mx-1">
                                                <div class="card" style="box-shadow: 10px 10px 5px yellow;">
                                                    <div class="card-body">
                                                        <div class="dash-widget-info">
                                                            <span style="font-size: 25px;">Waiting</span>
                                                            <?php
                                                            $where = array("ticket_status" => 'waiting');
                                                            $totalWaitingTickets = $obj->count_record("ticket", $where);
                                                            ?>
                                                            <span style="float: right; display:inline-block;" class="mt-2 bold"><?php echo $totalWaitingTickets; ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col mx-1">
                                                <div class="card" style="box-shadow: 10px 10px 5px lightblue;">
                                                    <div class="card-body">
                                                        <div class="dash-widget-info">
                                                            <span style="font-size: 25px;">InProcess</span>
                                                            <?php
                                                            $where = array("ticket_status" => 'inprocess');
                                                            $totalProcessTickets = $obj->count_record("ticket", $where);
                                                            ?>
                                                            <span style="float: right; display:inline-block;" class="mt-2 bold"><?php echo $totalProcessTickets; ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col mx-1">
                                                <div class="card" style="box-shadow: 10px 10px 5px green;">
                                                    <div class="card-body">
                                                        <div class="dash-widget-info">
                                                            <span style="font-size: 25px;">Completed</span>
                                                            <?php
                                                            $where = array("ticket_status" => 'completed');
                                                            $totalCompletedTickets = $obj->count_record("ticket", $where);
                                                            ?>
                                                            <span style="float: right; display:inline-block;" class="mt-2 bold"><?php echo $totalCompletedTickets; ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col mx-1">
                                                <div class="card" style="box-shadow: 10px 10px 5px red;">
                                                    <div class="card-body">
                                                        <div class="dash-widget-info">
                                                            <span style="font-size: 25px;">No Show</span>
                                                            <?php
                                                            $where = array("ticket_status" => 'noshow');
                                                            $totalNotShowTickets = $obj->count_record("ticket", $where);
                                                            ?>
                                                            <span style="float: right; display:inline-block;" class="mt-2 bold"><?php echo $totalNotShowTickets; ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!---Card Info--->

                                        <!-- Breadcrumb -->
                                        <!-- <div class="container-fluid">
                                            <div class="row align-items-center mb-3">
                                                <div class="col">
                                                    <h2>Calendar</h2>
                                                </div>
                                                <div class="col-auto text-right float-right ml-auto">
                                                    <a href="#" class="btn bg-primary btn-sm" style="color:#fff;" data-toggle="modal" data-target="#add_appointment">Add Appointment</a>
                                                </div>
                                            </div>
                                        </div> -->
                                        <!-- /Breadcrumb -->

                                        <!-- Calendar -->
                                        <div class="conatiner">
                                            <div class="row pb-4">
                                                <div class="col-md-8">
                                                    <div id="calendar"></div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="card rounded-0 shadow">
                                                        <div class="card-header bg-gradient bg-primary text-light">
                                                            <h5 class="card-title">ToDay's Appointment</h5>
                                                        </div>
                                                        <div class="card-body">
                                                            <table id="mytable" class="table table-bordered">
                                                                <thead>
                                                                    <tr>
                                                                        <th>ID</th>
                                                                        <th>Name</th>
                                                                        <th>Phone</th>
                                                                        <th>Action</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php $sql = "SELECT * FROM appointment WHERE  appointment_date = '" . date('Y-m-d') . "' AND BusniessId = '" . $_SESSION['User'] . "'";
                                                                    $query = mysqli_query($obj->conn, $sql);
                                                                    while ($row = mysqli_fetch_assoc($query)) {
                                                                        $where = array("CustomerID" => $row['appointment_customer_id']);
                                                                        $wheres = array("ID" => $row['appointment_service_id']);
                                                                        $appointment_customer_data = $obj->select_record("add_customers", $where);
                                                                        $appointmentservicedata = $obj->select_record("pricing_list", $wheres);
                                                                        $wheress = array("appointment_customer_id" => $appointment_customer_data['CustomerID']);
                                                                        $allappointcustomerdata = $obj->select_record("appointment", $wheress);
                                                                    ?>
                                                                        <tr class="table-bordered" data-id="<?php echo $appointment_customer_data['CustomerID']; ?>">
                                                                            <td style="background-color: #19436D; color:#fff;"><?php echo $appointment_customer_data['CustomerID']; ?></td>
                                                                            <td style="background-color: #19436D; color:#fff;"><?php echo $appointment_customer_data['CustomerName']; ?></td>
                                                                            <td style="display: none;"><?php echo $allappointcustomerdata['appointment_customer_name']; ?></td>
                                                                            <td style="display: none;"><?php echo $allappointcustomerdata['appointment_specialist_name']; ?></td>
                                                                            <td style="display: none;"><?php echo $allappointcustomerdata['appointment_service_id']; ?></td>
                                                                            <td style="display: none;"><?php echo $allappointcustomerdata['start_date']; ?></td>
                                                                            <td style="display: none;"><?php echo $allappointcustomerdata['end_date']; ?></td>
                                                                            <td style="display: none;"><?php echo $allappointcustomerdata['appointment_date']; ?></td>
                                                                            <td style="display: none;"><?php echo $allappointcustomerdata['appointment_comment']; ?></td>
                                                                            <td style="display: none;"><?php echo $allappointcustomerdata['id']; ?></td>
                                                                            <td style="background-color: #19436D; color:#fff;"><?php echo $appointment_customer_data['Phone']; ?></td>
                                                                            <td><button class="btn btn-sm bg-primary editappointment" type="button" style="color:white;">Edit</button></td>
                                                                            <!-- <td>
                                                                                <div class="dropdown dropdown-action">
                                                                                    <a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
                                                                                    <div class="dropdown-menu dropdown-menu-right">
                                                                                        <a class="dropdown-item" href="invoice.php?update_invoice_list=1&ID=<?php echo $appointment_customer_data['CustomerID']; ?>"><i class="fa fa-pencil m-r-5"></i> Edit</a>
                                                                                        <a class="dropdown-item" href="print-invoice.php?invoice_id=<?php echo $appointment_customer_data['CustomerID']; ?>" target="_blank"><i class="fa fa-print m-r-5"></i>Print</a>
                                                                                        <a class="dropdown-item ListId" data-toggle="modal" href="#update_appointment" id="delete_appointment_id" data-id="<? echo $appointment_customer_data['CustomerID']; ?>"><i class="fa fa-trash-o m-r-5"></i>Delete</a>
                                                                                    </div>
                                                                                </div>
                                                                            </td> -->
                                                                        </tr>
                                                                    <?php  } ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <!-- <div class="card-footer">
                                                            <div class="text-end">
                                                                <button type="button" class="btn btn-primary btn-sm rounded-0" id="edit" data-id="">Edit</button>
                                                                <button type="button" class="btn btn-danger btn-sm rounded-0" id="delete" data-id="">Delete</button>
                                                                <button type="button" class="btn btn-secondary btn-sm rounded-0" data-dismiss="modal">Print</button>
                                                            </div>
                                                        </div> -->
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Add Appointment -->
                                            <div class="modal fade" id="add_appointment" aria-hidden="true" role="dialog">
                                                <div class="modal-dialog modal-dialog-centered" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Add Appointment</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="container">
                                                                <form action="save_schedule.php" method="post" id="schedule-form">
                                                                    <input type="hidden" name="id" value="">
                                                                    <div class="row">
                                                                        <div class="col-lg-6">
                                                                            <div class="form-group">
                                                                                <label for="customers">Customers <span class="text-danger">*</span></label>
                                                                                <select name="appointment_customer_id" id="appointment_customer_id" class="form-control">
                                                                                    <!-- <option aria-readonly="true">Search Name</option> -->
                                                                                    <?php
                                                                                    $where = array("is_deleted" =>  '0');
                                                                                    $myrow = $obj->select_record_where("add_customers", $where);
                                                                                    foreach ($myrow as $row) {
                                                                                    ?>
                                                                                        <option value="<?php echo $row["CustomerID"]; ?>"><?php echo $row["CustomerName"]; ?></option>
                                                                                    <?php
                                                                                    }
                                                                                    ?>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <div class="form-group">
                                                                                <label for="tickets">Appointment <span class="text-danger">*</span></label>
                                                                                <select name="appointment_customer_name" id="appointment_customer_name" class="form-control">
                                                                                    <?php
                                                                                    $where = array("SpecialistUser" =>  'Appointment');
                                                                                    $where1 = array("is_deleted" => '0');
                                                                                    $myrow = $obj->select_record_where_more("add_user", $where, $where1);
                                                                                    //$myrow = $obj->fetch_specialist_record_2("add_user");
                                                                                    foreach ($myrow as $specialistuser) {
                                                                                    ?>
                                                                                        <option value="<?php echo $specialistuser["Name"]; ?>"><?php echo $specialistuser["Name"]; ?></option>
                                                                                    <?php } ?>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="specialist">Specialist <span class="text-danger">*</span></label>
                                                                                <select name="appointment_specialist_name" id="appointment_specialist_name" class="form-control">
                                                                                    <?php
                                                                                    $where = array("SpecialistUser" =>  'Appointment');
                                                                                    $where1 = array("is_deleted" => '0');
                                                                                    $myrow = $obj->select_record_where_more("add_user", $where, $where1);
                                                                                    //$myrow = $obj->fetch_specialist_record_2("add_user");
                                                                                    foreach ($myrow as $specialistuser) {

                                                                                    ?>
                                                                                        <option value="<?php echo $specialistuser["Name"]; ?>"><?php echo $specialistuser["Name"]; ?></option>
                                                                                    <?php } ?>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="services">Services <span class="text-danger">*</span></label>
                                                                                <!-- <input type="text" name="appointment_service_name" id="appointment_service_name" > -->
                                                                                <select class="form-control" name="appointment_service_name" id="appointment_service_name">
                                                                                    <?php
                                                                                    $where = array("is_deleted" => '0');
                                                                                    $myrow = $obj->select_record_where("pricing_list", $where);
                                                                                    foreach ($myrow as $ShechdulingServiceName) {
                                                                                    ?>
                                                                                        <option value="<?php echo $ShechdulingServiceName["ServiceName"]; ?>"><?php echo $ShechdulingServiceName["ServiceName"]; ?></option>
                                                                                    <?php } ?>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group mb-2">
                                                                                <label for="start_datetime" class="control-label">Start <span class="text-danger">*</span></label>
                                                                                <input type="datetime-local" class="form-control form-control-sm rounded-0" name="start_datetime" id="start_datetime" required>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group mb-2">
                                                                                <label for="end_datetime" class="control-label">End <span class="text-danger">*</span></label>
                                                                                <input type="datetime-local" class="form-control form-control-sm rounded-0" name="end_datetime" id="end_datetime" required>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group mt-2">
                                                                                <label>Appointment Date <span class="text-danger">*</span></label>
                                                                                <input type="date" value="<?= date('Y-m-d') ?>" class="form-control" name="appointment_date" id="appointment_date">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>Comment <span class="text-danger">*</span></label>
                                                                        <textarea class="form-control" id="appointment_comment" name="appointment_comment" type="text"></textarea>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer rounded-0">
                                                            <div class="text-center">
                                                                <button class="btn btn-primary btn-sm rounded-0" type="submit" form="schedule-form"><i class="fa fa-save"></i> Save</button>
                                                                <button type="button" style="color:white;" class="btn bg-primary btn-sm rounded-0" data-dismiss="modal">Close</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Add Appointment End -->

                                            <!-- Event Details Modal -->
                                            <div class="modal fade" id="event-details-modal" aria-hidden="true" role="dialog" id="">
                                                <div class="modal-dialog modal-dialog-centered" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Schedule Details</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="container-fluid">
                                                                <dl>
                                                                    <dt class="text-muted">Customer Name</dt>
                                                                    <dd id="appointment_customer_id" style="font-weight:bold; font-size:25px;"></dd>
                                                                    <dt class="text-muted">Specialist Name</dt>
                                                                    <dd id="appointment_specialist_name" style="font-weight:bold; font-size:25px;"></dd>
                                                                    <dt class="text-muted">Start</dt>
                                                                    <dd id="start" class=""></dd>
                                                                    <dt class="text-muted">End</dt>
                                                                    <dd id="end" class=""></dd>
                                                                </dl>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer rounded-0">
                                                            <div class="text-end">
                                                                <button type="button" class="btn btn-primary btn-sm rounded-0" id="edit" data-id="">Edit</button>
                                                                <button type="button" class="btn btn-danger btn-sm rounded-0" id="delete" data-id="">Delete</button>
                                                                <button type="button" class="btn btn-secondary btn-sm rounded-0" data-dismiss="modal">Close</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Event Details Modal End-->

                                            <!-- Update ToDays Appointment -->
                                            <div class="modal fade" id="update_appointment" aria-hidden="true" role="dialog">
                                                <div class="modal-dialog modal-dialog-centered" role="document">
                                                    <div class="modal-content">
                                                        <form action="action.php" method="POST" id="schedule-form">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Update Appointment</h5>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="container">
                                                                    <input type="hidden" name="appointment_id" id="appointment_id">
                                                                    <div class="row">
                                                                        <div class="col-lg-6">
                                                                            <label for="customers">Customers <span class="text-danger">*</span></label>
                                                                            <div class="row">
                                                                                <!-- <div class="col-xs-3 col-sm-6 col-md-6 col-lg-12">
                                                                                    <div class="form-group">
                                                                                        <input type="text" class="form-control" value="appointment_updated_customer_name"  readonly></input>
                                                                                    </div>
                                                                                </div> -->
                                                                                <div class="col-xs-3 col-sm-6 col-md-6 col-lg-12">
                                                                                    <div class="form-group">
                                                                                        <select id="appointment_updated_customer_name" name="appointment_updated_customer_name" id="appointment_customer_id" class="form-control">
                                                                                            <?php
                                                                                            $where = array("is_deleted" => '0');
                                                                                            $myrow = $obj->select_record_where("add_customers", $where);
                                                                                            foreach ($myrow as $row) {
                                                                                            ?>
                                                                                                <option value="<?php echo $row["CustomerName"]; ?>"><?php echo $row["CustomerName"]; ?></option>
                                                                                            <?php
                                                                                            }
                                                                                            ?>
                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <label for="tickets">Appointment <span class="text-danger">*</span></label>
                                                                            <div class="row">
                                                                                <div class="col-xs-3 col-sm-6 col-md-6 col-lg-12">
                                                                                    <div class="form-group">
                                                                                        <select id="appointment_updated_appointment_name" name="appointment_updated_appointment_name" id="appointment_customer_name" class="form-control">
                                                                                            <?php
                                                                                            $where = array("is_deleted" => '0');
                                                                                            $where1 = array("SpecialistUser" => 'Appointment');
                                                                                            $myrow = $obj->select_record_where_more("add_user", $where, $where1);
                                                                                            foreach ($myrow as $specialistuser) {
                                                                                            ?>
                                                                                                <option value="<?php echo $specialistuser["Name"]; ?>"><?php echo $specialistuser["Name"]; ?></option>
                                                                                            <?php } ?>
                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <?php  ?>
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <label for="specialist">Specialist <span class="text-danger">*</span></label>
                                                                            <div class="row">
                                                                                <div class="col-xs-3 col-sm-6 col-md-6 col-lg-12">
                                                                                    <div class="form-group">
                                                                                        <select id="appointment_updated_appointment_specialist" name="appointment_updated_appointment_specialist" id="appointment_specialist_name" class="form-control">
                                                                                            <?php
                                                                                            $where = array("is_deleted" => '0');
                                                                                            $where1 = array("SpecialistUser" => 'Appointment');
                                                                                            $myrow = $obj->select_record_where_more("add_user", $where, $where1);
                                                                                            foreach ($myrow as $specialistuser) {

                                                                                            ?>
                                                                                                <option value="<?php echo $specialistuser["Name"]; ?>"><?php echo $specialistuser["Name"]; ?></option>
                                                                                            <?php } ?>
                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label for="services">Services <span class="text-danger">*</span></label>
                                                                            <div class="row">
                                                                                <div class="col-xs-3 col-sm-6 col-md-6 col-lg-12">
                                                                                    <div class="form-group">
                                                                                        <!-- <input type="text" id="appointment_updated_appointment_services" > -->
                                                                                        <select id="appointment_updated_appointment_services" name="appointment_updated_appointment_services" class="form-control">
                                                                                            <?php
                                                                                            $where = array("is_deleted" => '0');
                                                                                            $myrow = $obj->select_record_where("pricing_list", $where);
                                                                                            foreach ($myrow as $ShechdulingServiceName) {
                                                                                            ?>
                                                                                                <option value="<?php echo $ShechdulingServiceName["ID"]; ?>"><?php echo $ShechdulingServiceName["ServiceName"]; ?></option>
                                                                                            <?php } ?>
                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group mb-2">
                                                                                <label for="start_datetime" class="control-label">Start <span class="text-danger">*</span></label>
                                                                                <input type="datetime-local" class="form-control" class="form-control form-control-sm rounded-0" name="updated_start_datetime" id="updated_start_datetime" required>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group mb-2">
                                                                                <label for="end_datetime" class="control-label">End <span class="text-danger">*</span></label>
                                                                                <input type="datetime-local" class="form-control form-control-sm rounded-0" name="updated_end_datetime" id="updated_end_datetime" required>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group mt-2 mb-2">
                                                                                <label>Appointment Date <span class="text-danger">*</span></label>
                                                                                <input type="date" class="form-control" name="updated_appointment_date" id="updated_appointment_date">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>Comment <span class="text-danger">*</span></label>
                                                                        <textarea class="form-control" name="updated_appointment_comment" id="updated_appointment_comment" type="text"></textarea>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer rounded-0">
                                                                <div class="text-center">
                                                                    <input type="hidden" name="appointment_row_id" id="appointment_row_id">
                                                                    <button type="submit" class="btn bg-primary btn-sm rounded-0" style="color: #fff;" name="update_appointment_todays" id="update_appointment_todays">update</button>
                                                                    <button type="submit" class="btn btn-danger btn-sm rounded-0" id="delete_today_appointment" name="delete_today_appointment">delete</button>
                                                                    <button type="button" class="btn btn-secondary btn-sm rounded-0" data-dismiss="modal">Close</button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Update ToDays Appointment -->

                                            <!-- <div class="modal fade" tabindex="-1" data-bs-backdrop="static" id="">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content rounded-0">
                                                        <div class="modal-header rounded-0">
                                                            <h5 class="modal-title">Schedule Details</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body rounded-0">
                                                            <div class="container-fluid">
                                                                <dl>
                                                                    <dt class="text-muted">Title</dt>
                                                                    <dd id="title" class="fw-bold fs-4"></dd>
                                                                    <dt class="text-muted">Description</dt>
                                                                    <dd id="description" class=""></dd>
                                                                    <dt class="text-muted">Start</dt>
                                                                    <dd id="start" class=""></dd>
                                                                    <dt class="text-muted">End</dt>
                                                                    <dd id="end" class=""></dd>
                                                                </dl>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer rounded-0">
                                                            <div class="text-end">
                                                                <button type="button" class="btn btn-primary btn-sm rounded-0" id="edit" data-id="">Edit</button>
                                                                <button type="button" class="btn btn-danger btn-sm rounded-0" id="delete" data-id="">Delete</button>
                                                                <button type="button" class="btn btn-secondary btn-sm rounded-0" data-bs-dismiss="modal">Close</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Tab -->


                <!-- Delete Modal -->
                <div class="modal fade" id="orderModal" aria-hidden="true" role="dialog">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Delete</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div id="orderDetails" class="modal-body"></div>
                                <div class="form-content p-2">
                                    <h4 class="modal-title">Delete</h4>
                                    <p class="mb-4">Are you sure want to delete?</p>
                                    <button class="btn btn-primary"><a href="action.php?delete_customer=1&CustomerID=<?php echo $row["CustomerID"]; ?>" style="color: #fff;"><i class="fa fa-trash-o m-r-5" style="color: #fff;"></i>Delete</a></button>
                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Delete Modal-->

                <!-- Add Customer Modal -->
                <?php require 'assets/modal/customer-modal.php'; ?>
                <!-- /Customer Modal-->
            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->

    <!-- Add Event Modal -->
    <div id="add_event" class="modal custom-modal fade" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add Ticket</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="action.php">
                        <div class="form-group">
                            <input type="hidden" id="token_id" name="token_id" value="">
                        </div>
                        <div class="">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Customers <span class="text-danger">*</span></label>
                                        <select name="Ticket_Customer" class="form-control">
                                            <option aria-readonly="true">Search Name</option>
                                            <?php
                                            $where = array("is_deleted" =>  '0');
                                            $myrow = $obj->select_record_where("add_customers", $where);
                                            foreach ($myrow as $row) {
                                            ?>
                                                <option value="<?php echo $row["CustomerID"]; ?>"><?php echo $row["CustomerName"]; ?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Tickets <span class="text-danger">*</span></label>
                                        <select name="Ticket_Customer_Name" class="form-control">
                                            <?php
                                            $where = array("is_deleted" =>  '0');
                                            $where1 = array("SpecialistUser" => 'Tickets');
                                            $myrow = $obj->select_record_where_more("add_user", $where, $where1);
                                            //$myrow = $obj->fetch_specialuser_record("add_user");
                                            foreach ($myrow as $specialistuser) {

                                            ?>
                                                <option value="<?php echo $specialistuser["Name"]; ?>"><?php echo $specialistuser["Name"]; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Specialist <span class="text-danger">*</span></label>
                                        <select name="Ticket_specialist_Name" class="form-control">
                                            <?php
                                            $where = array("is_deleted" =>  '0');
                                            $where1 = array("SpecialistUser" => 'Tickets');
                                            $myrow = $obj->select_record_where_more("add_user", $where, $where1);
                                            foreach ($myrow as $specialistuser) {

                                            ?>
                                                <option value="<?php echo $specialistuser["Name"]; ?>"><?php echo $specialistuser["Name"]; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Services <span class="text-danger">*</span></label>
                                        <select name="Ticket_service_Name" class="form-control">
                                            <?php
                                            $where = array("is_deleted" => '0');
                                            $myrow = $obj->select_record_where("pricing_list", $where);
                                            foreach ($myrow as $ShechdulingServiceName) {
                                            ?>
                                                <option value="<?php echo $ShechdulingServiceName["ID"]; ?>"><?php echo $ShechdulingServiceName["ServiceName"]; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Token Date <span class="text-danger">*</span></label>
                                        <input type="date" value="<?= date('Y-m-d') ?>" class="form-control" name="tokendate">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Status <span class="text-danger">*</span></label>
                                        <select name="ticketStatus" id="ticketStatus" class="form-control" required>
                                            <option value="" selected disabled>Select Satus</option>
                                            <option value="waiting">waiting</option>
                                            <option value="inprocess">In Process</option>
                                            <option value="completed">Completed</option>
                                            <option value="noshow">No Show</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Comment <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="Ticket_comment" type="text"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer rounded-0">
                            <div class="text-center">
                                <button class="btn bg-primary rounded-0" style="color: #fff; justify-content:end;" name="create_ticket" type="submit"> Save </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /Add Event Modal -->

    <!-- Add Leave Modal -->
    <div id="add_leave" class="modal custom-modal fade" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add Leave</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="form-group">
                            <label>Specialist User <span class="text-danger">*</span></label>
                            <select name="Customer_Name" class="form-control">
                                <?php
                                $where = array("is_deleted" => '0');
                                $where1 = array("SpecialistUser" => 'Tickets');
                                $myrow = $obj->select_record_where_more("add_user", $where, $where1);
                                foreach ($myrow as $specialistuser) {

                                ?>
                                    <option value="<?php echo $specialistuser["Name"]; ?>"><?php echo $specialistuser["Name"]; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>From <span class="text-danger">*</span></label>
                                    <div>
                                        <input class="form-control" type="date">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>To <span class="text-danger">*</span></label>
                                    <div>
                                        <input class="form-control" type="date">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="submit-section">
                            <button class="btn bg-primary submit-btn" style="color:#fff;">Add Leave</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /Add Leave Modal -->


    <!-- Add Event Modal -->
    <div class="modal custom-modal fade none-border" id="my_event">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add Event</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                </div>
                <div class="modal-body"></div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn bg-primary save-event submit-btn" style="color:#fff;">Create event</button>
                    <button type="button" class="btn btn-danger delete-event submit-btn" data-dismiss="modal">Delete</button>
                </div>
            </div>
        </div>
    </div>
    <!-- /Add Event Modal -->

    <!-- Add Category Modal -->
    <div class="modal custom-modal fade" id="add_new_event">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add Category</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="form-group">
                            <label>Category Name</label>
                            <input class="form-control form-white" placeholder="Enter name" type="text" name="category-name" />
                        </div>
                        <div class="form-group">
                            <label>Choose Category Color</label>
                            <select class="form-control form-white" data-placeholder="Choose a color..." name="category-color">
                                <option value="success">Success</option>
                                <option value="danger">Danger</option>
                                <option value="info">Info</option>
                                <option value="primary">Primary</option>
                                <option value="warning">Warning</option>
                                <option value="inverse">Inverse</option>
                            </select>
                        </div>
                        <div class="submit-section text-center">
                            <button type="button" class="btn bg-primary save-category submit-btn" style="color:#fff;" data-dismiss="modal">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /Add Category Modal -->

    <!-- Add Ticket Token Modal -->
    <div class="modal custom-modal fade none-border" id="add_token">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add Ticket</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="action.php">
                        <div class="form-group">
                            <input type="hidden" id="token_idd" name="token_idd" value="">
                        </div>
                        <div class="">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Customers <span class="text-danger">*</span></label>
                                        <select name="Ticket_Customer" class="form-control">
                                            <option aria-readonly="true">Search Name</option>
                                            <?php
                                            $where = array("is_deleted" => '0');
                                            $myrow = $obj->select_record_where("add_customers", $where);
                                            foreach ($myrow as $row) {
                                            ?>
                                                <option value="<?php echo $row["CustomerID"]; ?>"><?php echo $row["CustomerName"]; ?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Tickets <span class="text-danger">*</span></label>
                                        <select name="Ticket_Customer_Name" class="form-control">
                                            <?php
                                            $where = array("is_deleted" => '0');
                                            $where1 = array("SpecialistUser" => 'Tickets');
                                            $myrow = $obj->select_record_where_more("add_user", $where, $where1);
                                            //$myrow = $obj->fetch_specialuser_record("add_user");
                                            foreach ($myrow as $specialistuser) {

                                            ?>
                                                <option value="<?php echo $specialistuser["Name"]; ?>"><?php echo $specialistuser["Name"]; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Specialist <span class="text-danger">*</span></label>
                                        <select name="Ticket_specialist_Name" class="form-control">
                                            <?php
                                            $where = array("is_deleted" => '0');
                                            $where1 = array("SpecialistUser" => 'Tickets');
                                            $myrow = $obj->select_record_where_more("add_user", $where, $where1);
                                            //$myrow = $obj->fetch_specialuser_record("add_user");
                                            foreach ($myrow as $specialistuser) {

                                            ?>
                                                <option value="<?php echo $specialistuser["Name"]; ?>"><?php echo $specialistuser["Name"]; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Services <span class="text-danger">*</span></label>
                                        <select name="Ticket_service_Name" class="form-control">
                                            <?php
                                            $where = array("is_deleted" => '0');
                                            $myrow = $obj->select_record_where("pricing_list", $where);
                                            foreach ($myrow as $ShechdulingServiceName) {
                                            ?>
                                                <option value="<?php echo $ShechdulingServiceName["ID"]; ?>"><?php echo $ShechdulingServiceName["ServiceName"]; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Token Date <span class="text-danger">*</span></label>
                                        <input type="date" value="<?= date('Y-m-d') ?>" class="form-control" name="tokendate">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Status <span class="text-danger">*</span></label>
                                        <select name="ticketStatus" id="ticketStatus" class="form-control" required>
                                            <option value="" selected disabled>Select Satus</option>
                                            <option value="waiting">waiting</option>
                                            <option value="inprocess">In Process</option>
                                            <option value="completed">Completed</option>
                                            <option value="noshow">No Show</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Comment <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="Ticket_comment" type="text"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer rounded-0">
                            <div class="text-center">
                                <button class="btn bg-primary rounded-0" style="color: #fff; justify-content:end;" name="create_ticket" type="submit"> Save </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /Add Ticket Token Modal -->


    <!-- Add Ticket Token Modal Detail-->
    <div class="modal custom-modal fade none-border" id="add_token_detail">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add Ticket 01</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="action.php">
                        <div class="form-group">
                            <input type="text" id="token_idd_detail" name="token_idd_detail" value="">
                        </div>
                        <div class="">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Customers <span class="text-danger">*</span></label>
                                        <select name="Ticket_Customer" class="form-control">
                                            <option aria-readonly="true">Search Name</option>
                                            <?php
                                            $myrow = $obj->fetch_record_c("add_customers");
                                            foreach ($myrow as $row) {
                                            ?>
                                                <option value="<?php echo $row["CustomerID"]; ?>"><?php echo $row["CustomerName"]; ?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Tickets <span class="text-danger">*</span></label>
                                        <select name="Ticket_Customer_Name" class="form-control">
                                            <?php
                                            $where = array("is_deleted" => '0');
                                            $where1 = array("SpecialistUser" => 'Tickets');
                                            $myrow = $obj->select_record_where_more("add_user", $where, $where1);
                                            foreach ($myrow as $specialistuser) {

                                            ?>
                                                <option value="<?php echo $specialistuser["Name"]; ?>"><?php echo $specialistuser["Name"]; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Specialist <span class="text-danger">*</span></label>
                                        <select name="Ticket_specialist_Name" class="form-control">
                                            <?php
                                            $where = array("is_deleted" => '0');
                                            $where1 = array("SpecialistUser" => 'Tickets');
                                            $myrow = $obj->select_record_where_more("add_user", $where, $where1);
                                            foreach ($myrow as $specialistuser) {

                                            ?>
                                                <option value="<?php echo $specialistuser["Name"]; ?>"><?php echo $specialistuser["Name"]; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Services <span class="text-danger">*</span></label>
                                        <select name="Ticket_service_Name" class="form-control">
                                            <?php
                                            $myrow = $obj->fetch_record_c("pricing_list");
                                            foreach ($myrow as $ShechdulingServiceName) {
                                            ?>
                                                <option value="<?php echo $ShechdulingServiceName["ID"]; ?>"><?php echo $ShechdulingServiceName["ServiceName"]; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Token Date <span class="text-danger">*</span></label>
                                        <input type="date" value="<?= date('Y-m-d') ?>" class="form-control" name="tokendate">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Status <span class="text-danger">*</span></label>
                                        <select name="ticketStatus" id="ticketStatus" class="form-control" required>
                                            <option value="" selected disabled>Select Satus</option>
                                            <option value="waiting">waiting</option>
                                            <option value="inprocess">In Process</option>
                                            <option value="completed">Completed</option>
                                            <option value="noshow">No Show</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Comment <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="Ticket_comment" type="text"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer rounded-0">
                            <div class="text-center">
                                <button class="btn bg-primary rounded-0" style="color: #fff; justify-content:end;" name="create_ticket" type="submit"> Update </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /Add Ticket Token Modal Detail-->


    <script>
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
    </script>

    <!-- Table Row -->
    <script>
        $(function() {
            $('#add_token').modal({
                keyboard: true,
                backdrop: "static",
                show: false,

            }).on('show', function() {

            });

            $(".table-striped").find('td[data-id]').on('click', function() {
                debugger;

                //do all your operation populate the modal and open the modal now. DOnt need to use show event of modal again

                $('#event_id').html($('<b> Order Id selected: ' + $(this).data('id') + '</b>'));
                var id = $(this).data('id');
                //console.log(id);
                $('#token_idd').val(id);
                $('#add_token').modal('show');
            });
        });
    </script>

    <!-- Table Row Edit-->
    <script>
        $(function() {
            $('#add_token_detail').modal({
                keyboard: true,
                backdrop: "static",
                show: false,

            }).on('show', function() {

            });

            $(".table-striped").find('td[data-id-row]').on('click', function() {
                debugger;

                //do all your operation populate the modal and open the modal now. DOnt need to use show event of modal again
                $('#event_id').html($('<b> Order Id selected: ' + $(this).data('id-row') + '</b>'));
                var id = $(this).data('id-row');
                //console.log(id);
                $('#token_idd_detail').val(id);
                $('#add_token_detail').modal('show');
            });
        });
    </script>

    <!-- Update Appointment -->
    <script>
        // $(function() {
        //     $('#update_appointment').modal({
        //         keyboard: true,
        //         backdrop: "static",
        //         show: false,

        //     }).on('show', function() {

        //     });

        //     $(".table-bordered").find('tr[data-id]').on('click', function() {
        //         debugger;

        //         //do all your operation populate the modal and open the modal now. DOnt need to use show event of modal again

        //         $('#event_id').html($('<b> Order Id selected: ' + $(this).data('id') + '</b>'));
        //         var id = $(this).data('id');
        //         $('#appointment_id').val(id);
        //         $('#update_appointment').modal('show');
        //     });
        // });
        $(document).ready(function() {

            $('.editappointment').on('click', function() {

                $('#update_appointment').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function() {
                    return $(this).text();
                }).get();

                console.log(data);

                $('#appointment_id').val(data[0]);
                $('#appointment_updated_customer_name').val(data[1]);
                $('#appointment_updated_appointment_name').val(data[2]);
                $('#appointment_updated_appointment_specialist').val(data[3]);
                $('#appointment_updated_appointment_services').val(data[4]);
                $('#updated_start_datetime').val(data[5]);
                $('#updated_end_datetime').val(data[6]);
                $('#updated_appointment_date').val(data[7]);
                $('#updated_appointment_comment').val(data[8]);
                $('#appointment_row_id').val(data[9]);
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $(".select").select2();
        });
    </script>


    <script>
        function myFunction() {
            // Declare variables
            var input, filter, table, tr, td, i, txtValue;
            input = document.getElementById("myInput");
            filter = input.value.toUpperCase();
            table = document.getElementById("myTable");
            tr = table.getElementsByTagName("tr");

            // Loop through all table rows, and hide those who don't match the search query
            for (i = 0; i < tr.length; i++) {
                td = tr[i].getElementsByTagName("td")[0];
                if (td) {
                    txtValue = td.textContent || td.innerText;
                    if (txtValue.toUpperCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }
        };

        // $(document).ready(function() {

        //     $('#myInput').date({
        //         format: 'YYYY-MM-DD',
        //     });

        //     $('#myInput').on('dp.change', function(e) {
        //         var rex = new RegExp($(this).val(), "i");
        //         $("#myTable tr").hide();
        //         $("#myTable tr").filter(function() {
        //             return rex.test($(this).text());
        //         }).show();
        //         $(".noResults").hide();
        //         if ($("#myTable tr:visible").length == 0) {
        //             $(".noResults").show();
        //         }
        //     });
        // });
        // function myFunction() {
        //     var input, filter, table, tr, td, i;
        //     input = document.getElementById("mylist");
        //     filter = input.value.toString();
        //     table = document.getElementById("myTable");
        //     tr = table.getElementsByTagName("tr");
        //     for (i = 0; i < tr.length; i++) {
        //         td = tr[i].getElementsByTagName("td")[0];
        //         if (td) {
        //             if (td.innerHTML.toString().indexOf(filter) > -1) {
        //                 tr[i].style.display = "";
        //             } else {
        //                 tr[i].style.display = "none";
        //             }
        //         }
        //     }
        // }
    </script>

    <script>
        function filterRows() {
            var from = $('#datefilterfrom').val();
            var to = $('#datefilterto').val();

            if (!from && !to) { // no value for from and to
                return;
            }

            from = from || '1970-01-01'; // default from to a old date if it is not set
            to = to || '2999-12-31';

            var dateFrom = moment(from);
            var dateTo = moment(to);

            $('#testTable tr').each(function(i, tr) {
                var val = $(tr).find("td:nth-child(3)").text();
                var dateVal = moment(val, "DD/MM/YYYY");
                var visible = (dateVal.isBetween(dateFrom, dateTo, null, [])) ? "" : "none"; // [] for inclusive
                $(tr).css('display', visible);
            });
        };

        $('#datefilterfrom').on("change", filterRows);
        $('#datefilterto').on("change", filterRows);
    </script>



    <!-- jQuery -->
    <!-- <script src="../assets/js/jquery.min.js"></script> -->
    <!-- <script src="assets/js/jquery-3.2.1.min.js"></script> -->

    <!-- Bootstrap Core JS -->
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>

    <!-- Slimscroll JS -->
    <script src="assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>  

    <!-- Datetimepicker JS -->
    <script src="../assets/js/moment.min.js"></script>
    <!-- <script src="assets/js/bootstrap-datetimepicker.min.js"></script> -->

    <!-- Full Calendar JS -->
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.0/main.min.js"></script>
    <script src="assets/fullcalendar/eventcalendar/script.js"></script>

    <!-- Custom JS -->
    <script src="assets/js/script.js"></script>


    <script>
        var scheds = $.parseJSON('<?= json_encode($sched_res) ?>')
    </script>

</body>

</html>