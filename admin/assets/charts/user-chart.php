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
                $sql = "SELECT Role, count(Role) as number FROM add_user  WHERE is_deleted = 0 AND Busniessid = " . $_SESSION['User'] . " AND Role != 'Super Admin' GROUP BY Role";
                $query = mysqli_query($obj->conn, $sql);
                while ($row = mysqli_fetch_array($query)) {
                    echo "['" . $row["Role"] . "', " . $row["number"] . "],";
                }
                ?>
            ]);

            // Instantiate and draw our chart, passing in some options.
            var chart = new google.visualization.PieChart(document.getElementById('donutchart_2'));
            chart.draw(data, {
                width: 310,
                height: 170,
                pieHole: 0.7,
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
                title: "Role Wise Users",
                slices: {
                    0: {
                        color: '#FF5BF8'
                    },
                    1: {
                        color: '#2AC4F4'
                    },
                    2: {
                        color: '#F24E1E'
                    },
                    3: {
                        color: '#1EF240'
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
    <div id="donutchart_2"></div>
</body>

</html>