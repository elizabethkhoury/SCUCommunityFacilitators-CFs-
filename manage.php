<?php
	# Sarayu: CF-only page to add and edit events, upload a flyer, and see recent changes
	include "db.php";
	include "includes/auth.php";
	require_login();
	include "includes/halls.php";

	$hall = getHall();
	require_cf($hall);          # sends students and visitors back to events.php
	$h = $halls[$hall];
	$short = show($h["short_name"]);
	$safeHall = clean($hall);

	# Writes one line to the change log (fopen + fwrite)
	function writeLog($hall, $action, $title){
		$who = str_replace(array("\r", "\n", "|"), " ", $_SESSION["name"]);
		$title = str_replace(array("\r", "\n", "|"), " ", $title);
		$line = date("Y-m-d g:i A")." | ".$who." | ".$hall." | ".$action." | ".$title."\n";
		$file = fopen("files/event_log.txt", "a");
		if($file){
			fwrite($file, $line);
			fclose($file);
		}
	}

	# Reads the log back (fgets) and returns this hall's 8 newest changes
	function recentChanges($hall){
		$changes = array();
		$file = @fopen("files/event_log.txt", "r");
		if($file){
			while(($line = fgets($file)) !== false){
				$parts = explode(" | ", trim($line));
				if(count($parts) >= 5 && $parts[2] == $hall){
					$changes[] = $parts;
				}
			}
			fclose($file);
		}
		return array_slice(array_reverse($changes), 0, 8);
	}

	$errors = array();

	# ---------- Add or edit (form was submitted) ----------
	if($_SERVER["REQUEST_METHOD"] == "POST"){
		$id = (int)($_POST["id"] ?? 0);
		$rawTitle = trim($_POST["title"] ?? "");
		$title = clean($rawTitle);
		$date = clean($_POST["event_date"] ?? "");
		$time = clean($_POST["event_time"] ?? "");
		$location = clean($_POST["location"] ?? "");
		$hosts = clean($_POST["hosts"] ?? "");
		$flyer = "";

		if($rawTitle == ""){
			$errors[] = "Please enter a title.";
		}
		if(!preg_match("/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/", $date)){
			$errors[] = "Please pick a date.";
		}
		if($time == ""){
			$errors[] = "Please enter a time.";
		}
		if($location == ""){
			$errors[] = "Please enter a location.";
		}

		try{
			# When editing, keep the old flyer unless a new one is uploaded
			if($id > 0){
				$result = $connection->query("SELECT flyer FROM events WHERE id = $id AND hall_key = '$safeHall'");
				if($result->num_rows == 1){
					$old = $result->fetch_assoc();
					$flyer = $old["flyer"];
				}else{
					$errors[] = "That event wasn't found in your hall.";
				}
			}

			# Flyer upload
			if(isset($_FILES["flyer"]) && $_FILES["flyer"]["error"] == UPLOAD_ERR_OK){
				$tmp = $_FILES["flyer"]["tmp_name"];
				$ext = strtolower(pathinfo($_FILES["flyer"]["name"], PATHINFO_EXTENSION));
				if(!in_array($ext, array("jpg", "jpeg", "png", "gif", "webp"))){
					$errors[] = "The flyer must be a JPG, PNG, GIF, or WEBP image.";
				}else if($_FILES["flyer"]["size"] > 2 * 1024 * 1024){
					$errors[] = "The flyer must be under 2 MB.";
				}else if(getimagesize($tmp) === false){
					$errors[] = "That file isn't a real image.";
				}else{
					$newName = "flyer_".time()."_".rand(1000, 9999).".".$ext;
					$destination = "uploads/flyers/".$newName;
					if(move_uploaded_file($tmp, $destination)){
						$flyer = $destination;
					}else{
						$errors[] = "The flyer couldn't be saved. Check that uploads/flyers is writable.";
					}
				}
			}

			if(count($errors) == 0){
				$flyer = clean($flyer);
				if($id > 0){
					$connection->query("UPDATE events SET title = '$title', event_date = '$date', event_time = '$time', location = '$location', hosts = '$hosts', flyer = '$flyer' WHERE id = $id AND hall_key = '$safeHall'");
					writeLog($hall, "EDITED", $rawTitle);
					header("Location: manage.php?hall=".urlencode($hall)."&done=edited");
				}else{
					$connection->query("INSERT INTO events (hall_key, title, event_date, event_time, location, hosts, flyer) VALUES ('$safeHall', '$title', '$date', '$time', '$location', '$hosts', '$flyer')");
					writeLog($hall, "ADDED", $rawTitle);
					header("Location: manage.php?hall=".urlencode($hall)."&done=added");
				}
				exit();
			}
		}catch(mysqli_sql_exception $e){
			$errors[] = "The event couldn't be saved right now. Try again.";
		}
	}

	# ---------- Fill the form if editing (manage.php?hall=graham&edit=3) ----------
	$editing = null;
	if(isset($_GET["edit"])){
		$editId = (int)$_GET["edit"];
		$result = $connection->query("SELECT * FROM events WHERE id = $editId AND hall_key = '$safeHall'");
		if($result->num_rows == 1){
			$editing = $result->fetch_assoc();
		}
	}

	# Values to show in the form (keeps what they typed if there was an error)
	$f = array("id" => 0, "title" => "", "event_date" => "", "event_time" => "", "location" => "", "hosts" => "");
	if($editing != null){
		$f = $editing;
	}else if($_SERVER["REQUEST_METHOD"] == "POST"){
		$f = array("id" => 0, "title" => $_POST["title"] ?? "", "event_date" => $_POST["event_date"] ?? "", "event_time" => $_POST["event_time"] ?? "", "location" => $_POST["location"] ?? "", "hosts" => $_POST["hosts"] ?? "");
	}

	# All of this hall's events, newest first
	$events = array();
	$result = $connection->query("SELECT * FROM events WHERE hall_key = '$safeHall' ORDER BY event_date DESC");
	while($row = $result->fetch_assoc()){
		$events[] = $row;
	}

	$changes = recentChanges($hall);

	$pageTitle = "Manage ".$short." Events";
	$active = "events";
	include "includes/header.php";
?>
		<style>
			/* Sarayu: manage events page */
			.manageForm label { display: block; font-weight: bold; margin-top: 12px; }
			.manageForm input[type=text], .manageForm input[type=date] { width: 100%; max-width: 420px; padding: 8px; box-sizing: border-box; }
			.manageTable { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
			.manageTable th, .manageTable td { text-align: left; padding: 8px; border-bottom: 1px solid #ddd; }
			.manageTable form { display: inline; }
			.errorText { color: #a00; }
			.req { color: #a00; }
			.doneText { color: #060; font-weight: bold; }
		</style>
		<div class="content">
			<h1>Manage <?php echo $short; ?> Events</h1>
			<p><a href="events.php?hall=<?php echo $hall; ?>">Back to events</a></p>

			<?php
				if(isset($_GET["done"])){
					$words = array("added" => "Event added.", "edited" => "Event updated.", "deleted" => "Event deleted.");
					if(isset($words[$_GET["done"]])){
						echo "<p class='doneText'>".$words[$_GET["done"]]."</p>";
					}
				}
				foreach($errors as $err){
					echo "<p class='errorText'>".show($err)."</p>";
				}
			?>

			<div class="box">
				<h2><?php echo $editing != null ? "Edit event" : "Add an event"; ?></h2>
				<p id="formError" class="errorText"></p>
				<form class="manageForm" method="post" action="manage.php?hall=<?php echo $hall; ?>" enctype="multipart/form-data" onsubmit="return checkEvent()">
					<input type="hidden" name="id" value="<?php echo (int)$f["id"]; ?>"/>

					<p class="small"><span class="req">*</span> Required</p>

					<label for="title">Title <span class="req">*</span></label>
					<input type="text" id="title" name="title" value="<?php echo show($f["title"]); ?>"/>

					<label for="event_date">Date <span class="req">*</span></label>
					<input type="date" id="event_date" name="event_date" value="<?php echo show($f["event_date"]); ?>"/>

					<label for="event_time">Time <span class="req">*</span></label>
					<input type="text" id="event_time" name="event_time" placeholder="7:00 PM" value="<?php echo show($f["event_time"]); ?>"/>

					<label for="location">Location <span class="req">*</span></label>
					<input type="text" id="location" name="location" value="<?php echo show($f["location"]); ?>"/>

					<label for="hosts">Hosted by (optional)</label>
					<input type="text" id="hosts" name="hosts" value="<?php echo show($f["hosts"]); ?>"/>

					<label for="flyer">Flyer (JPG, PNG, GIF, or WEBP, under 2 MB)<?php echo $editing != null ? " - leave empty to keep the current flyer" : ""; ?></label>
					<input type="file" id="flyer" name="flyer" accept="image/*"/>

					<p>
						<button class="button" type="submit"><?php echo $editing != null ? "Save changes" : "Add event"; ?></button>
						<?php if($editing != null){ ?>
							<a class="button outlineButton" href="manage.php?hall=<?php echo $hall; ?>">Cancel</a>
						<?php } ?>
					</p>
				</form>
			</div>

			<h2>All events</h2>
			<?php if(count($events) == 0){ ?>
				<p class="small">No events yet. Add the first one above.</p>
			<?php }else{ ?>
				<table class="manageTable">
					<tr><th>Date</th><th>Title</th><th>Time</th><th></th></tr>
					<?php foreach($events as $e){ ?>
						<tr>
							<td><?php echo date("M j, Y", strtotime($e["event_date"])); ?></td>
							<td><?php echo show($e["title"]); ?></td>
							<td><?php echo show($e["event_time"]); ?></td>
							<td>
								<a href="manage.php?hall=<?php echo $hall; ?>&amp;edit=<?php echo $e["id"]; ?>">Edit</a>
								<form method="post" action="event_delete.php" data-title="<?php echo show($e["title"]); ?>" onsubmit="return confirmDelete(this)">
									<input type="hidden" name="id" value="<?php echo $e["id"]; ?>"/>
									<input type="hidden" name="hall" value="<?php echo $hall; ?>"/>
									<button type="submit">Delete</button>
								</form>
							</td>
						</tr>
					<?php } ?>
				</table>
			<?php } ?>

			<h2>Recent changes</h2>
			<?php if(count($changes) == 0){ ?>
				<p class="small">No changes yet.</p>
			<?php }else{ ?>
				<table class="manageTable">
					<tr><th>When</th><th>Who</th><th>What</th><th>Event</th></tr>
					<?php foreach($changes as $c){ ?>
						<tr>
							<td><?php echo show($c[0]); ?></td>
							<td><?php echo show($c[1]); ?></td>
							<td><?php echo show($c[3]); ?></td>
							<td><?php echo show($c[4]); ?></td>
						</tr>
					<?php } ?>
				</table>
			<?php } ?>
		</div>
		<script src="scripts/manage.js"></script>
<?php include "includes/footer.php"; ?>