
<html>

<head>
    <!--Load the AJAX API-->
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript" src="//ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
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
                $sql = "SELECT Gender, count(Gender) as number FROM add_customers GROUP BY Gender";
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
                height: 180,
                title: "Average Of Customers",
                legend: 'none',
                pieSliceText: 'label',
                slices: {
                    1: {
                        offset: 0.2
                    },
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