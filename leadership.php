<?php
	# Amita: Leadership Team (RD, ARD, SF, FD) for each hall
	include "db.php";
	include "includes/auth.php";
	require_login();
	include "includes/halls.php";

	$hall = getHall();
	$roles = array("Resident Director (RD)", "Assistant Resident Director (ARD)", "Spirituality Facilitator (SF)", "Faculty Director (FD)");

	# Put each leader under their role
	$leaders = array();
	if($result = $connection->query("SELECT * FROM leaders WHERE hall_key = '$hall' ORDER BY sort_order")){
		$numOfRows = $result->num_rows;
		while($numOfRows > 0){
			$row = $result->fetch_assoc();
			$leaders[$row["role"]] = $row;
			$numOfRows--;
		}
	}

	# Prints one leader card, or a "coming soon" card if we don't have that person yet
	function leaderCard($role){
		global $leaders;
		echo "<div class='box leaderCard'>";
		if(isset($leaders[$role])){
			$l = $leaders[$role];
			$parts = explode(" ", $l["name"]);
			$first = $parts[0];
			if($first == "Dr."){
				$first = "Dr. ".$parts[count($parts) - 1];
			}
			# No photo yet, so show their first initial instead
			if(!empty($l["photo"])){
				echo "<img src='".$l["photo"]."' alt='Photo of ".show($l["name"])."'/>";
			}else{
				$letter = ($parts[0] == "Dr.") ? $parts[1][0] : $parts[0][0];
				echo "<div class='initial leaderInitial'>".show($letter)."</div>";
			}
			echo "<div>";
			echo "<h2>".show($l["name"])."</h2>";
			echo "<p class='role'>$role</p>";
			# Some leaders don't have an email yet, so only show it when we have one
			if(!empty($l["email"])){
				echo "<p class='small'>".show($l["email"])."</p>";
				echo "<a class='button outlineButton' href='".gmailLink($l["email"])."' target='_blank'>Email $first</a>";
			}else{
				echo "<p class='small'>Email coming soon</p>";
			}
			echo "</div>";
		}else{
			echo "<div class='initial' style='flex:none; margin:0; text-align:center'>?</div>";
			echo "<div>";
			echo "<h2>Coming soon</h2>";
			echo "<p class='role'>$role</p>";
			echo "<p class='small'>Name and email coming soon</p>";
			echo "</div>";
		}
		echo "</div>";
	}

	$subtitle = "The professional staff who support ".show($halls[$hall]["name"]).".";
	if(count($leaders) == 0){
		$subtitle .= " Names and photos coming soon.";
	}

	$pageTitle = "Leadership Team";
	$active = "leadership";
	include "includes/header.php";
?>
		<div class="content">
			<h1>Leadership Team</h1>
			<p class="subtitle"><?php echo $subtitle; ?></p>
			<div class="row">
				<?php leaderCard($roles[0]); leaderCard($roles[1]); ?>
			</div>
			<div class="row">
				<?php leaderCard($roles[2]); leaderCard($roles[3]); ?>
			</div>
			<div class="tanBox">
				<h3>Housing &amp; Residence Life office</h3>
				<p><a href="tel:4085544900">(408) 554-4900</a> &nbsp;&middot;&nbsp; residencelife@scu.edu &nbsp;&middot;&nbsp; Mon&ndash;Fri, 8 AM &ndash; 5 PM &nbsp;&middot;&nbsp; Benson Memorial Center, Room 212</p>
			</div>
		</div>
<?php include "includes/footer.php"; ?>
