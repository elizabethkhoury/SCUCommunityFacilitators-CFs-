<?php
	# Sarayu: a hall's events as XML (events_xml.php?hall=graham)
	include "db.php";

	header("Content-Type: application/xml; charset=utf-8");

	$hall = clean($_GET["hall"] ?? "");

	# build the XML document
	$xml = new DOMDocument("1.0", "UTF-8");
	$xml->formatOutput = true;
	$root = $xml->createElement("events");
	$root->setAttribute("hall", $hall);
	$xml->appendChild($root);

	try{
		$result = $connection->query("SELECT * FROM events WHERE hall_key = '$hall' ORDER BY event_date ASC");
		while($row = $result->fetch_assoc()){
			$event = $xml->createElement("event");
			$event->setAttribute("id", $row["id"]);

			# createTextNode makes sure special characters like & can't break the XML
			$fields = array(
				"title" => $row["title"],
				"date" => $row["event_date"],
				"time" => $row["event_time"],
				"location" => $row["location"],
				"hosts" => $row["hosts"],
				"flyer" => $row["flyer"]
			);
			foreach($fields as $name => $value){
				$tag = $xml->createElement($name);
				$tag->appendChild($xml->createTextNode($value));
				$event->appendChild($tag);
			}
			$root->appendChild($event);
		}
	}catch(mysqli_sql_exception $e){
		# if the query fails, the page just shows an empty <events> list
	}

	echo $xml->saveXML();
?>