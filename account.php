<?php
	# Amita: My Account. Change your name, your hall, or your password.
	include "db.php";
	include "includes/auth.php";
	require_login();
	include "includes/halls.php";

	$userId = $_SESSION["user_id"];
	$saveMessage = "";
	$passwordMessage = "";

	if($_SERVER["REQUEST_METHOD"] == "POST"){
		# Form 1: name and hall
		if(isset($_POST["saveInfo"])){
			$newName = clean($_POST["fullName"]);
			$newHall = clean($_POST["hall"]);
			if(empty($newName)){
				$saveMessage = "<span class='error'>Your name can't be blank.</span>";
			}elseif(!array_key_exists($newHall, $halls)){
				$saveMessage = "<span class='error'>Please pick a residence hall.</span>";
			}else{
				$connection->query("UPDATE users SET name = '$newName', hall_key = '$newHall' WHERE id = $userId");
				$_SESSION["name"] = trim($_POST["fullName"]); # not the SQL-escaped copy
				$_SESSION["hall"] = $newHall;

				# CF tools depend on the hall, so check the role again
				$role = role_for(clean($_SESSION["email"]), $newHall);
				$connection->query("UPDATE users SET role = '$role' WHERE id = $userId");
				$_SESSION["role"] = $role;
				$saveMessage = "Saved! Your hall is now ".show($halls[$newHall]["name"]).".";
			}
		}

		# Form 2: password
		if(isset($_POST["savePassword"])){
			$current = $_POST["currentPassword"];
			$new = $_POST["newPassword"];
			$row = $connection->query("SELECT password_hash FROM users WHERE id = $userId")->fetch_assoc();
			if(!password_verify($current, $row["password_hash"])){
				$passwordMessage = "<span class='error'>Your current password isn't right.</span>";
			}elseif(strlen($new) < 8){
				$passwordMessage = "<span class='error'>Your new password needs at least 8 characters.</span>";
			}else{
				$hash = password_hash($new, PASSWORD_DEFAULT);
				$connection->query("UPDATE users SET password_hash = '$hash' WHERE id = $userId");
				# Log out other computers, keep this one
				$connection->query("DELETE FROM remember_tokens WHERE user_id = $userId");
				remember_me($userId);
				$passwordMessage = "Password changed.";
			}
		}
	}

	$myHall = $_SESSION["hall"];
	# Count CFs and known floors for the student's saved hall.
	$cfCount = null;
	$floorCount = null;
	$safeHall = $connection->real_escape_string($myHall);
	try{
		$result = $connection->query("SELECT COUNT(*) AS cf_count, COUNT(DISTINCT NULLIF(TRIM(floor), '')) AS floor_count FROM cfs WHERE hall_key = '$safeHall'");
		if($result){
			$stats = $result->fetch_assoc();
			$cfCount = (int)$stats["cf_count"];
			$floorCount = (int)$stats["floor_count"];
		}
	}catch(Exception $e){
		# The CF table may not be imported yet.
	}

	# Show the current account type using the existing authorization helpers.
	$roleName = "Student";
	if(isStaff()){
		$roleName = "Admin / Staff";
	}elseif(isCF()){
		$roleName = "Community Facilitator (CF)";
	}
	$pageTitle = "My Account";
	$hall = "";
	$active = "account";
	include "includes/header.php";
?>
		<div class="content">
			<h1>My Account</h1>
			<p class="subtitle">Check your info and change your residence hall if you move.</p>
			<div class="row" id="accountRow">
				<div id="accountForms">
					<div class="box">
						<h2>Account type</h2>
						<?php
							# CFs and staff get a check mark so it's clear they're verified
							if(isCF() || isStaff()){
								echo "<p class='roleBadge'>&#10003; ".show($roleName)."</p>";
							}else{
								echo "<p class='roleBadge studentBadge'>".show($roleName)."</p>";
							}
						?>
					</div>
					<br/>
					<div class="box">
						<h2>My info</h2>
						<form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" onsubmit="return checkInfo()">
							<label for="fullName">Full name</label>
							<input type="text" id="fullName" name="fullName" value="<?php echo show($_SESSION["name"]); ?>"/>
							<label for="email">SCU email</label>
							<input type="email" id="email" value="<?php echo show($_SESSION["email"]); ?>" disabled/>
							<p class="small">Your SCU email can't be changed.</p>
							<label for="hall">Residence hall</label>
							<select id="hall" name="hall">
								<?php
									foreach($halls as $key => $h){
										$selected = "";
										if($key == $myHall){
											$selected = "selected";
										}
										echo "<option value='$key' $selected>".show($h["name"])."</option>";
									}
								?>
							</select>
							<p class="small">Moved halls? Pick your new hall and save. Your Home page will switch to that hall.</p>
							<p id="saveMessage"><?php echo $saveMessage; ?></p>
							<input type="submit" class="button" name="saveInfo" value="Save changes"/>
							<a class="button outlineButton" href="home.php?hall=<?php echo $myHall; ?>">Cancel</a>
						</form>
					</div>
					<br/>
					<div class="box">
						<h2>Password</h2>
						<form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" onsubmit="return checkPassword()">
							<label for="currentPassword">Current password</label>
							<input type="password" id="currentPassword" name="currentPassword"/>
							<label for="newPassword">New password (at least 8 characters)</label>
							<input type="password" id="newPassword" name="newPassword"/>
							<p id="passwordMessage"><?php echo $passwordMessage; ?></p>
							<input type="submit" class="button outlineButton" name="savePassword" value="Change password"/>
						</form>
					</div>
					<br/>
					<div class="box" id="logoutBox">
						<div>
							<h2>Log out</h2>
							<p class="small">Done for now? Log out of your account on this device.</p>
						</div>
						<a class="button" href="logout.php">Log out</a>
					</div>
				</div>
				<div class="box" id="yourHall">
					<img src="<?php echo $halls[$myHall]["photo"]; ?>" alt="Your residence hall"/>
					<div class="eventInfo">
						<p class="label">YOUR HALL</p>
						<h2><?php echo show($halls[$myHall]["name"]); ?></h2>
						<p class="small" style="margin: 6px 0;">
							<?php echo $cfCount === null ? "CF count coming soon" : $cfCount.($cfCount == 1 ? " CF" : " CFs"); ?>
							&middot;
							<?php echo $floorCount > 0 ? $floorCount.($floorCount == 1 ? " floor" : " floors") : "Floor count coming soon"; ?>
						</p>
						<p style="margin: 6px 0 0;"><a style="font-weight: bold; color: #862633;" href="home.php?hall=<?php echo show($myHall); ?>">Go to <?php echo show($halls[$myHall]["short_name"]); ?> Home</a></p>

					</div>
				</div>
			</div>
		</div>
		<script src="scripts/myaccount.js"></script>
<?php include "includes/footer.php"; ?>
