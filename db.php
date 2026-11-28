<?php
	# connect to the database
	include_once "config.php";

	# use California time
	date_default_timezone_set("America/Los_Angeles");

	# if it can't connect, show a message
	try{
		$connection = new mysqli($server, $username, $password, $database);
		$connection->set_charset("utf8mb4");
	}catch(mysqli_sql_exception $e){
		die("<p>Can't connect to the database. Make sure MySQL is running in XAMPP.</p>");
	}

	# clean form input
	function clean($data){
		global $connection;
		$data = trim($data);
		$data = stripslashes($data);
		$data = $connection->real_escape_string($data);
		return $data;
	}

	# show text on the page
	function show($text){
		return htmlspecialchars($text);
	}
?>
