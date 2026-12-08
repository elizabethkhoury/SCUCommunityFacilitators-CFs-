<?php
	# Amita: each hall's welcome page (home.php?hall=swig)
	include "db.php";
	include "includes/auth.php";
	require_login();
	include "includes/halls.php";

	$hall = getHall();
	$h = $halls[$hall];
	$short = show($h["short_name"]);
	$staff = staffWord($hall); # CF, or NR for the Villas

	# Your own hall says "your", other halls say "the"
	if(isMyHall($hall)){
		# "Welcome back" unless they just made their account
		$welcome = empty($_SESSION["is_new"]) ? "Welcome back" : "Welcome";
		$title = "$welcome to $short Hall!";
		$intro = "This is the one place to find your {$staff}s, get help, and see what's going on in your hall.";
		$meetButton = "Meet your {$staff}s";
		$meetTile = "See who your {$staff}s are and how to reach them.";
		$eventsTile = "What's happening in your hall this week.";
	}else{
		$title = "Welcome to $short!";
		$intro = "This is the one place to find the $short {$staff}s, get help, and see what's going on in the hall.";
		$meetButton = "Meet the {$staff}s";
		$meetTile = "See who the {$staff}s are and how to reach them.";
		$eventsTile = "What's happening in $short this week.";
	}

	$pageTitle = $short;
	$active = "home";
	include "includes/header.php";
?>
		<style>
			/* Compact welcome banner, matching the page mockups. */
			#welcome {
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 24px;
				margin-bottom: 24px;
			}
			#welcomeText {
				float: none;
				width: 50%;
				padding-top: 0;
			}
			#welcomePhoto {
				float: none;
				display: block;
				width: 47.5%;
				aspect-ratio: 2 / 1;
				height: 100%;
				max-height: none;
				object-fit: cover;
				object-position: center;
				flex-shrink: 0;
			}
			@media (max-width: 760px) {
				#welcome { 
					flex-direction: column; 
					align-items: stretch; 
				}
				#welcomeText, #welcomePhoto { 
					width: 100%; 
				}
			}
		</style>
		<div class="content">
			<div id="welcome">
				<div id="welcomeText">
					<h1><?php echo $title; ?></h1>
					<p><?php echo $intro; ?></p>
					<a class="button" href="meet.php?hall=<?php echo $hall; ?>"><?php echo $meetButton; ?></a>
					<a class="button outlineButton" href="who.php?hall=<?php echo $hall; ?>">Who Do I Call?</a>
				</div>
				<img id="welcomePhoto" src="<?php echo $h["photo"]; ?>" alt="<?php echo show($h["name"]); ?>"/>
			</div>

			<h2>Quick links</h2>
			<div class="row" id="quickLinks">
				<div class="box">
					<h3>Meet the <?php echo $staff; ?>s</h3>
					<p class="small"><?php echo $meetTile; ?></p>
					<a href="meet.php?hall=<?php echo $hall; ?>"><?php echo $meetButton; ?></a>
				</div>
				<div class="box">
					<h3>Who Do I Call?</h3>
					<p class="small">Lockouts, roommate issues, emergencies, and who to contact.</p>
					<a href="who.php?hall=<?php echo $hall; ?>">Find who to call</a>
				</div>
				<div class="box">
					<h3>Events</h3>
					<p class="small"><?php echo $eventsTile; ?></p>
					<a href="events.php?hall=<?php echo $hall; ?>">See events</a>
				</div>
				<div class="box">
					<h3>Resources</h3>
					<p class="small">Work orders, campus offices, and helpful links.</p>
					<a href="resources.php?hall=<?php echo $hall; ?>">See resources</a>
				</div>
			</div>

			<div class="row">
				<div class="box">
					<h2>Recent &amp; upcoming in <?php echo $short; ?></h2>
					<!-- scripts/home.js fills this in with the events from events_json.php -->
					<div id="recentList"><p class="small">Loading events...</p></div>
					<p><a href="events.php?hall=<?php echo $hall; ?>">See all events</a></p>
				</div>
				<div class="tanBox">
					<h2>Something broken in your room?</h2>
					<p>Leaky sink, broken blinds, no heat? Submit a work order in the SCU Housing portal
						<p class="small"> Open the menu (three lines) in the upper-left, then click "Submit Work Order."</p>
					</p>
					<p>Urgent? Tell the on-duty <?php echo $staff; ?> or call Campus Safety at <a href="tel:4085544444">(408) 554-4444</a>.</p>
					<a class="button" href="https://scu.starrezhousing.com/StarRezPortalX/Login" target="_blank">Submit a work order &#8599;</a>
				</div>
			</div>
		</div>
		<script src="scripts/home.js"></script>
		<script>
			loadRecent("<?php echo $hall; ?>");
		</script>
<?php include "includes/footer.php"; ?>
