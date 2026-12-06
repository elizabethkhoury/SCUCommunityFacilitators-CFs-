<?php
	# Amita: ends the session and goes back to the log in page
	include "db.php";
	include "includes/auth.php";
	forget_me(); # so they aren't logged straight back in
	session_unset();
	session_destroy();
	header("Location: index.php");
?>
