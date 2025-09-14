<?php
include "action.php";
$obj->checkLoggedIn();
$loginSucess = '';
if (isset($_GET["succesLogin"])) {
  $loginSucess = "You have Successfully LogedIn!";
}
?>
<?php

$dataPoints = array(
  array("label" => "Total Claims", "symbol" => "Tc", "y" => 46.6),
  array("label" => "Approved Claims", "symbol" => "Ac", "y" => 27.7),
  array("label" => "Reject Claims", "symbol" => "Rc", "y" => 13.9),
)

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
  <title>Reckon - Dashboard Page</title>

  <!-- Favicon -->
  <link rel="shortcut icon" type="image/r" href="assets/img/r.png">

  <!-- BoxIcons CDN Link -->
  <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">

  <!-- FontAweSome CSS -->
  <link rel="stylesheet" href="assets/css/font-awesome.min.css">

  <!-- FeatherIcon CSS -->
  <link rel="stylesheet" href="assets/css/feathericon.min.css">

  <!--Load the Chart AJAX API-->
  <script src="assets/charts/loader.js"></script>
  <script src="assets/charts/jquery.min.js"></script>
  <!-- <link rel="stylesheet" href="assets/plugins/morris/morris.css"> -->

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <link rel="stylesheet" href="">

  <!-- DataTables CSS -->
  <link rel="stylesheet" href="assets/plugins/datatables/datatables.min.css">

  <!-- Main CSS -->
  <link rel="stylesheet" href="assets/css/style.css">

  <?php include "style.php"; ?>

</head>

<body>

  <!-- Main Wrapper -->
  <div class="main-wrapper">


    <!-- Sidebar -->
    <?php require 'assets/sidebar/sidebar.php'; ?>
    <!-- /Sidebar -->

    <!-- Page Wrapper -->
    <div class="page-wrapper">
      <div class="content container-fluid">

        <!-- Header -->
        <?php include("upper-header.php"); ?>
        <!-- Header End -->

        <!-- Page Header -->
        <div class="page-header pt-1">
          <div class="row">
            <div class="col-lg-8 col-md-8 col-sm-12 col-auto">
              <?php
              $where = array("ID" => $_SESSION['UserId']);
              $Ownername = $obj->select_record("add_user", $where);
              ?>
              <h3 class="page-title" style="color:#4E4E4E; font-weight:600; font-size:25px;">Hello! Mr <?php echo $Ownername['Name']; ?></h3>
            </div>
            <?php if ($loginSucess) { ?>
              <div class="col-lg-4 justify-content-end">
                <div class="alert alert-success alert-dismissible fade show" id="loginAlert" role="alert">
                  <strong>Hello! Mr <?php echo $Ownername['Name']; ?>!</strong> <?php echo $loginSucess; ?>
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
              </div>
            <?php } ?>
          </div>
        </div>
        <!-- /Page Header -->

        <!--User Tabs-->
        <div class="row">
          <div class="col-lg-4 col-md-4 col-sm-6 col-12">
            <div class="card" style="box-shadow: 10px 10px 5px lightblue;">
              <div class="card-body">
                <div>
                  <h6 style="display:flex; color:#52575C; font-weight:400; font-size:14px;" class="text-muted">Total Revenue</h6>
                  <div class="dash-widget-info">
                    <h3 style="display:flex; font-weight:600; font-size:32px; color:#252733; line-height:48px;"> <span>Rs.</span> <?php $invoiceTotal = $obj->count_invoiceTotal("service_order");
                                                                                                                                  echo $invoiceTotal - 0; ?></h3>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-4 col-sm-6 col-12">
            <div class="card" style="box-shadow: 10px 10px 5px lightblue;">
              <div class="card-body">
                <div>
                  <h6 style="display:flex; color:#52575C; font-weight:400; font-size:14px;" class="text-muted">Total Expenses</h6>
                  <div class="dash-widget-info">
                    <h3 style="display:flex; font-weight:600; font-size:32px; color:#252733; line-height:48px;"> <span>Rs.</span> <?php $expensesTotal = $obj->count_expensesTotal("expenses_report_list");
                                                                                                                                  echo $expensesTotal - 0;  ?></h3>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-4 col-sm-6 col-12">
            <div class="card" style="box-shadow: 10px 10px 5px lightblue;">
              <div class="card-body">
                <div>
                  <h6 style="display:flex; color:#52575C; font-weight:400; font-size:14px;" class="text-muted">Net Profit</h6>
                  <div class="dash-widget-info">
                    <h3 style="display:flex; font-weight:600; font-size:32px; color:#252733; line-height:48px;"><span>Rs.</span> <?php echo $invoiceTotal - $expensesTotal ?></h3>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-4 col-sm-6 col-12">
            <div class="card" style="box-shadow: 10px 10px 5px lightblue;">
              <div class="card-body">
                <div>
                  <h6 style="display:flex; color:#52575C; font-weight:400; font-size:14px;" class="text-muted">Receivable</h6>
                  <div class="dash-widget-info">
                    <h3 style="display:flex; font-weight:600; font-size:32px; color:#252733; line-height:48px;"> <span>Rs.</span> <?php $receiveTotal = $obj->count_receiveableTotal("service_order");
                                                                                                                                  echo $receiveTotal - 0; ?></h3>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-4 col-sm-6 col-12">
            <div class="card" style="box-shadow: 10px 10px 5px lightblue;">
              <div class="card-body">
                <div>
                  <h6 style="display:flex; color:#52575C; font-weight:400; font-size:14px;" class="text-muted">Total Discount</h6>
                  <div class="dash-widget-info">
                    <h3 style="display:flex; font-weight:600; font-size:32px; color:#252733; line-height:48px;"> <span>Rs.</span> <?php $TotalDis = $obj->count_totalDiscount("service_order");
                                                                                                                                  echo $TotalDis - 0; ?></h3>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-4 col-sm-6 col-12">
            <div class="card" style="box-shadow: 10px 10px 5px lightblue;">
              <div class="card-body">
                <div>
                  <h6 style="display:flex; color:#52575C; font-weight:400; font-size:14px;" class="text-muted">Total Tax</h6>
                  <div class="dash-widget-info">
                    <h3 style="display:flex; font-weight:600; font-size:32px; color:#252733; line-height:48px;"><span>Rs.</span> <?php $Totaltax = $obj->count_totalTax("service_order");
                                                                                                                                  echo $Totaltax - 0; ?></h3>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- chart cards -->
        <div class="row">
          <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12">
            <div class="card" style="box-shadow: 10px 10px 5px lightblue;">
              <div class="card-body">
                <div>
                  <h6 style="display:flex; color:#52575C; font-weight:600; font-size:16px;" class="text-muted">Today's Tickets</h6>
                  <div class="conatiner">
                    <div class="row">
                      <div class="col-md-12">
                        <?php include "assets/charts/ticket-user.php"; ?>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12">
            <div class="card" style="box-shadow: 10px 10px 5px lightblue;">
              <div class="card-body">
                <div>
                  <h6 style="display:flex; color:#52575C; font-weight:600; font-size:16px;" class="text-muted">Users</h6>
                  <div class="dash-widget-info">
                    <div class="conatiner">
                      <div class="row">
                        <div class="col-md-12">
                          <?php include "assets/charts/user-chart.php" ?>
                          <!-- <div id="donutchart_2"></div> -->
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12">
            <div class="card" style="box-shadow: 10px 10px 5px lightblue;">
              <div class="card-body">
                <div>
                  <h6 style="display:flex; color:#52575C; font-weight:600; font-size:16px;" class="text-muted">Customers</h6>
                  <div class="dash-widget-info">
                    <div class="conatiner">
                      <div class="row">
                        <div class="col-md-12">
                          <!-- <div id="slicechart"></div> -->
                          <?php include "assets/charts/customer-chart.php"; ?>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- <div class="col-lg-4 col-md-4 col-sm-6 col-12">
            <div class="card" style="box-shadow: 10px 10px 5px lightblue;">
              <div class="card-body">
                <div>
                  <h6 style="display:flex; color:#52575C; font-weight:600; font-size:16px;" class="text-muted">Appts. Utilization</h6>
                  <div class="dash-widget-info">
                    <div class="conatiner">
                      <div class="row">
                        <div class="col-md-12">
                          <div id="donutchart_3"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div> -->
          <!-- <div class="col-lg-4 col-md-4 col-sm-6 col-12">
            <div class="card" style="box-shadow: 10px 10px 5px lightblue;">
              <div class="card-body">
                <div>
                  <h6 style="display:flex; color:#52575C; font-weight:600; font-size:16px;" class="text-muted">Department for Claim</h6>
                  <div class="dash-widget-info">
                    <div class="conatiner">
                      <div class="row">
                        <div class="col-md-12">
                          <div id="donutchart_4"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div> -->
          <!-- <div class="col-lg-4 col-md-4 col-sm-6 col-12">
            <div class="card" style="box-shadow: 10px 10px 5px lightblue;">
              <div class="card-body">
                <div>
                  <h6 style="display:flex; color:#52575C; font-weight:600; font-size:16px;" class="text-muted">Avg. Utilization Time</h6>
                  <div class="dash-widget-info">
                    <h3 style="display:flex; font-weight:600; font-size:32px; color:#00668D; line-height:48px;">6 months & 7 Days</h3>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div> -->
          <!--User Tabs-->

          <!-- line chart -->
          <!-- <div class="row pb-5">
          <div class="col-lg-6 col-md-6 col-sm-6">
            <div>
              <canvas id="myChart"></canvas>
            </div>
          </div>
          <div class="col-lg-6 col-md-6 col-sm-6">
            <div>
              <canvas id="myChart2"></canvas>
            </div>
          </div>-->
        </div>

        <!-- Add Customer Modal -->
        <?php require 'assets/modal/customer-modal.php'; ?>
        <!-- Add Customer-->

        <!--user table-->
      </div>
    </div>
  </div>
  <!-- /Page Wrapper -->



  <!-- <script>
    const labels = [
      '2016',
      '2017',
      '2018',
      '2019',
      '2020',
      '2021',
    ];

    const data = {
      labels: labels,
      datasets: [{
        label: 'My First dataset',
        backgroundColor: 'rgb(255, 99, 132)',
        borderColor: 'rgb(255, 99, 132)',
        data: [20, 40, 180, 320, 80],
      }]
    };

    const config = {
      type: 'bar',
      data: data,
      options: {}
    };
  </script>


  <script>
    const myChart = new Chart(
      document.getElementById('myChart'),
      config
    );
  </script>

  <script>
    const labels = [
      '2016',
      '2017',
      '2018',
      '2019',
      '2020',
      '2021',
    ];

    const data = {
      labels: labels,
      datasets: [{
        label: 'My First dataset',
        backgroundColor: 'rgb(255, 99, 132)',
        borderColor: 'rgb(255, 99, 132)',
        data: [0, 10, 5, 2, 20, 30, 45],
      }]
    };

    const config = {
      type: 'line',
      data: data,
      options: {}
    };
  </script>

  <script>
    const myChart = new Chart(
      document.getElementById('myChart2'),
      config
    );
  </script> -->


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

  <script>
    window.onload = function() {

      var chart = new CanvasJS.Chart("chartContainer", {
        theme: "ligth1",
        animationEnabled: true,
        title: {
          text: "Average of Claims"
        },
        data: [{
          type: "doughnut",
          indexLabel: "{symbol} - {y}",
          yValueFormatString: "#,##0.0\"%\"",
          showInLegend: true,
          legendText: "{label} : {y}",
          dataPoints: <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK); ?>
        }]
      });
      chart.render();

    }
  </script>

  <script type="text/javascript">
    // Load the Visualization API and the piechart package.
    google.charts.load('current', {
      'packages': ['corechart']
    });

    // Set a callback to run when the Google Visualization API is loaded.
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {
      var jsonData = $.ajax({
        url: "getData.php",
        dataType: "json",
        async: false
      }).responseText;

      // Create our data table out of JSON data loaded from server.
      var data = new google.visualization.DataTable(jsonData);

      // Instantiate and draw our chart, passing in some options.
      var chart = new google.visualization.PieChart(document.getElementById('donutchart_3'));
      chart.draw(data, {
        width: 300,
        height: 180,
        pieHole: 0.3,
        title: "Average Of Appts Utilization",
      });
    }
  </script>

  <script type="text/javascript">
    // Load the Visualization API and the piechart package.
    google.charts.load('current', {
      'packages': ['corechart']
    });

    // Set a callback to run when the Google Visualization API is loaded.
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {
      var jsonData = $.ajax({
        url: "getData.php",
        dataType: "json",
        async: false
      }).responseText;

      // Create our data table out of JSON data loaded from server.
      var data = new google.visualization.DataTable(jsonData);

      // Instantiate and draw our chart, passing in some options.
      var chart = new google.visualization.PieChart(document.getElementById('donutchart_4'));
      chart.draw(data, {
        width: 300,
        height: 180,
        pieHole: 0.8,
        title: "Average Of Department of Claims"
      });
    }
  </script>

  <!-- SuccessFully Login Massage -->
  <script>
    $('#loginAlert').fadeIn().delay(1000).fadeOut();
  </script>

  <!-- jQuery -->
  <script src="assets/js/jquery-3.2.1.min.js"></script>

  <!-- Bootstrap Core JS -->
  <script src="assets/js/popper.min.js"></script>
  <script src="assets/js/bootstrap.min.js"></script>

  <!-- Slimscroll JS -->
  <script src="assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>
  <!-- 
  <script src="assets/plugins/raphael/raphael.min.js"></script>
  <script src="assets/plugins/morris/morris.min.js"></script>
  <script src="assets/js/chart.morris.js"></script> -->

  <!-- Chart js -->
  <script src="assets/charts/chart.php"></script>
  <script src="assets/js/convas.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>

  <!-- Datatables JS -->
  <!-- <script src="assets/plugins/datatables/jquery.dataTables.min.js"></script>
  <script src="assets/plugins/datatables/datatables.min.js"></script> -->

  <!-- Custom JS -->
  <script src="assets/js/script.js"></script>

</body>

</html>