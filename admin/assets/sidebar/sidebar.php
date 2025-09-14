<?php if ($_SESSION['UserRole'] == 'Super Admin') { ?>
    <!-- /Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="side-left">
            <a href="index.php" class="logo">
                <img class="img-fluid" src="./image/<?php echo $gereralsettingdata['ReckonLogo']; ?>" alt="Logo">
            </a>

            <!-- Mobile Menu Toggle -->
            <a class="mobile_btn" id="toggle_btn">
                <i class="fa fa-align-right"></i>
            </a>
            <!-- /Mobile Menu Toggle -->

        </div>
        <div class="sidebar-inner slimscroll">
            <div id="sidebar-menu" class="sidebar-menu">
                <ul class="nav-itme nav-sidebar-itme">
                    <li class="<?= (basename($_SERVER['PHP_SELF']) == "index.php") ? "active" : ""; ?>">
                        <a href="index.php"><i class="fe fe-home"></i> <span>Dashboard</span></a>
                    </li>
                    <li class="<?= (basename($_SERVER['PHP_SELF']) == "user.php") ? "active" : ""; ?>">
                        <a href="user.php"><i class="fe fe-user"></i> <span>User</span></a>
                    </li>
                    <li class="<?= (basename($_SERVER['PHP_SELF']) == "scheduling.php") ? "active" : ""; ?>">
                        <a href="scheduling.php"><i class="fe fe-calendar"></i> <span>Scheduling</span></a>
                    </li>
                    <li class="<?= (basename($_SERVER['PHP_SELF']) == "customers.php") ? "active" : ""; ?>">
                        <a href="customers.php"><i class="fe fe-user-plus"></i> <span>Customers</span></a>
                    </li>
                    <li class="submenu with-sub">
                        <a href="#"><i class="fe fe-money"></i> <span> Inventory </span> <span class="menu-arrow"></span></a>
                        <ul style="display: none;" class="nav-item-sub sidebar-nav-sub">
                            <li class="<?= (basename($_SERVER['PHP_SELF']) == "items.php") ? "active" : ""; ?>">
                                <a href="items.php"><span>Items</span></a>
                            </li>
                            <li class="<?= (basename($_SERVER['PHP_SELF']) == "inventory.php") ? "active" : ""; ?>">
                                <a href="inventory.php"><span>Inventory</span></a>
                            </li>
                            <li class="<?= (basename($_SERVER['PHP_SELF']) == "inventory-consumptions.php") ? "active" : ""; ?>">
                                <a href="inventory-consumptions.php"><span>Consumptions</span></a>
                            </li>
                            <li class="<?= (basename($_SERVER['PHP_SELF']) == "inventory-suppliers.php") ? "active" : ""; ?>">
                                <a href="inventory-suppliers.php"><span>Suppliers</span></a>
                            </li>
                        </ul>
                    </li>
                    <li class="submenu with-sub">
                        <a href="#"><i class="fe fe-money"></i> <span> Accounts </span> <span class="menu-arrow"></span></a>
                        <ul style="display: none;" class="nav-item-sub sidebar-nav-sub">
                            <li class="<?= (basename($_SERVER['PHP_SELF']) == "expenses.php") ? "active" : ""; ?>"><a href="expenses.php"> Expenses </a></li>
                        </ul>
                    </li>
                    <li class="submenu with-sub">
                        <a href="#"><i class="fe fe-file"></i> <span> Reports </span> <span class="menu-arrow"></span></a>
                        <ul style="display: none;" class="nav-item-sub sidebar-nav-sub">
                            <li class="<?= (basename($_SERVER['PHP_SELF']) == "financial-reports.php") ? "active" : ""; ?>"><a href="financial-reports.php"> Financial </a></li>
                        </ul>
                    </li>
                    <hr>
                    <li class="submenu with-sub">
                        <a href="#"><i class="fe fe-user"></i> <span> Admin </span> <span class="menu-arrow"></span></a>
                        <ul style="display: none;" class="nav-item-sub sidebar-nav-sub">
                            <li class="<?= (basename($_SERVER['PHP_SELF']) == "busniess-account.php") ? "active" : ""; ?>"><a href="busniess-account.php"> Busniess Account </a></li>
                            <li class="<?= (basename($_SERVER['PHP_SELF']) == "trail-request.php") ? "active" : ""; ?>"><a href="trail-request.php"> Trail Request </a></li>
                            <li class="<?= (basename($_SERVER['PHP_SELF']) == "unlock-user.php") ? "active" : ""; ?>"><a href="unlock-user.php"> Unlock User </a></li>
                            <li class="<?= (basename($_SERVER['PHP_SELF']) == "general-setting.php") ? "active" : ""; ?>"><a href="general-setting.php"> General Settings </a></li>
                            <li class="<?= (basename($_SERVER['PHP_SELF']) == "super-admin.php") ? "active" : ""; ?>"><a href="super-admin.php"> Super Admin </a></li>
                        </ul>
                    </li>
                    <hr>
                    <li class="submenu with-sub">
                        <a href="#"><i class="fe fe-unlock"></i> <span> Setting </span> <span class="menu-arrow"></span></a>
                        <ul style="display: none;" class="nav-item-sub sidebar-nav-sub">
                            <li class="<?= (basename($_SERVER['PHP_SELF']) == "error-404.php") ? "active" : ""; ?>"><a href="error-404.php"> Busniess Setting </a></li>
                            <li class="<?= (basename($_SERVER['PHP_SELF']) == "pricing-list.php") ? "active" : ""; ?>"><a href="pricing-list.php">Pricing List</a></li>
                            <li class="<?= (basename($_SERVER['PHP_SELF']) == "expenses-category.php") ? "active" : ""; ?>"><a href="expenses-category.php"> Expenses Category </a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!-- Sidebar End-->
<?php
} elseif ($_SESSION['UserRole'] == 'Specialist' || $_SESSION['UserRole'] == 'Receptionlist' || $_SESSION['UserRole'] == 'Accountant' || $_SESSION['UserRole'] == 'Admin') {
?>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="side-left">
            <a href="index.html" class="logo">
                <img class="img-fluid" src="./image/<?php echo $gereralsettingdata['ReckonLogo']; ?>" alt="Logo">
            </a>

            <!--<i class='bx bx-menu' id="btn" ></i>-->

            <!-- Mobile Menu Toggle -->
            <a class="mobile_btn" id="toggle_btn">
                <i class="fa fa-align-right"></i>
            </a>
            <!-- /Mobile Menu Toggle -->

        </div>
        <div class="sidebar-inner slimscroll">
            <div id="sidebar-menu" class="sidebar-menu">
                <ul class="nav-itme nav-sidebar-itme">
                    <?php if ($obj->checkPermission("Dashboard", "Read") == true) { ?>
                        <li class="<?= (basename($_SERVER['PHP_SELF']) == "index.php") ? "active" : ""; ?>">
                            <a href="index.php"><i class="fe fe-home"></i> <span>Dashboard</span></a>
                        </li>
                    <?php } ?>
                    <?php if ($obj->checkPermission("User", "Read") == true) { ?>
                        <li class="<?= (basename($_SERVER['PHP_SELF']) == "user.php") ? "active" : ""; ?>">
                            <a href="user.php"><i class="fe fe-user"></i> <span>User</span></a>
                        </li>
                    <?php } ?>
                    <?php if ($obj->checkPermission("Scheduling", "Read") == true) { ?>
                        <li class="<?= (basename($_SERVER['PHP_SELF']) == "scheduling.php") ? "active" : ""; ?>">
                            <a href="scheduling.php"><i class="fe fe-calendar"></i> <span>Scheduling</span></a>
                        </li>
                    <?php } ?>
                    <?php if ($obj->checkPermission("Customers", "Read") == true) { ?>
                        <li class="<?= (basename($_SERVER['PHP_SELF']) == "customers.php") ? "active" : ""; ?>">
                            <a href="customers.php"><i class="fe fe-user-plus"></i> <span>Customers</span></a>
                        </li>
                    <?php } ?>
                    <?php if ($obj->checkPermission("Accounts", "Read") == true) { ?>
                        <li class="submenu with-sub">
                            <a href="#"><i class="fe fe-money"></i> <span> Accounts </span> <span class="menu-arrow"></span></a>
                            <ul style="display: none;" class="nav-item-sub sidebar-nav-sub">
                                <?php if ($obj->checkPermission("Account-Expenses", "Read") == true) { ?>
                                    <li class="<?= (basename($_SERVER['PHP_SELF']) == "expenses.php") ? "active" : ""; ?>"><a href="expenses.php"> Expenses </a></li>
                                <?php } ?>
                            </ul>
                        </li>
                    <?php } ?>
                    <?php if ($obj->checkPermission("Reports", "Read") == true) { ?>
                        <li class="submenu with-sub">
                            <a href="#"><i class="fe fe-file"></i> <span> Reports </span> <span class="menu-arrow"></span></a>
                            <ul style="display: none;" class="nav-item-sub sidebar-nav-sub">
                                <?php if ($obj->checkPermission("Financial-Reports", "Read") == true) { ?>
                                    <li class="<?= (basename($_SERVER['PHP_SELF']) == "financial-reports.php") ? "active" : ""; ?>"><a href="financial-reports.php"> Financial </a></li>
                                <?php } ?>
                            </ul>
                        </li>
                    <?php } ?>
                    <hr>
                    <?php if ($obj->checkPermission("Admin", "Read") == true) { ?>
                        <li class="submenu with-sub">
                            <a href="#"><i class="fe fe-user"></i> <span> Admin </span> <span class="menu-arrow"></span></a>
                            <ul style="display: none;" class="nav-item-sub sidebar-nav-sub">
                                <?php if ($obj->checkPermission("Admin - Busniess Account", "Read") == true) { ?>
                                    <li class="<?= (basename($_SERVER['PHP_SELF']) == "busniess-account.php") ? "active" : ""; ?>"><a href="busniess-account.php"> Busniess Account </a></li>
                                <?php } ?>
                                <?php if ($obj->checkPermission("Admin - Trail Request", "Read") == true) { ?>
                                    <li class="<?= (basename($_SERVER['PHP_SELF']) == "trail-request.php") ? "active" : ""; ?>"><a href="trail-request.php"> Trail Request </a></li>
                                <?php } ?>
                                <?php if ($obj->checkPermission("Admin - Unlock User", "Read") == true) { ?>
                                    <li class="<?= (basename($_SERVER['PHP_SELF']) == "unlock-user.php") ? "active" : ""; ?>"><a href="unlock-user.php"> Unlock User </a></li>
                                <?php } ?>
                                <?php if ($obj->checkPermission("Admin - General Settings", "Read") == true) { ?>
                                    <li class="<?= (basename($_SERVER['PHP_SELF']) == "general-setting.php") ? "active" : ""; ?>"><a href="general-setting.php"> General Settings </a></li>
                                <?php } ?>
                                <?php if ($obj->checkPermission("Admin - Super Admin", "Read") == true) { ?>
                                    <li class="<?= (basename($_SERVER['PHP_SELF']) == "super-admin.php") ? "active" : ""; ?>"><a href="super-admin.php"> Super Admin </a></li>
                                <?php } ?>
                            </ul>
                        </li>
                    <?php } ?>
                    <hr>
                    <?php if ($obj->checkPermission("Settings", "Read") == true) { ?>
                        <li class="submenu with-sub">
                            <a href="#"><i class="fe fe-unlock"></i> <span> Setting </span> <span class="menu-arrow"></span></a>
                            <ul style="display: none;" class="nav-item-sub sidebar-nav-sub">
                                <?php if ($obj->checkPermission("Setting - Busniess Settings", "Read") == true) { ?>
                                    <li class="<?= (basename($_SERVER['PHP_SELF']) == "error-404.php") ? "active" : ""; ?>"><a href="error-404.php"> Busniess Setting </a></li>
                                <?php } ?>
                                <?php if ($obj->checkPermission("Setting - Pricing List", "Read") == true) { ?>
                                    <li class="<?= (basename($_SERVER['PHP_SELF']) == "pricing-list.php") ? "active" : ""; ?>"><a href="pricing-list.php">Pricing List</a></li>
                                <?php } ?>
                                <?php if ($obj->checkPermission("Setting - Expenses Category", "Read") == true) { ?>
                                    <li class="<?= (basename($_SERVER['PHP_SELF']) == "expenses-category.php") ? "active" : ""; ?>"><a href="expenses-category.php"> Expenses Category </a></li>
                                <?php } ?>
                            </ul>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </div>
    <!-- /Sidebar End -->
<?php } ?>