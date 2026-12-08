<?php
	# Amita: log in page (the first page anyone sees)
	include "db.php";
	include "includes/auth.php";
	include "includes/halls.php";
	include "includes/hcaptcha.php";

	# Already logged in? Go straight to your hall.
	if(isset($_SESSION["user_id"])){
		header("Location: home.php?hall=".$_SESSION["hall"]);
		exit();
	}

	$error = "";
	$email = "";
	$remember = "";

	# If they checked "Remember my email" last time, the cookie fills it in
	if(isset($_COOKIE["cf_email"])){
		$email = $_COOKIE["cf_email"];
		$remember = "checked";
	}

	if($_SERVER["REQUEST_METHOD"] == "POST"){
		$email = strtolower(clean($_POST["email"]));
		$pass = $_POST["password"];

		if(empty($email) || empty($pass)){
			$error = "Please enter your email and password.";
		}elseif(!verify_hcaptcha()){
			$error = "Please complete the captcha.";
		}else{
			$result = $connection->query("SELECT * FROM users WHERE email = '$email'");
			if($result->num_rows == 1){
				$row = $result->fetch_assoc();
				if(password_verify($pass, $row["password_hash"])){
					# Save who is logged in, then send them to the hall they picked at sign up
					session_regenerate_id(true);
					$_SESSION["user_id"] = $row["id"];
					$_SESSION["name"] = $row["name"];
					$_SESSION["email"] = $row["email"];
					$_SESSION["hall"] = $row["hall_key"];
					$_SESSION["role"] = role_for($email, $row["hall_key"]);

					# Stay logged in on this computer for 30 days
					forget_me();
					remember_me($row["id"]);
					$_SESSION["is_new"] = false;

					# Remember my email: save it in a cookie for 30 days, or delete the cookie
					if(isset($_POST["remember"])){
						setcookie("cf_email", $email, time() + (30 * 24 * 60 * 60), "/");
					}else{
						setcookie("cf_email", "", time() - 3600, "/");
					}

					header("Location: home.php?hall=".$row["hall_key"]);
					exit();
				}
			}
			$error = "That email and password don't match. Try again.";
		}
	}

	$pageTitle = "Log in";
	$hall = "";
	$active = "";
	$publicPage = true;
	# Login-only layout rules
	ob_start();
	include "includes/header.php";
	$header = ob_get_clean();
	$loginStyle = '<style>
		body { 
			min-height: 100vh; 
			display: flex; 
			flex-direction: column; 
		}

		#loginContent { 
			flex: 1; 
			min-height: 0; 
			padding: 20px clamp(24px, 3.7vw, 64px); 
			display: flex; 
			align-items: center; 
			box-sizing: border-box; 
		}

		#loginRow { 
			width: 100%; 
			max-width: 1440px; 
			padding: 0; 
			margin: 0 auto; 
			gap: clamp(32px, 6vw, 100px); 
			align-items: center; 
		}

		#loginIntro { 
			flex: 1; 
			min-width: 0; 
		}

		#loginIntro h1 { 
			margin-top: 0; 
		}

		#loginRow #loginBox { 
			flex: 0 0 35%; 
			width: 35%; 
			max-width: 100%; 
		}

		img#loginPhoto {
    		display: block;
    		width: 100%;
    		height: clamp(220px, 43vh, 480px);
    		max-width: 100%;
    		object-fit: cover;
    		object-position: center 65%;
    		margin-top: 16px;
		}

		@media (max-width: 800px) {
			#loginContent { 
				padding: 24px; 
			}

			#loginRow { 
				flex-direction: column; 
				align-items: stretch; 
				gap: 24px; 
			}

			#loginRow #loginBox { 
				flex: auto; 
				width: 100%; 
			}

			img#loginPhoto { 
				width: 100%; 
				max-height: none; 
			}
		}

		@media (max-height: 850px) and (min-width: 801px) {
			#loginContent { 
				padding-top: 12px; 
				padding-bottom: 12px; 
			}

			img#loginPhoto { 
				max-height: clamp(200px, calc(100vh - 390px), 400px); 
				margin-top: 12px; 
			}
		}
	</style>';
	echo str_replace('</head>', $loginStyle.'</head>', $header);
?>
		<div class="content" id="loginContent">
			<div class="row" id="loginRow">
				<div id="loginIntro">
					<h1>Welcome to SCU Community Facilitators</h1>
					<p class="bigText">Log in with your SCU account to find your CFs, get help, and see what's happening in your hall.</p>
					<ul class="checks">
						<li>Meet the CFs in your hall</li>
						<li>Know who to call when something comes up</li>
						<li>See hall events and flyers</li>
					</ul>
					<img id="loginPhoto" src="images/campus-lawn.jpg" alt="Santa Clara University campus"/>
				</div>
				<div class="box" id="loginBox">
					<h1>Log in</h1>
					<form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" onsubmit="return checkLogin()">
						<label for="email">SCU email</label>
						<input type="email" id="email" name="email" placeholder="name@scu.edu" value="<?php echo show($email); ?>" autofocus/>
						<label for="password">Password</label>
						<input type="password" id="password" name="password"/>
						<p class="small"><a href="forgot.php">Forgot password?</a></p>
						<p>
							<input type="checkbox" id="remember" name="remember" <?php echo $remember; ?>/>
							<label for="remember" class="inlineLabel">Remember my email on this computer</label>
						</p>
						<?php hcaptcha_box(); ?>
						<p id="loginMessage" class="error"><?php echo $error; ?></p>
						<input type="submit" class="button fullButton" value="Log in"/>
					</form>
					<hr/>
					<p><b>First time here?</b></p>
					<a class="button outlineButton fullButton" href="signup.php">Create an account</a>
					
				</div>
			</div>
		</div>
		<script src="scripts/account.js"></script>
<?php include "includes/footer.php"; ?>