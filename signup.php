<?php
	# Amita: create an account
	include "db.php";
	include "includes/auth.php";
	include "includes/halls.php";
	include "includes/hcaptcha.php";

	$error = "";
	$name = "";
	$email = "";
	$hallPicked = "";

	if($_SERVER["REQUEST_METHOD"] == "POST"){
		$name = clean($_POST["name"]);
		$email = strtolower(clean($_POST["email"]));
		$pass = $_POST["password"];
		$hallPicked = clean($_POST["hall"]);

		if(empty($name)){
			$error = "Please enter your name.";
		}elseif(empty($email)){
			$error = "Please enter your SCU email.";
		}elseif(empty($pass)){
			$error = "Please create a password.";
		}elseif(empty($hallPicked)){
			$error = "Please pick your residence hall.";
		}elseif(!preg_match("/^[a-zA-Z0-9._-]+@scu\.edu$/", $email)){
			$error = "Please use your @scu.edu email.";
		}elseif(strlen($pass) < 8){
			$error = "Your password needs at least 8 characters.";
		}elseif(!array_key_exists($hallPicked, $halls)){
			$error = "Please pick your residence hall.";
		}elseif(!verify_hcaptcha()){
			$error = "Please complete the captcha.";
		}else{
			$result = $connection->query("SELECT id FROM users WHERE email = '$email'");
			if($result->num_rows > 0){
				$error = "There is already an account with that email. Try logging in.";
			}else{
				# CFs and staff are found by their SCU email, so they get the CF tools
				$role = role_for($email, $hallPicked);

				$hash = password_hash($pass, PASSWORD_DEFAULT);
				$connection->query("INSERT INTO users (name, email, password_hash, hall_key, role) VALUES ('$name', '$email', '$hash', '$hallPicked', '$role')");

				# Log them in and send them to the hall they picked
				session_regenerate_id(true);
				$_SESSION["user_id"] = $connection->insert_id;
				$_SESSION["name"] = trim($_POST["name"]); # not the SQL-escaped copy
				$_SESSION["email"] = $email;
				$_SESSION["hall"] = $hallPicked;
				$_SESSION["role"] = $role;
				$_SESSION["is_new"] = true;
				forget_me();
				remember_me($_SESSION["user_id"]);
				header("Location: home.php?hall=".$hallPicked);
				exit();
			}
		}
	}

	# Show back exactly what they typed (clean() adds backslashes for SQL)
	if(isset($_POST["name"])){
		$name = trim($_POST["name"]);
		$email = trim($_POST["email"]);
	}

	$pageTitle = "Create your account";
	$hall = "";
	$active = "";
	$publicPage = true;
	include "includes/header.php";
?>
		<div class="content">
			<h1>Create your account</h1>
			<p class="subtitle">This only takes a minute. After this, you go straight to your hall.</p>
			<div class="row" id="accountRow">
				<div class="box">
					<form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" onsubmit="return checkSignup()">
						<label for="name">Full name</label>
						<input type="text" id="name" name="name" placeholder="e.g. Alex Bronco" value="<?php echo show($name); ?>" autofocus/>
						<label for="email">SCU email</label>
						<input type="email" id="email" name="email" placeholder="name@scu.edu" value="<?php echo show($email); ?>"/>
						<label for="password">Create a password</label>
						<input type="password" id="password" name="password" placeholder="At least 8 characters"/>
						<hr/>
						<h3>Which hall do you live in?</h3>
						<label for="hall">Residence hall</label>
						<select id="hall" name="hall" style="width:95%">
							<option value="">Select your hall</option>
							<?php
								foreach($halls as $key => $h){
									$selected = "";
									if($key == $hallPicked){
										$selected = "selected";
									}
									echo "<option value='$key' $selected>".show($h["name"])."</option>";
								}
							?>
						</select>
						<?php hcaptcha_box(); ?>
						<p id="signupMessage" class="error"><?php echo $error; ?></p>
						<input type="submit" class="button" value="Create account &amp; go to my hall"/>
					</form>
					<p class="small">Already have an account? <a href="index.php">Log in</a></p>
				</div>
				<div class="box" style="flex:none; width:380px">
					<h3>How it works</h3>
					<ol class="steps">
						<li>Sign up with your SCU email.</li>
						<li>Pick your residence hall from the list.</li>
						<li>You land on your hall's home page, like "Welcome to Graham Hall!"</li>
					</ol>
				</div>
			</div>
		</div>
		<script src="scripts/account.js"></script>
<?php include "includes/footer.php"; ?>
