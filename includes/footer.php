<?php
	# bottom of every page
	$footerName = "Santa Clara University &middot; Residence Life";
	if(!$publicPage && $hall != ""){
		$footerName = show($halls[$hall]["name"])." &middot; Santa Clara University";
	}
	# help link goes to this hall's Who Do I Call page, or your own hall's
	$helpHall = $hall;
	if(!$publicPage && $helpHall == ""){
		$helpHall = $_SESSION["hall"];
	}
?>
		<footer>
			<div class="footerLeft">
				<p class="footerName">SCU Community Facilitators</p>
				<p class="small">Copyright &copy; <?php echo date("Y"); ?> <?php echo $footerName; ?></p>
				<?php if(!$publicPage){ ?>
					<p class="small">Not sure who to ask? See <a href="who.php?hall=<?php echo $helpHall; ?>">Who Do I Call?</a> or talk to your <?php echo staffWord($helpHall); ?>.</p>
				<?php } ?>
			</div>
			<p class="footerRight">Housing &amp; Residence Life: <a href="tel:4085544900">(408) 554-4900</a> &nbsp;&middot;&nbsp; <a href="https://www.scu.edu" target="_blank">scu.edu</a></p>
		</footer>
	</body>
</html>
