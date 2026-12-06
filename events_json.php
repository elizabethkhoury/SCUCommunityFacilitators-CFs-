<?php
	# Sarayu: a hall's events as JSON (Amita's home.js reads this)
	include_once "db.php";

	header("Content-Type: application/json");

	$hall = clean($_GET["hall"] ?? "");

	# recent=1 means only recent and upcoming events (used on the home page)
	if(isset($_GET["recent"])){
		$query = "SELECT * FROM events WHERE hall_key = '$hall'
			AND event_date >= DATE_SUB(CURDATE(), INTERVAL 14 DAY)
			ORDER BY event_date ASC LIMIT 5";
	}else{
		$query = "SELECT * FROM events WHERE hall_key = '$hall' ORDER BY event_date ASC";
	}

	$events = array();

	try{
		$result = $connection->query($query);
		while($row = $result->fetch_assoc()){
			$events[] = array(
				"id" => $row["id"],
				"title" => $row["title"],
				"date" => date("M j", strtotime($row["event_date"])),
				"time" => $row["event_time"],
				"location" => $row["location"],
				"hosts" => $row["hosts"],
				"flyer" => $row["flyer"]
			);
		}
	}catch(mysqli_sql_exception $e){
		$events = array();
	}

	echo json_encode(array("hall" => $hall, "events" => $events));
?>