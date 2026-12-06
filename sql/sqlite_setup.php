<?php
	# Elizabeth: builds data/cf_site.db (SQLite) from the same 5 MySQL files in this folder.
	# Run it from the project folder:  php sql/sqlite_setup.php
	# Running it again starts the database over (every table is dropped and refilled).

	if(php_sapi_name() != "cli"){
		die("Run this from the terminal: php sql/sqlite_setup.php");
	}

	$folder = dirname(__DIR__)."/data";
	if(!is_dir($folder)){
		mkdir($folder, 0777);
	}
	$file = $folder."/cf_site.db";

	$pdo = new PDO("sqlite:".$file);
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

	$sqlFiles = array("1_halls.sql", "2_users.sql", "3_cfs.sql", "4_events.sql", "5_reports.sql");

	foreach($sqlFiles as $name){
		$sql = file_get_contents(__DIR__."/".$name);

		# Take out the MySQL-only parts so SQLite can read the file
		$sql = preg_replace("/^\s*(CREATE DATABASE|USE|SET NAMES)\b.*$/mi", "", $sql);
		$sql = preg_replace("/INT\s+unsigned\s+AUTO_INCREMENT\s+PRIMARY\s+KEY/i", "INTEGER PRIMARY KEY AUTOINCREMENT", $sql);
		$sql = preg_replace("/INT\s+unsigned/i", "INTEGER", $sql);
		$sql = preg_replace("/\)\s*DEFAULT\s+CHARSET\s*=\s*\w+/i", ")", $sql);

		$pdo->beginTransaction();
		$pdo->exec($sql);
		$pdo->commit();
		echo "Imported $name\n";
	}

	# Show how many rows each table got
	foreach(array("halls", "users", "leaders", "remember_tokens", "cfs", "events", "reports") as $table){
		$count = $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
		echo "$table: $count rows\n";
	}
	echo "Done: $file\n";
?>
