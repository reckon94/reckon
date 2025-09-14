<!-- User Menu -->
<?php if ($_SESSION['UserId']) : ?>
	<li class="nav-item dropdown has-arrow">
		<a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">
			<?php
			$where = array("BusniessCode" => $_SESSION['User']);
			$row = $obj->select_record("add_busniess_account", $where);
			?>
			<span class="user-img">
				<p class="text-muted mb-0"><?php echo $row['BusniessName']; ?></p>
			</span>
		</a>
		<div class="dropdown-menu">
			<div class="user-header">
				<div class="avatar avatar-sm">
					<img src="./image/<?php echo $gereralsettingdata["FaviconLogo"]; ?>" alt="User Image" class="avatar-img rounded-circle">
					<!-- <img src="assets/img/profiles/avatar-01.jpg" alt="User Image" class="avatar-img rounded-circle"> -->
				</div>
				<div class="user-text">
					<?php
					$where = array("ID" => $_SESSION['UserId']);
					$rowData = $obj->select_record_where("add_user", $where);
					foreach ($rowData as $row) {
					?>
						<h6>
							<?php echo $row['Name']; ?>
						</h6>
						<p class="text-muted mb-0"><?php echo $row['Role']; ?></p>
					<?php } ?>
				</div>
			</div>
			<a class="dropdown-item" href="profile.php">My Profile</a>
			<?php if ($_SESSION['UserRole'] == 'Super Admin' || $obj->checkPermission("Settings", "Read") == true) { ?>
				<a class="dropdown-item" href="user-setting.php">Settings</a>
			<?php } ?>
			<!-- <a class="dropdown-item" data-toggle="modal" href="#delete_modal_menu"><i class="fa fa-trash-o m-r-5"></i> Delete</a> -->
			<a class="dropdown-item" href="session-destroy.php?action=logout">Logout</a>
		</div>
	</li>
<?php endif ?>
<!-- /User Menu -->


<!-- Delete Modal -->
<div class="modal fade" id="delete_modal_menu" aria-hidden="true" role="dialog">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Delete</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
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