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
                ['Role', 'number'],
                <?php
                $sql = "SELECT ticket_specialist_name, count(ticket_specialist_name) as number FROM ticket  WHERE is_deleted = 0 AND Busniessid = " . $_SESSION['User'] . " AND ticket_date = '" . date('Y-m-d') . "'  GROUP BY ticket_specialist_name";
                $query = mysqli_query($obj->conn, $sql);
                while ($row = mysqli_fetch_array($query)) {
                    echo "['" . $row["ticket_specialist_name"] . "', " . $row["number"] . "],";
                }
                ?>
            ]);

            // Instantiate and draw our chart, passing in some options.
            var chart = new google.visualization.PieChart(document.getElementById('donutchart_1'));
            chart.draw(data, {
                width: 310,
                height: 170,
                pieHole: 0.3,
                legend: {
                    position: 'labeled',
                    labeledValueText: 'both',
                    alignment: 'center',
                    textStyle: {
                        color: 'black',
                        fontweight: 'bold',
                        fontSize: 9
                    },
                    strokeColor: {
                        color: 'black'
                    },
                },
                //is3D: true,
                pieSliceText: 'none',
                title: "Specialists wise tickets",
                slices: {
                    0: {
                        color: '#FF5BF8'
                    },
                    1: {
                        color: '#2AC4F4'
                    }
                },

            });
        }
    </script>
</head>

<body>
    <!--Div that will hold the pie chart-->
    <div id="donutchart_1"></div>
</body>

</html>