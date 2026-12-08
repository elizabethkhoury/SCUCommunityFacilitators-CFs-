<?php
	# top of every page
	# each page sets $pageTitle, $hall, $active, and $publicPage (log in and sign up only)
	if(!isset($publicPage)){
		$publicPage = false;
	}

	# nav links go to this hall, or the student's own hall
	$navHall = "";
	if(!$publicPage){
		$navHall = $_SESSION["hall"];
		if($hall != ""){
			$navHall = $hall;
		}
	}

	# show one nav link, underline it if it's the current page
	function navLink($href, $label, $name){
		global $active;
		$class = "navA";
		if($active == $name){
			$class = "navA active";
		}
		echo "<li class='navLi'><a class='$class' href='$href'>$label</a></li>";
	}
?>
<!DOCTYPE html>
<html>
	<head>
		<meta charset="UTF-8"/>
		<meta name="viewport" content="width=device-width, initial-scale=1"/>
		<title><?php echo $pageTitle; ?> | SCU Community Facilitators</title>
		<link rel="icon" type="image/png" href="images/icon.png"/>
		<link rel="stylesheet" href="stylesheets/style.css"/>
	</head>
	<body>
		<div id="topBar">
			<div id="siteName">
				<?php
					if($publicPage){
						echo '<a href="index.php">';
					}else{
						echo '<a href="home.php?hall='.$navHall.'">';
					}
				?>
				<img id="logo" src="images/logo.png" alt="SCU Community Facilitators"/></a>
			</div>
			<?php if($publicPage){ ?>
				<p id="topNote">Emergency? Call 911 or Campus Safety: <a href="tel:4085544444">(408) 554-4444</a></p>
			<?php }else{ ?>
				<ul id="nav">
					<?php
						navLink("all-halls.php", "All Halls", "all");
						navLink("home.php?hall=$navHall", "Home", "home");
						navLink("meet.php?hall=$navHall", "Meet the ".staffWord($navHall)."s", "meet");
						navLink("leadership.php?hall=$navHall", "Leadership", "leadership");
						navLink("who.php?hall=$navHall", "Who Do I Call?", "who");
						navLink("events.php?hall=$navHall", "Events", "events");
						navLink("resources.php?hall=$navHall", "Resources", "resources");
						navLink("account.php", "My Account", "account");
					?>
					<li class="navLi"><a class="navA loginLink" href="logout.php">Log out</a></li>
				</ul>
			<?php } ?>
		</div>
		<?php
			# show if this is your hall or one you're visiting
			if(!$publicPage && $hall != ""){
				echo "<div id='hallBar'>";
				if(isMyHall($hall)){
					echo "<p><span class='pill'>YOUR HALL</span> <b>".show($halls[$hall]["name"])."</b></p>";
				}else{
					$myHall = $_SESSION["hall"];
					echo "<p><span class='pill outlinePill'>VISITING</span> <b>You're viewing ".show($halls[$hall]["name"])."</b></p>";
					echo "<p><a href='home.php?hall=$myHall'>Back to ".show($halls[$myHall]["short_name"]).", your hall</a></p>";
				}
				echo "</div>";
			}
		?>
