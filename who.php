<?php
	# who do I call page
	include "db.php";
	include "includes/auth.php";
	require_login();
	include "includes/halls.php";

	$hall = getHall();
	$h = $halls[$hall];
	$staff = staffWord($hall); # CF, or NR for the Villas

	$pageTitle = "Who Do I Call?";
	$active = "who";
	include "includes/header.php";
?>
		<div class="content">
			<h1>Who Do I Call?</h1>
			<p class="subtitle">Find what's going on below. If you're not sure, ask any <?php echo $staff; ?> and we'll help you figure it out.</p>

			<div class="row">
				<div class="box callBox emergency">
					<p class="label">1 &middot; EMERGENCY</p>
					<h2>Call 911 or Campus Safety</h2>
					<p class="how">Campus Safety: <a href="tel:4085544444">(408) 554-4444</a> (24/7)</p>
					<hr/>
					<p class="label">For things like:</p>
					<ul>
						<li>Fire or smoke</li>
						<li>Someone is hurt or really sick</li>
						<li>You feel unsafe</li>
					</ul>
				</div>
				<div class="box callBox">
					<p class="label">2 &middot; URGENT, BUT NOT AN EMERGENCY</p>
					<h2>Call the on-duty <?php echo $staff; ?></h2>
					<p class="how">Duty phone: <?php if($h["duty_phone"] != ""){ echo phoneLink($h["duty_phone"]); }else{ echo "coming soon"; } ?></p>
					<p class="small">
						<?php
							if($h["duty_hours"] != ""){
								echo "On duty ".show($h["duty_hours"]).".";
							}else{
								echo "On-duty hours for this hall coming soon.";
							}
						?>
					</p>
					<hr/>
					<p class="label">For things like:</p>
					<ul>
						<li>Locked out of your room</li>
						<li>Flooding or a big leak</li>
						<li>Loud noise late at night</li>
					</ul>
				</div>
			</div>

			<div class="row">
				<div class="box callBox">
					<p class="label">3 &middot; EVERYDAY STUFF</p>
					<h2>Talk to your <?php echo $staff; ?></h2>
					<p class="how">Stop by their room or send a message</p>
					<hr/>
					<p class="label">For things like:</p>
					<ul>
						<li>Roommate problems</li>
						<li>Questions about the hall</li>
						<li>Not sure who to ask</li>
					</ul>
					<a class="button outlineButton" href="meet.php?hall=<?php echo $hall; ?>">Find your <?php echo $staff; ?></a>
				</div>
				<div class="box callBox">
					<p class="label">4 &middot; SOMETHING IS BROKEN</p>
					<h2>Submit a work order</h2>
					<p class="how">Facilities will come fix it</p>
					<hr/>
					<p class="label">For things like:</p>
					<ul>
						<li>Broken blinds or furniture</li>
						<li>No heat or hot water</li>
						<li>Lights not working</li>
					</ul>
					<p class="small">Someone damaged the hall? <a href="resources.php?hall=<?php echo $hall; ?>#report">Report it here</a> (you can stay anonymous).</p>
					<a class="button outlineButton" href="https://scu.starrezhousing.com/StarRezPortalX/Login" target="_blank">SCU Housing portal &#8599;</a>
				</div>
			</div>

			<h2>Other campus offices</h2>
			<table>
				<tr>
					<th>OFFICE</th>
					<th>GO HERE FOR</th>
					<th>CONTACT</th>
				</tr>
				<tr>
					<td><b>Counseling (CAPS)</b></td>
					<td>Stress, anxiety, or just needing someone to talk to</td>
					<td><a href="tel:4085544501">(408) 554-4501</a> &middot; 24/7 line: <a href="tel:4085545220">(408) 554-5220</a></td>
				</tr>
				<tr>
					<td><b>Student Health Center</b></td>
					<td>Feeling sick, appointments, health questions</td>
					<td><a href="tel:4085544501">(408) 554-4501</a></td>
				</tr>
				<tr>
					<td><b>Housing Office</b></td>
					<td>Room changes, housing forms, move-in / move-out</td>
					<td><a href="tel:4085544900">(408) 554-4900</a> &middot; housing@scu.edu</td>
				</tr>
				<tr>
					<td><b>Campus Safety</b></td>
					<td>Safety concerns, or urgent maintenance after hours</td>
					<td><a href="tel:4085544444">(408) 554-4444</a></td>
				</tr>
				<tr>
					<td><b><?php echo show($h["short_name"]); ?> front desk</b></td>
					<td>In-person help in the hall</td>
					<td><?php if($h["desk_hours"] != ""){ echo show($h["desk_hours"]); }else{ echo "Hours coming soon"; } ?></td>
				</tr>
			</table>
		</div>
<?php include "includes/footer.php"; ?>
