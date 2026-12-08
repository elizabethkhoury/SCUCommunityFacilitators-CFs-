<?php
	# resources page and damage report form
	include "db.php";
	include "includes/auth.php";
	require_login();
	include "includes/halls.php";
	include "includes/hcaptcha.php";

	$hall = getHall();
	$reportMessage = "";
	$reportError = "";
	# what the person typed, so we can put it back if something goes wrong
	$whereText = "";
	$whatText = "";
	$whenText = "";

	if($_SERVER["REQUEST_METHOD"] == "POST"){
		$whereText = trim($_POST["where"]);
		$whatText = trim($_POST["what"]);
		$whenText = trim($_POST["when"]);
		$reportHall = clean($_POST["reportHall"]);
		$where = clean($_POST["where"]);
		$what = clean($_POST["what"]);
		$when = clean($_POST["when"]);
		$anonymous = 0;
		$contact = clean($_POST["contact"]);
		if(isset($_POST["anonymous"])){
			$anonymous = 1;
			$contact = ""; # don't save name or email
		}

		if(!array_key_exists($reportHall, $halls)){
			$reportError = "Please pick the residence hall.";
		}elseif(empty($where) || empty($what)){
			$reportError = "Please say where it happened and what happened.";
		}elseif(!verify_hcaptcha()){
			$reportError = "Please complete the captcha.";
		}else{
			# save the photo if there is one
			$photo = "";
			if(isset($_FILES["photo"]) && $_FILES["photo"]["name"] != ""){
				$type = strtolower(pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION));
				if($type == "jpg" || $type == "jpeg" || $type == "png"){
					$photo = "uploads/reports/report-".time().".".$type;
					move_uploaded_file($_FILES["photo"]["tmp_name"], $photo);
				}
			}

			$connection->query("INSERT INTO reports (hall_key, location, description, noticed, photo, contact, is_anonymous) VALUES ('$reportHall', '$where', '$what', '$when', '$photo', '$contact', $anonymous)");
			$reportMessage = "Thanks! Your report was sent to the ".show($halls[$reportHall]["short_name"])." ".staffWord($reportHall)." team.";
			# it worked, so empty the form
			$whereText = "";
			$whatText = "";
			$whenText = "";
		}
	}

	# show one resource box
	function resourceTile($title, $text, $contact){
		echo "<div class='box'>";
		echo "<h3>$title</h3>";
		echo "<p class='small'>$text</p>";
		echo "<p>$contact</p>";
		echo "</div>";
	}

	$pageTitle = "Resources";
	$active = "resources";
	include "includes/header.php";
?>
		<div class="content">
			<h1>Resources</h1>
			<p class="subtitle">Helpful links and info for living in the halls.</p>

			<div class="row">
				<div class="box">
					<h2>How to submit a work order</h2>
					<ol class="steps">
						<li>Go to the SCU Housing portal (button below) and log in.</li>
						<li>Click the menu (three lines) in the upper-left corner.</li>
						<li>Click "Submit Work Order."</li>
						<li>Describe what's wrong and submit it.</li>
					</ol>
					<a class="button" href="https://scu.starrezhousing.com/StarRezPortalX/Login" target="_blank">Go to SCU Housing portal</a>
					<p class="small">Questions about a request? Housing Office: <a href="tel:4085544900">(408) 554-4900</a> or housing@scu.edu</p>
				</div>
				<div class="tanBox">
					<h3>Tips</h3>
					<ul>
						<li>Flooding, no power, or anything urgent? Don't wait for a work order. Tell the on-duty <?php echo staffWord($hall); ?> right away.</li>
						<li>Add a photo of the problem if you can.</li>
						<li>Check your SCU email for updates on your request.</li>
					</ul>
				</div>
			</div>

			<div class="row" id="report">
				<div class="box">
					<h2>Report damage in the hall</h2>
					<p>Saw someone break ceiling tiles, damage a wall, or mess with hall property? Let us know. You can stay anonymous.</p>
					<?php
						if($reportMessage != ""){
							echo "<p class='message'>$reportMessage</p>";
						}
					?>
					<form id="reportForm" method="post" action="resources.php?hall=<?php echo $hall; ?>#report" enctype="multipart/form-data" onsubmit="return checkReport()">
						<label for="reportHall">Residence hall</label>
						<select id="reportHall" name="reportHall">
							<option value="">Select your hall</option>
							<?php
								foreach($halls as $key => $h){
									$selected = "";
									if($key == $hall){
										$selected = "selected";
									}
									echo "<option value='$key' $selected>".show($h["name"])."</option>";
								}
							?>
						</select>
						<label for="where">Where did it happen?</label>
						<input type="text" id="where" name="where" placeholder="e.g. 3rd floor, Wing 3B hallway" value="<?php echo show($whereText); ?>"/>
						<label for="what">What happened?</label>
						<textarea id="what" name="what" rows="3" placeholder="e.g. Ceiling tiles were broken in the hallway near the lounge"><?php echo show($whatText); ?></textarea>
						<label for="when">When did you notice it?</label>
						<input type="text" id="when" name="when" placeholder="e.g. Nov 14, around 11 PM" value="<?php echo show($whenText); ?>"/>
						<label for="photo">Photo (optional, JPG or PNG)</label>
						<input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png"/>
						<p>
							<input type="checkbox" id="anonymous" name="anonymous" onclick="toggleAnonymous()"/>
							<label for="anonymous" class="inlineLabel">Report anonymously (your name and email will not be included)</label>
						</p>
						<div id="contactBox">
							<label for="contact">Your name and email (optional)</label>
							<input type="text" id="contact" name="contact" value="<?php echo show($_SESSION["name"]." (".$_SESSION["email"].")"); ?>"/>
						</div>
						<?php hcaptcha_box(); ?>
						<p id="reportMessage" class="error"><?php echo $reportError; ?></p>
						<input type="submit" class="button" value="Send report"/>
					</form>
				</div>
				<div class="tanBox">
					<h3>Good to know</h3>
					<ul>
						<li>Reports go to your hall's <?php echo staffWord($hall); ?> team.</li>
						<li>Anonymous reports don't include your name or email.</li>
						<li>Happening right now, or someone could get hurt? Call Campus Safety at <a href="tel:4085544444">(408) 554-4444</a>.</li>
						<li>Just need something fixed? Submit a work order instead (steps above).</li>
					</ul>
				</div>
			</div>

			<h2>More campus resources</h2>
			<div class="row">
				<?php
					resourceTile("Campus Safety", "24/7 help and emergencies on campus.", "<a href='tel:4085544444'>(408) 554-4444</a> (24/7)");
					resourceTile("Counseling (CAPS)", "Free, confidential counseling for students.", "<a href='tel:4085544501'>(408) 554-4501</a> &middot; 24/7: <a href='tel:4085545220'>(408) 554-5220</a>");
					resourceTile("Student Health Center", "Appointments, sick visits, and health info.", "<a href='tel:4085544501'>(408) 554-4501</a>");
				?>
			</div>
			<div class="row">
				<?php
					resourceTile("Housing Office", "Room changes, housing forms, and move-in/out.", "<a href='tel:4085544900'>(408) 554-4900</a>");
					resourceTile("Dining", "Hours, menus, and meal plan info.", "<a href='https://www.scu.edu/auxiliary-services/dining-services/' target='_blank'>Visit site</a>");
					resourceTile("Mail &amp; Packages", "Where to pick up mail and package hours.", "<a href='https://university-operations.scu.edu/uss/mailing-services/' target='_blank'>Visit site</a>");
				?>
			</div>
		</div>
		<script src="scripts/report.js"></script>
<?php include "includes/footer.php"; ?>
