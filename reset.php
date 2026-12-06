<?php
	# Amita: choose a new password (opened after email verification on forgot.php)
	include "db.php";
	include "includes/auth.php";
	include "includes/halls.php";

	$error = "";
	$done = false;
	$valid = false;
	$isLocal = in_array($_SERVER["REMOTE_ADDR"], array("127.0.0.1", "::1"));

	# Only allow a reset in the same local browser session, for 30 minutes.
	if($isLocal && isset($_SESSION["password_reset"])){
		$reset = $_SESSION["password_reset"];
		$id = (int)$reset["id"];
		$result = $connection->query("SELECT password_hash FROM users WHERE id = $id");
		if($result->num_rows == 1 && $reset["expires"] > time()){
			$row = $result->fetch_assoc();
			$valid = hash_equals($row["password_hash"], $reset["password_hash"]);
		}
	}
	if(!$valid){
		unset($_SESSION["password_reset"]);
	}

	if($valid && $_SERVER["REQUEST_METHOD"] == "POST"){
		$pass = $_POST["password"];
		if(strlen($pass) < 8){
			$error = "Your password needs at least 8 characters.";
		}elseif($pass != $_POST["password2"]){
			$error = "The two passwords don't match.";
		}else{
			$hash = password_hash($pass, PASSWORD_DEFAULT);
			$connection->query("UPDATE users SET password_hash = '$hash' WHERE id = $id");
			# Log out every computer that was staying logged in
			$connection->query("DELETE FROM remember_tokens WHERE user_id = $id");
			unset($_SESSION["password_reset"]);
			$done = true;
		}
	}

	$pageTitle = "New password";
	$hall = "";
	$active = "";
	$publicPage = true;
	include "includes/header.php";
?>
		<div class="content">
			<div class="row" id="loginRow">
				<div id="loginIntro">
					<h1>Choose a new password</h1>
				</div>
				<div class="box" id="loginBox">
					<?php if($done){ ?>
						<p><b>Your password has been changed.</b></p>
						<a class="button fullButton" href="index.php">Log in</a>
					<?php }elseif(!$valid){ ?>
						<p class="error">This password reset has expired or was already used.</p>
						<a class="button fullButton" href="forgot.php">Try again</a>
					<?php }else{ ?>
						<form method="post" action="reset.php">
							<label for="password">New password (at least 8 characters)</label>
							<input type="password" id="password" name="password" minlength="8" required/>
							<label for="password2">Confirm new password</label>
							<input type="password" id="password2" name="password2" minlength="8" required/>
							<p class="error"><?php echo $error; ?></p>
							<input type="submit" class="button fullButton" value="Save new password"/>
						</form>
					<?php } ?>
				</div>
			</div>
		</div>
<?php include "includes/footer.php"; ?>
