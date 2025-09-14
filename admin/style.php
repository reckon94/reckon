<?php
//include "action.php";
if (isset($_POST['generalsetting'])) {

    $reckon = $_FILES["reckonlogo"]["name"];
    $tempname[] = $_FILES["reckonlogo"]["tmp_name"];
    $folder[] = "./image/" . $reckon;

    $login = $_FILES["login"]["name"];
    $tempname[] = $_FILES["login"]["tmp_name"];
    $folder[] = "./image/" . $login;

    $demo = $_FILES["demo"]["name"];
    $tempname[] = $_FILES["demo"]["tmp_name"];
    $folder[] = "./image/" . $demo;

    $favicon = $_FILES["favicon"]["name"];
    $tempname[] = $_FILES["favicon"]["tmp_name"];
    $folder[] = "./image/" . $favicon;

    $primarycolor = $_POST["primarycolor"];
    $secondarycolor = $_POST["secondarycolor"];
    $fsize = $_POST["fsize"];
    $fstyle = $_POST["fstyle"];
    $phone = $_POST["phone"];
    $address = $_POST["address"];

    //$_SESSION['GeneralSetting'] = $_POST["generalsettingid"];
    $where = array("ID" => $_POST["generalsettingid"]);
    $my_array = array(
        'ReckonLogo' => $reckon,
        'LoginLogo' => $login,
        'DemoLogo' => $demo,
        'FaviconLogo' => $favicon,
        'PrimaryColor' => $primarycolor,
        'SecondaryColor' => $secondarycolor,
        'FontSize' => $fsize,
        'FontStye' => $fstyle,
        'Phone' =>  $phone,
        'Address' =>  $address
    );
    if ($obj->update_record("general_setting", $where, $my_array)) {
        header("location:general-setting.php");
    }

    //$sql = "INSERT INTO general_setting (ReckonLogo,LoginLogo,DemoLogo,FaviconLogo,PrimaryColor,SecondaryColor,FontSize,FontStye,Phone,Address) VALUES ('$reckon','$login','$demo','$favicon','$primarycolor','$secondarycolor','$fsize','$fstyle','$phone','$address')";
?>

    <?php for ($i = 0; $i < 4; $i++) {
        if (move_uploaded_file($tempname[$i], $folder[$i])) {
        }
    } ?>
    <style>
        <?php
        $where = array("ID" => 1);
        $gereralsettingdata = $obj->select_record("general_setting", $where);
        ?>body {
            background-color: <?php echo $gereralsettingdata["SecondaryColor"];  ?>;
            font-family: <?php echo $gereralsettingdata["FontStye"]; ?>;
            font-style: normal;
            font-size: <?php echo $gereralsettingdata["FontSize"];  ?>;
        }

        .sidebar {
            background: <?php echo $gereralsettingdata["PrimaryColor"];  ?>;
        }

        .sidebar-menu li a {
            font-size: <?php echo $gereralsettingdata["FontSize"];  ?>;
        }

        .fc-daygrid-event{
            background: <?php echo $gereralsettingdata["PrimaryColor"];  ?>;
        }

        /* .header {
            background-color: <?php echo $gereralsettingdata["PrimaryColor"];  ?>;
        } */
    </style>

<?php } else { ?>
    <style>
        <?php
        $where = array("ID" => 1);
        $gereralsettingdata = $obj->select_record("general_setting", $where);
        ?>body {
            background-color: <?php echo $gereralsettingdata["SecondaryColor"];  ?>;
            font-family: <?php echo $gereralsettingdata["FontStye"]; ?>;
            font-style: normal;
            font-size: <?php echo $gereralsettingdata["FontSize"];  ?>;
        }

        .sidebar {
            background: <?php echo $gereralsettingdata["PrimaryColor"];  ?>;
        }

        .sidebar-menu li a {
            font-size: <?php echo $gereralsettingdata["FontSize"];  ?>;
        }

        .fc-daygrid-event{
            background: <?php echo $gereralsettingdata["PrimaryColor"];  ?>;
        }

        /* .header {
            background-color: <?php echo $gereralsettingdata["PrimaryColor"];  ?>;
        } */
    </style>

    <script>
        $(window).scroll(function() {
            var scroll = $(window).scrollTop();
            if (scroll < 80) {
                $('.header').css('background', 'transparent');
            } else {
                $('.header').css('background', '<?php echo $gereralsettingdata["PrimaryColor"];  ?>');
            }
        });
    </script>
<?php } ?>