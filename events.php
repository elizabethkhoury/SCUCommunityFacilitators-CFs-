<?php
	# Sarayu: Coming up and Past events for a hall (events.php?hall=graham)
	include "db.php";
	include "includes/auth.php";
	require_login();
	include "includes/halls.php";

	$hall = getHall();
	$h = $halls[$hall];
	$short = show($h["short_name"]);

	$upcoming = array();
	$past = array();
	$wings = array();

	try{
		$safeHall = clean($hall);

		# Coming up: today and later, soonest first
		$result = $connection->query("SELECT * FROM events WHERE hall_key = '$safeHall' AND event_date >= CURDATE() ORDER BY event_date ASC");
		while($row = $result->fetch_assoc()){
			$upcoming[] = $row;
		}

		# Past: before today, most recent first
		$result = $connection->query("SELECT * FROM events WHERE hall_key = '$safeHall' AND event_date < CURDATE() ORDER BY event_date DESC");
		while($row = $result->fetch_assoc()){
			# Graham's Pilgrahamage wing flyers get their own section
			if($hall == "graham" && strpos($row["flyer"], "pilgrahamage-") !== false){
				$wings[] = $row;
			}else{
				$past[] = $row;
			}
		}
	}catch(mysqli_sql_exception $e){
		$error = "Events couldn't load right now. Try refreshing the page.";
	}

	# "Wednesday, Oct 8 · 6:00 PM", or just the date if there is no time
	function when($e){
		$text = date("l, M j", strtotime($e["event_date"]));
		if($e["event_time"] != ""){
			$text .= " &middot; ".show($e["event_time"]);
		}
		return $text;
	}

	# the flyer, which opens full size when clicked
	function flyer($e){
		if($e["flyer"] == ""){
			return "";
		}
		return "<a href='".show($e["flyer"])."' target='_blank'><img src='".show($e["flyer"])."' alt='Flyer for ".show($e["title"])."'/></a>";
	}

	$pageTitle = $short." Events";
	$active = "events";
	include "includes/header.php";
?>
		<div class="content">
			<h1><?php echo $short; ?> Events</h1>

			<?php if(isset($_GET["denied"])){ ?>
				<p class="small">Only CFs and staff of this hall can manage events.</p>
			<?php } ?>

			<?php if(can_manage($hall)){ ?>
				<p><a class="button" href="manage.php?hall=<?php echo $hall; ?>">Manage events</a></p>
			<?php } ?>

			<?php if(isset($error)){ ?>
				<p class="small"><?php echo $error; ?></p>
			<?php }else if(count($upcoming) == 0 && count($past) == 0 && count($wings) == 0){ ?>
				<p><span class="soon">Coming soon</span></p>
			<?php }else{ ?>

				<h2>Coming up</h2>
				<?php
					if(count($upcoming) == 0){
						echo "<p class='small'>No upcoming events right now. Check back soon!</p>";
					}else{
						echo "<div class='row' id='upcomingList'>";
						foreach($upcoming as $e){
							echo "<div class='box upcomingCard' id='event-".$e["id"]."'>";
							echo flyer($e);
							echo "<div>";
							echo "<p class='date'>".when($e)."</p>";
							echo "<h3>".show($e["title"])."</h3>";
							if($e["location"] != ""){
								echo "<p><b>Where:</b> ".show($e["location"])."</p>";
							}
							if($e["hosts"] != ""){
								echo "<p><b>Hosted by:</b> ".show($e["hosts"])."</p>";
							}
							echo "</div></div>";
						}
						echo "</div>";
					}
				?>

				<h2>Past events</h2>
				<?php
					if(count($past) == 0){
						echo "<p class='small'>No past events yet.</p>";
					}else{
						echo "<div id='pastList'>";
						foreach($past as $e){
							echo "<div class='box pastCard' id='event-".$e["id"]."'>";
							echo flyer($e);
							echo "<div class='eventInfo'>";
							echo "<p class='date'>".when($e)."</p>";
							echo "<h3>".show($e["title"])."</h3>";
							if($e["location"] != ""){
								echo "<p class='small'>".show($e["location"])."</p>";
							}
							if($e["hosts"] != ""){
								echo "<p class='small'>Hosted by ".show($e["hosts"])."</p>";
							}
							echo "</div></div>";
						}
						echo "</div>";
					}

					# Graham's Pilgrahamage: every wing made its own flyer
					if(count($wings) > 0){
						echo "<h2>Pilgrahamage wing flyers</h2>";
						echo "<div id='wingList'>";
						foreach($wings as $e){
							echo "<div class='wingCard' id='event-".$e["id"]."'>";
							echo flyer($e);
							echo "<p><b>".show($e["title"])."</b><br/><span class='small'>".when($e)."</span></p>";
							echo "</div>";
						}
						echo "</div>";
					}
				?>

			<?php } ?>
		</div>
<?php include "includes/footer.php"; ?>