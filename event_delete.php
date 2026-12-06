<?php
	# Sarayu: deletes an event (after the JavaScript "Are you sure"), then goes back to manage.php
	include "db.php";
	include "includes/auth.php";
	require_login();
	include "includes/halls.php";

	# Only the delete buttons on manage.php send a POST
	if($_SERVER["REQUEST_METHOD"] != "POST"){
		header("Location: events.php");
		exit();
	}

	$hall = $_POST["hall"] ?? "";
	if(!array_key_exists($hall, $halls)){
		$hall = $_SESSION["hall"];
	}
	require_cf($hall);

	$id = (int)($_POST["id"] ?? 0);
	$safeHall = clean($hall);

	try{
		$result = $connection->query("SELECT title FROM events WHERE id = $id AND hall_key = '$safeHall'");
		if($result->num_rows == 1){
			$row = $result->fetch_assoc();
			$connection->query("DELETE FROM events WHERE id = $id AND hall_key = '$safeHall'");

			# write it to the change log
			$who = str_replace(array("\r", "\n", "|"), " ", $_SESSION["name"]);
			$title = str_replace(array("\r", "\n", "|"), " ", $row["title"]);
			$line = date("Y-m-d g:i A")." | ".$who." | ".$hall." | DELETED | ".$title."\n";
			$file = fopen("files/event_log.txt", "a");
			if($file){
				fwrite($file, $line);
				fclose($file);
			}
		}
	}catch(mysqli_sql_exception $e){
		# if the delete fails, just go back to the page
	}

	header("Location: manage.php?hall=".urlencode($hall)."&done=deleted");
	exit();
?>