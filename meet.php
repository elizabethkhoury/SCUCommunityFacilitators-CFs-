<?php
	# meet the CFs page (meet.php?hall=graham)
	include "db.php";
	include "includes/auth.php";
	require_login();
	include "includes/halls.php";

	$hall = getHall();
	$h = $halls[$hall];

	# get this hall's CFs
	$cfs = array();
	$floors = array();
	if($result = $connection->query("SELECT * FROM cfs WHERE hall_key = '$hall' ORDER BY sort_order")){
		$numOfRows = $result->num_rows;
		while($numOfRows > 0){
			$row = $result->fetch_assoc();
			$cfs[] = $row;
			if($row["floor"] != "" && !in_array($row["floor"], $floors)){
				$floors[] = $row["floor"];
			}
			$numOfRows--;
		}
	}

	# show one CF card, use their first letter if there's no photo
	function cfCard($cf){
		echo "<div class='box cfCard'>";
		if($cf["photo"] != ""){
			echo "<img src='".$cf["photo"]."' alt='Photo of ".show($cf["name"])."'/>";
		}else{
			echo "<div class='initial'>".substr($cf["name"], 0, 1)."</div>";
		}
		echo "<h3>".show($cf["name"])."</h3>";
		if($cf["floor"] != ""){
			echo "<p class='info'>".show($cf["floor"])." Floor &middot; ".show($cf["year"])."</p>";
			echo "<p class='info'>".show($cf["major"])."</p>";
			echo "<p>".show($cf["about"])."</p>";
		}else{
			echo "<p class='info'>Community Facilitator</p>";
			if($cf["about"] != ""){
				echo "<p>".show($cf["about"])."</p>";
			}
		}
		if($cf["email"] != ""){
			echo "<p><a href='".gmailLink($cf["email"])."' target='_blank'>Contact &rarr;</a></p>";
		}
		echo "</div>";
	}

	$pageTitle = "Meet the CFs";
	$active = "meet";
	include "includes/header.php";
?>
		<div class="content">
		<?php if(count($floors) > 0){ ?>
			<!-- CFs grouped by floor -->
			<div id="meetTop">
				<div id="meetIntro">
					<h1>Meet the CFs</h1>
					<p class="subtitle">Meet the <?php echo count($cfs); ?> CFs of <?php echo show($h["name"]); ?>, sorted by floor. They are here to help!</p>
					<label for="floorSelect"><b>Floor:</b></label>
					<select id="floorSelect" onchange="showFloor()">
						<option value="all">All floors</option>
						<?php
							foreach($floors as $f){
								echo "<option value='$f'>$f Floor</option>";
							}
						?>
					</select>
				</div>
				<?php
					if($hall == "graham"){
						echo "<img id='teamPhoto' src='images/graham/cf-team.jpg' alt='Group photo of the Graham Hall CF team'/>";
					}
				?>
			</div>
			<div id="meetLayout">
				<div id="cfList">
					<?php
						foreach($floors as $f){
							echo "<div class='floorSection' id='floor-$f'>";
							echo "<h2>$f Floor</h2>";
							echo "<div class='cfRow'>";
							foreach($cfs as $cf){
								if($cf["floor"] == $f){
									cfCard($cf);
								}
							}
							echo "</div></div>";
						}
					?>
				</div>
				<div id="sidebar">
					<div class="box">
						<h2>Resources</h2>
						<h3>How to submit a work order</h3>
						<ol>
							<li>Log in to the SCU Housing portal</li>
							<li>Click the menu (three lines) in the upper-left</li>
							<li>Click "Submit Work Order"</li>
						</ol>
						<a href="https://scu.starrezhousing.com/StarRezPortalX/Login" target="_blank">SCU Housing portal &#8599;</a>
						<hr/>
						<h3>Who do I call?</h3>
						<p>Not sure who to contact? <a href="who.php?hall=<?php echo $hall; ?>">See the full list</a>.</p>
						<hr/>
						<h3>Front desk hours</h3>
						<p><?php echo orSoon($h["desk_hours"]); ?></p>
					</div>
					<div class="box redBorder">
						<h3>Need a CF right now?</h3>
						<p class="small">Call the on-duty CF phone:</p>
						<p class="phone"><?php if($h["duty_phone"] != ""){ echo phoneLink($h["duty_phone"]); }else{ echo orSoon(""); } ?></p>
						<hr/>
						<h3>On-duty hours</h3>
						<p><?php echo orSoon($h["duty_hours"]); ?></p>
					</div>
				</div>
			</div>
		<?php }else{ ?>
			<!-- no floors yet, show all CFs -->
			<h1>Meet the CFs</h1>
			<?php
				if(count($cfs) > 0 && $cfs[0]["photo"] != ""){
					echo "<p class='subtitle'>Meet the ".count($cfs)." CFs of ".show($h["name"]).", listed by floor. They are here to help!</p>";
				}else{
					echo "<p class='subtitle'>The ".count($cfs)." Community Facilitators of ".show($h["name"]).". Photos and details coming soon.</p>";
				}
				if($h["duty_phone"] != ""){
					echo "<div class='tanBox' id='dutyBox'>";
					echo "<h3>Need the on-duty CF in ".show($h["short_name"])."?</h3>";
					echo "<p>Call the ".show($h["short_name"])." duty phone: ".phoneLink($h["duty_phone"])."</p>";
					echo "</div>";
				}
			?>
			<div id="hallCFList">
				<?php
					foreach($cfs as $cf){
						cfCard($cf);
					}
				?>
			</div>
		<?php } ?>
		</div>
		<script src="scripts/cfs.js"></script>
<?php include "includes/footer.php"; ?>
