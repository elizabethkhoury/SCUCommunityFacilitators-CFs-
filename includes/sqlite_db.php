<?php
	# Elizabeth: lets the site run on SQLite (the SCU SSL server has no MySQL support for PHP).
	# These two classes copy the few mysqli features our pages use (query, num_rows,
	# fetch_assoc, real_escape_string, insert_id), so no page has to change.

	class SqliteConnection{
		private $pdo;
		public $insert_id = 0;
		public $affected_rows = 0;

		function __construct($file){
			$this->pdo = new PDO("sqlite:".$file);
			# SQL errors throw an exception, same as mysqli does in PHP 8.1+
			$this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			# wait up to 5 seconds if someone else is writing at the same time
			$this->pdo->setAttribute(PDO::ATTR_TIMEOUT, 5);
		}

		# SQLite always uses UTF-8, so there's nothing to set
		function set_charset($charset){
			return true;
		}

		# SELECT gives back a result with num_rows and fetch_assoc, anything else gives back true
		function query($sql){
			# SQLite doesn't have CURDATE() or DATE_SUB(), so put in today's date instead
			$sql = preg_replace_callback("/DATE_SUB\(CURDATE\(\),\s*INTERVAL\s+(\d+)\s+DAY\)/i", function($m){
				return "'".date("Y-m-d", strtotime("-".$m[1]." days"))."'";
			}, $sql);
			$sql = str_ireplace("CURDATE()", "'".date("Y-m-d")."'", $sql);

			$statement = $this->pdo->query($sql);
			if($statement->columnCount() > 0){
				return new SqliteResult($statement->fetchAll(PDO::FETCH_ASSOC));
			}
			$this->insert_id = (int)$this->pdo->lastInsertId();
			$this->affected_rows = $statement->rowCount();
			return true;
		}

		# SQLite escapes a ' by doubling it. quote() adds quotes around the text, so cut them off
		function real_escape_string($text){
			return substr($this->pdo->quote($text), 1, -1);
		}
	}

	class SqliteResult{
		private $rows;
		private $next = 0;
		public $num_rows;

		function __construct($rows){
			$this->rows = $rows;
			$this->num_rows = count($rows);
		}

		# the next row, or null when there are no more (same as mysqli)
		function fetch_assoc(){
			if($this->next < $this->num_rows){
				return $this->rows[$this->next++];
			}
			return null;
		}
	}
?>
