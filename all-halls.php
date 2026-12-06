<?php
	# Amita: the page for every hall. Your own hall is big at the top, the others are below.
	include "db.php";
	include "includes/auth.php";
	require_login();
	include "includes/halls.php";

	$myHall = $_SESSION["hall"];
	$mine = $halls[$myHall];

	# Next event in your hall (the events table may not be installed yet).
	$next = null;
	$safeHall = $connection->real_escape_string($myHall);
	
	$next = null;

	# Every building gets a card. Campisi and Sanfilippo share one community, and so do McLaughlin-Walsh and Nobili.
	$buildings = array(
		array("name" => "Graham", "hall" => "graham", "photo" => "images/graham/graham-hall.jpg"),
		array("name" => "Finn", "hall" => "finn", "photo" => "images/finn/finn-hall.jpg"),
		array("name" => "Campisi", "hall" => "magis", "photo" => "images/magis/campisi-hall.jpg"),
		array("name" => "Sanfilippo", "hall" => "magis", "photo" => "images/magis/sanfilippo-hall.jpg"),
		array("name" => "Sobrato", "hall" => "sobrato", "photo" => "images/sobrato/sobrato-hall.jpg"),
		array("name" => "Casa Italiana", "hall" => "casa", "photo" => "images/casa/casa-italiana-hall.jpg"),
		array("name" => "Swig", "hall" => "swig", "photo" => "images/swig/swig-hall.jpg"),
		array("name" => "Dunne", "hall" => "dunne", "photo" => "images/dunne/dunne-hall.jpg"),
		array("name" => "McLaughlin-Walsh", "hall" => "mcwalsh", "photo" => "images/mcwalsh/mclaughlin-walsh-hall.jpg"),
		array("name" => "Nobili", "hall" => "mcwalsh", "photo" => "images/mcwalsh/nobili-hall.jpg")
	);

	$pageTitle = "All Halls";
	$hall = "";
	$active = "all";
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
				padding-top: 25px;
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
				height: auto;
				aspect-ratio: 2 / 1;
				max-height: 280px;
				object-fit: cover;
				object-position: center;
				margin-top: 8px;
				transform: translateY(24px);
				flex-shrink: 0;
			}
			#hallGrid {
				display: grid;
				grid-template-columns: repeat(5, minmax(0, 1fr));
				gap: 16px;
				margin-bottom: 30px;
			}
			#hallGrid .hallCard { 
				width: 100%; 
				min-width: 0; 
			}
			#hallGrid .hallPhoto { 
				height: auto; 
				aspect-ratio:  1.7 / 1; 
				line-height: normal; 
			}
			#hallGrid .hallPhoto img { 
				display: block; 
				width: 100%; 
				height: 100%; 
				object-fit: cover; 
			}
			@media (max-width: 1000px) {
				#hallGrid { 
					grid-template-columns: repeat(3, minmax(0, 1fr)); 
				}
			}
			@media (max-width: 760px) {
				#welcome { 
					flex-direction: column; 
					align-items: stretch; 
				}
				#welcomeText, #welcomePhoto { 
					width: 100%; 
				}
				#welcomePhoto { 
					transform: none; 
				}
				#hallGrid { 
					grid-template-columns: repeat(2, minmax(0, 1fr)); 
				}
			}
		</style>
		<div class="content">
			<div id="welcome">
				<div id="welcomeText">
					<h1>Welcome, Broncos!</h1>
					<p>Every residence hall at SCU has a team of Community Facilitators (CFs). Find your hall, meet your CFs, and see what's going on across campus.</p>
					<a class="button" href="home.php?hall=<?php echo $myHall; ?>">Go to my hall: <?php echo show($mine["short_name"]); ?> &rarr;</a>
					<a class="button outlineButton" href="who.php?hall=<?php echo $myHall; ?>">Who do I call?</a>
				</div>
				<img id="welcomePhoto" src="images/mission-campus.jpg" alt="Mission Santa Clara on campus"/>
			</div>

			<h2>Your hall</h2>
			<div id="featuredHall">
				<img src="<?php echo $mine["photo"]; ?>" alt="<?php echo show($mine["name"]); ?>"/>
				<div id="featuredInfo">
					<span class="pill">YOUR HALL</span>
					<h2><?php echo show($mine["name"]); ?></h2>
					<p>Where you live. Your CFs, your events, and help when you need it, all in one place.</p>
					<div class="nextEvent">
						<p class="nextLabel">NEXT IN <?php echo strtoupper(show($mine["short_name"])); ?></p>
						<?php if($next != null){ ?>
							<p><b><?php echo show($next["title"]); ?></b></p>
							<p class="small"><?php echo show($next["event_date"]); ?> &middot; <?php echo show($next["event_time"] ?? ""); ?> &middot; <?php echo show($next["place"] ?? ""); ?></p>
						<?php }else{ ?>
							<p><b>No upcoming events</b></p>
						<?php } ?>
					</div>
					<a class="button" href="home.php?hall=<?php echo $myHall; ?>">Go to my hall</a>
					<a class="button outlineButton" href="meet.php?hall=<?php echo $myHall; ?>">Meet your CFs</a>
				</div>
			</div>

			<h2>Explore other halls</h2>
			<p class="small">Curious what's happening around campus? Visit any hall to see its CFs and events.</p>
			<div id="hallGrid">
				<?php
					foreach($buildings as $b){
						if($b["hall"] == $myHall){
							continue; # your own hall is already at the top
						}
						echo "<div class='box hallCard'>";
						echo "<div class='hallPhoto'><img src='".$b["photo"]."' alt='".$b["name"]." Hall'/></div>";
						echo "<h3>".$b["name"]."</h3>";
						echo "<a href='home.php?hall=".$b["hall"]."'>Visit ".$b["name"]." &rarr;</a>";
						echo "</div>";
					}
				?>
			</div>

			<h2>What do CFs do?</h2>
			<div class="row">
				<div class="box">
					<h3>Build community</h3>
					<p class="small">CFs get to know everyone on their floor and help residents feel at home.</p>
				</div>
				<div class="box">
					<h3>Help when things come up</h3>
					<p class="small">Lockouts, roommate issues, or just a question. CFs are on duty every night.</p>
				</div>
				<div class="box">
					<h3>Host hall events</h3>
					<p class="small">Programs every week! Keep a lookout for what your CFs have planned!</p>
				</div>
			</div>
		</div>
<?php include "includes/footer.php"; ?>
