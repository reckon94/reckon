<html>

<head>
  <!--Load the AJAX API-->
  <script type="text/javascript" src="loader.js"></script>
  <script type="text/javascript" src="jquery.min.js"></script>
  <script type="text/javascript">
    // Load the Visualization API and the piechart package.
    google.charts.load('current', {
      'packages': ['corechart']
    });

    // Set a callback to run when the Google Visualization API is loaded.
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {
      var data = google.visualization.arrayToDataTable([
        ['Gender', 'number'],
        <?php
        $sql = "SELECT Gender, count(Gender) as number FROM add_customers  WHERE is_deleted = 0 AND Busniessid = " . $_SESSION['User'] . " GROUP BY Gender";
        $query = mysqli_query($obj->conn, $sql);
        while ($row = mysqli_fetch_array($query)) {
          echo "['" . $row["Gender"] . "', " . $row["number"] . "],";
        }
        ?>
      ]);

      // Instantiate and draw our chart, passing in some options.
      var chart = new google.visualization.PieChart(document.getElementById('slicechart'));
      chart.draw(data, {
        width: 300,
        height: 170,
        legend: 'left',
        is3D: true,
        //pieSliceText: 'none',
        title: "Gender Based Customers",
        slices: {
          0: {
            color: '#FF5BF8'
          },
          1: {
            color: '#2AC4F4'
          },
          0: {
            offset: 0.1
          }
        },

      });
    }
  </script>
</head>

<body>
  <!--Div that will hold the pie chart-->
  <div id="slicechart"></div>
</body>

</html>