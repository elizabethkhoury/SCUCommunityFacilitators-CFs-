<?php
	# get all the halls from the database
	$halls = array();

	if($result = $connection->query("SELECT * FROM halls ORDER BY sort_order")){
		$numOfRows = $result->num_rows;
		while($numOfRows > 0){
			$row = $result->fetch_assoc();
			$halls[$row["hall_key"]] = $row;
			$numOfRows--;
		}
	}

	# get the hall from the url, or use the student's own hall
	function getHall(){
		global $halls;
		if(isset($_GET["hall"]) && array_key_exists($_GET["hall"], $halls)){
			return $_GET["hall"];
		}
		return $_SESSION["hall"];
	}

	# the Villas have NRs (Neighborhood Representatives), every other hall has CFs
	function staffWord($hallKey){
		if($hallKey == "villas"){
			return "NR";
		}
		return "CF";
	}

	function staffTitle($hallKey){
		if($hallKey == "villas"){
			return "Neighborhood Representative";
		}
		return "Community Facilitator";
	}

	# show the value, or "coming soon" if it's blank
	function orSoon($value){
		if($value == ""){
			return "<span class='soon'>Coming soon</span>";
		}
		return show($value);
	}

	# make a phone number into a link
	function phoneLink($number){
		$digits = preg_replace("/[^0-9]/", "", $number);
		return "<a href='tel:$digits'>".show($number)."</a>";
	}

	# open a new gmail message to this email
	function gmailLink($email){
		return "https://mail.google.com/mail/?view=cm&fs=1&to=".$email;
	}
?>
