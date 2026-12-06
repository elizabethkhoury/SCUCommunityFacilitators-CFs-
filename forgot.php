<?php
	# Amita: "Forgot password?" page
	include "db.php";
	include "includes/auth.php";
	include "includes/halls.php";
	include "includes/hcaptcha.php";

	$error = "";
	$email = "";

	# Direct password reset is only allowed on the local demo computer.
	$isLocal = in_array($_SERVER["REMOTE_ADDR"], array("127.0.0.1", "::1"));

	if($_SERVER["REQUEST_METHOD"] == "POST"){
		unset($_SESSION["password_reset"]);
		$email = strtolower(trim($_POST["email"]));
		if(empty($email)){
			$error = "Please enter your SCU email.";
		}elseif(!verify_hcaptcha()){
			$error = "Please complete the captcha.";
		}elseif(!$isLocal){
			$error = "Password reset by email isn't set up yet. Please ask the site's administrator for help.";
		}else{
			$safeEmail = $connection->real_escape_string($email);
			$result = $connection->query("SELECT id, password_hash FROM users WHERE email = '$safeEmail'");
			if($result->num_rows == 1){
				$row = $result->fetch_assoc();
				$_SESSION["password_reset"] = array(
					"id" => (int)$row["id"],
					"expires" => time() + (30 * 60),
					"password_hash" => $row["password_hash"]
				);
				header("Location: reset.php");
				exit();
			}else{
				$error = "There's no account with that email.";
			}
		}
	}

	$pageTitle = "Forgot password";
	$hall = "";
	$active = "";
	$publicPage = true;
	include "includes/header.php";
?>
		<div class="content">
			<div class="row" id="loginRow">
				<div id="loginIntro">
					<h1>Forgot your password?</h1>
					<p class="bigText">Enter your SCU email to choose a new one.</p>
				</div>
				<div class="box" id="loginBox">
					<h1>Reset password</h1>
					<form method="post" action="forgot.php">
						<label for="email">SCU email</label>
						<input type="email" id="email" name="email" placeholder="name@scu.edu" value="<?php echo show($email); ?>" required/>
						<?php hcaptcha_box(); ?>
						<p class="error"><?php echo $error; ?></p>
						<input type="submit" class="button fullButton" value="Continue"/>
					</form>
					<p class="small"><a href="index.php">&larr; Back to log in</a></p>
				</div>
			</div>
		</div>
<?php include "includes/footer.php"; ?>
