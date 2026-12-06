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

	# Shows one event as a card
	function showEvent($e){
		$html = "<div class='box eventCard'>";
		if($e["flyer"] != ""){
			$html .= "<img class='flyer' src='".show($e["flyer"])."' alt='Flyer for ".show($e["title"])."'/>";
		}
		$html .= "<h3>".show($e["title"])."</h3>";
		$html .= "<p><span class='date'>".date("l, M j", strtotime($e["event_date"]))."</span>";
		if($e["event_time"] != ""){
			$html .= " &middot; ".show($e["event_time"]);
		}
		$html .= "</p>";
		if($e["location"] != ""){
			$html .= "<p class='small'>".show($e["location"])."</p>";
		}
		if($e["hosts"] != ""){
			$html .= "<p class='small'>Hosted by ".show($e["hosts"])."</p>";
		}
		$html .= "</div>";
		return $html;
	}

	$pageTitle = $short." Events";
	$active = "events";
	include "includes/header.php";
?>
		<style>
			/* Sarayu: events page */
			.eventCard .flyer {
				width: 100%;
				height: auto;
				display: block;
				margin-bottom: 12px;
			}
		</style>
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
				<?php if(count($upcoming) == 0){ ?>
					<p class="small">No upcoming events right now. Check back soon!</p>
				<?php }else{ ?>
					<div class="row">
						<?php foreach($upcoming as $e){ echo showEvent($e); } ?>
					</div>
				<?php } ?>

				<h2>Past events</h2>
				<?php if(count($past) == 0){ ?>
					<p class="small">No past events yet.</p>
				<?php }else{ ?>
					<div class="row">
						<?php foreach($past as $e){ echo showEvent($e); } ?>
					</div>
				<?php } ?>

				<?php if(count($wings) > 0){ ?>
					<h2>Pilgrahamage wing flyers</h2>
					<div class="row">
						<?php foreach($wings as $e){ echo showEvent($e); } ?>
					</div>
				<?php } ?>

			<?php } ?>
		</div>
<?php include "includes/footer.php"; ?>