<?php
include "admin/action.php";
$showAlert = false;
$showError = false;
$existAllert = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST["name"];
  $bname = $_POST["bname"];
  $phone = $_POST["phone"];
  $email = $_POST["email"];
  $city = $_POST["city"];
  $type = $_POST["softwaretypes"];

  $wheredata = array("Phone" => $phone);
  $requestDemoData = $obj->select_record("request_a_demo", $wheredata);

  if ($phone == $requestDemoData["Phone"] || $email == $requestDemoData["Email"]) {
    $existAllert = true;
  } else {
    $exists = false;
    if (($email != "") && $exists == false) {
      $sql = "INSERT into request_a_demo(Name,BusniessName,Phone,Email,City,SoftwareTypes) VALUES ('" . $name . "','" . $bname . "','" . $phone . "','" . $email . "','" . $city . "','" . $type . "')";
      $result = mysqli_query($obj->conn, $sql);
      if ($result) {
        $showAlert = true;
      }
    } else {
      $showError = "Passwords do not match";
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>Reckon Request-A-Demo</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">

  <!-- Favicons -->
  <link href="assets/img/r.png" rel="icon">

  <!-- Boxicons CDN Link -->
  <!-- <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'> -->

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">

  <!-- Fontawesome CSS -->
  <link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
  <link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">

  <!-- Main CSS -->
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/style1.css">

  <!-- Jquery -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


  <?php include "admin/style.php"; ?>

</head>

<body>


  <div>
    <!-- Header -->
    <header class="header mb-5">
      <nav class="navbar navbar-expand-lg header-nav">
        <div class="container-fluid">
          <div>
            <a href="login.php" class="navbar-brand logo">
              <img src="./admin/image/<?php echo $gereralsettingdata["DemoLogo"]; ?>" class="img-fluid" alt="Logo">
            </a>
          </div>
          <ul class="nav">
            <li>
              <div class="header-contact-detail">
                <i class="fas fa-phone-alt" style="color: #fff;"></i>
                <a href="tel:<?php echo $gereralsettingdata["Phone"]; ?>" style="color: #fff;"><?php echo $gereralsettingdata["Phone"]; ?></a>
              </div>
            </li>
          </ul>
        </div>
      </nav>
    </header>
    <!-- /Header -->
  </div>

  <!-- Main Wrapper -->
  <div class="main-wrapper login-body1">
    <div class="login-wrapper1">
      <div class="container">
        <!-- Show Alert -->
        <?php
        if ($showAlert) { ?>
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Success!</strong> Your Request For Demo Has Been Submit
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">x</span>
            </button>
          </div>
        <?php } ?>
        <?php if ($showError) { ?>
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error!</strong> <?php echo $showError; ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">x</span>
            </button>
          </div>
        <?php } ?>
        <?php if ($existAllert) { ?>
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Warning!</strong> User with same phone/email is already exists!
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">x</span>
            </button>
          </div>
        <?php } ?>
        <!-- /Show Alert -->
        <div class="loginbox1">
          <div class="login-left1">
            <img class="img-fluid" src="./admin/image/<?php echo $gereralsettingdata["DemoLogo"]; ?>" alt="Logo">
            <!-- <img class="img-fluid" src="assets/img/Frame 1953.svg" alt="Logo"> -->
          </div>
          <div class="login-right1">
            <div class="login-right-wrap1">
              <h5>Request a Demo</h5>
              <p class="account-subtitle" style="font-size:small;">Please Provide Busniess Information</p>

              <!-- Form -->
              <form action="" class="needs-validation" method="POST" novalidate>
                <div class="row mb-3">
                  <div class="col-md-6 pb-3">
                    <div class="form-outline">
                      <input type="text" name="name" placeholder="Full Name" pattern="([a-zA-Z',.-]+( [a-zA-Z',.-]+)*){2,30}" class="form-control form-control-lg" required />
                      <div class="invalid-feedback">
                        Choose Name
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-outline">
                      <input type="text" name="bname" id="BusniessName" placeholder="Company Name" pattern="([a-zA-Z',.-]+( [a-zA-Z',.-]+)*){2,30}" class="form-control form-control-lg" required />
                      <div class="invalid-feedback">
                        Choose company name
                      </div>
                    </div>
                  </div>
                </div>
                <div class="row mb-3">
                  <div class="col-md-6 pb-3">
                    <div class="form-outline datepicker w-100">
                      <input type="email" name="email" placeholder="Email" class="form-control form-control-lg" id="mail" pattern="[A-Z0-9a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,3}$" required />
                      <div class="invalid-feedback">
                        Choose abc@company.com
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-outline">
                      <input type="text" id="number" maxlength="12" name="phone" placeholder="Contact" class="form-control" required>
                      <div class="invalid-feedback">
                        Choose contact
                      </div>
                    </div>
                  </div>
                </div>
                <div class="row mb-3">
                  <div class="col-md-12">
                    <div class="form-group">
                      <?php
                      error_reporting(E_ALL);
                      ini_set('display_errors', 1);

                      $filename = 'pk.txt';
                      $eachlines = file($filename, FILE_IGNORE_NEW_LINES);
                      ?>
                      <select class="js-example-responsive form-control" style="width: 100%" name="city" required>
                        <option aria-readonly="true" selected disabled>Select City</option>
                        <?php foreach ($eachlines as $lines) { ?>
                          <option value="<?php echo $lines; ?>"> <?php echo $lines; ?> </option>
                        <?php } ?>
                      </select>
                    </div>
                  </div>
                </div>

                <div class="row mb-3">
                  <div class="col-md-12">
                    <div class="form-group">
                      <select class="js-example-responsive form-control" style="width: 100%" name="softwaretypes" required>
                        <option aria-readonly="true" disabled selected>Select Software Types</option>
                        <option value="Retail Management System">Retail Management System</option>
                        <option value="Gym Management System">Gym Management System</option>
                        <option value="Salon Management System">Salon Management System</option>
                        <option value="Club Management System">Club Management System</option>
                        <option value="Practice Management System">Practice Management System</option>
                        <option value="Event Management System">Event Management System</option>
                      </select>
                    </div>
                  </div>
                </div>

                <div class="pb-2">
                  <input class="btn btn-lg w-100" name="" style="color:#fff; background: #00D3F3;" type="submit" value="Submit" />
                </div>
                <div class="text-center dont-have"><small>Have an account?</small><a href="login.php" style="color:#00D3F3; padding-left:3px;">Login</a></div>
              </form>
              <!-- /Form -->
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- /Main Wrapper -->



  <!-- Contact Number Dashes Code -->
  <script>
   // $("#txtnumber").mask("9999-9999-9999-9999");
    $(function() {

    	$('#number').keydown(function(e) {
    		var key = e.charCode || e.keyCode || 0;
    		$text = $(this);
    		if (key !== 8 && key !== 9) {
    			if ($text.val().length === 4) {
    				$text.val($text.val() + '-');
    			}

    		}

    		return (key == 8 || key == 9 || key == 46 || (key >= 48 && key <= 57) || (key >= 96 && key <= 105));
    	})
    });

    // $(function() {

    // 	$('#cnicnumber').keydown(function(e) {
    // 		var key = e.charCode || e.keyCode || 0;
    // 		$text = $(this);
    // 		if (key !== 8 && key !== 9) {
    // 			if ($text.val().length === 5) {
    // 				$text.val($text.val() + '-');
    // 			}
    // 			if ($text.val().length === 13) {
    // 				$text.val($text.val() + '-');
    // 			}
    // 		}

    // 		return (key == 8 || key == 9 || key == 46 || (key >= 48 && key <= 57) || (key >= 96 && key <= 105));
    // 	})
    // });
  </script>

  <!-- Dropdown Selection -->
  <script>
    $(document).ready(function() {
      $('.js-example-responsive').select2({
        width: 'resolve',
        theme: "classic"
      });
    });
  </script>

  <!-- jQuery -->
  <script src="assets/js/jquery-3.2.1.min.js"></script>

  <!-- Form-Validation js -->
  <script src="admin/assets/js/form-validation.js"></script>

  <!-- Slimscroll JS -->
  <script src="assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>

  <!-- Bootstrap Core JS -->
  <script src="assets/js/popper.min.js"></script>
  <script src="assets/js/bootstrap.min.js"></script>

  <!-- Custom JS -->
  <script src="assets/js/script.js"></script>

</body>

</html>