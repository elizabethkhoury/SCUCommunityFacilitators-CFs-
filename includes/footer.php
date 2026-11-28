<?php
	# bottom of every page
	$footerName = "Santa Clara University &middot; Residence Life";
	if(!$publicPage && $hall != ""){
		$footerName = show($halls[$hall]["name"])." &middot; Santa Clara University";
	}
?>
		<footer>
			<div class="footerLeft">
				<p class="footerName">SCU Community Facilitators</p>
				<p class="small">Copyright &copy; <?php echo date("Y"); ?> <?php echo $footerName; ?></p>
			</div>
			<p class="footerRight">Housing &amp; Residence Life: <a href="tel:4085544900">(408) 554-4900</a> &nbsp;&middot;&nbsp; <a href="https://www.scu.edu" target="_blank">scu.edu</a></p>
		</footer>
	</body>
</html>
