<?php
	# Amita: log in sessions. Every page that needs a logged-in user includes this file.
	session_start();

	# ---------- Staying logged in for 30 days ----------
	# The cookie holds a random code, never the password. The database only keeps a hash of the code.
	# Pages include db.php before this file, so $connection is ready.

	function remember_me($userId){
		global $connection;
		$selector = bin2hex(random_bytes(12));
		$token = bin2hex(random_bytes(32));
		$expires = time() + (30 * 24 * 60 * 60);
		$hash = hash("sha256", $token);
		$connection->query("DELETE FROM remember_tokens WHERE expires_at < ".time());
		$connection->query("INSERT INTO remember_tokens (selector, token_hash, user_id, expires_at) VALUES ('$selector', '$hash', $userId, $expires)");
		setcookie("cf_remember", "$selector:$token", array("expires" => $expires, "path" => "/", "httponly" => true, "samesite" => "Lax"));
	}

	# Returns array(selector, token) from the cookie, or null if there isn't a proper one
	function remember_cookie(){
		if(isset($_COOKIE["cf_remember"]) && is_string($_COOKIE["cf_remember"]) && preg_match("/^[a-f0-9]{24}:[a-f0-9]{64}$/", $_COOKIE["cf_remember"])){
			return explode(":", $_COOKIE["cf_remember"]);
		}
		return null;
	}

	function forget_me(){
		global $connection;
		$parts = remember_cookie();
		if($parts != null){
			$connection->query("DELETE FROM remember_tokens WHERE selector = '".$parts[0]."'");
		}
		setcookie("cf_remember", "", time() - 3600, "/");
	}

	# No session (browser was closed)? Log back in if the 30 day cookie is still good.
	if(!isset($_SESSION["user_id"]) && remember_cookie() != null){
		list($selector, $token) = remember_cookie();
		$result = $connection->query("SELECT users.*, remember_tokens.token_hash FROM remember_tokens JOIN users ON users.id = remember_tokens.user_id WHERE selector = '$selector' AND expires_at > ".time());
		if($result->num_rows == 1){
			$row = $result->fetch_assoc();
			if(hash_equals($row["token_hash"], hash("sha256", $token))){
				session_regenerate_id(true);
				$_SESSION["user_id"] = $row["id"];
				$_SESSION["name"] = $row["name"];
				$_SESSION["email"] = $row["email"];
				$_SESSION["hall"] = $row["hall_key"];
				$_SESSION["role"] = role_for($connection->real_escape_string($row["email"]), $row["hall_key"]);
			}
		}
	}

	# The secret code in a password reset link (used by forgot.php and reset.php)
	function reset_code($userId, $expires, $passwordHash){
		return hash_hmac("sha256", "$userId|$expires", $passwordHash);
	}

	# Sends people who aren't logged in back to the log in page
	function require_login(){
		if(!isset($_SESSION["user_id"])){
			header("Location: index.php");
			exit();
		}
	}

	# ---------- User types (use these to show or hide features) ----------
	# true for a CF in their own hall
	function isCF(){
		return isset($_SESSION["role"]) && $_SESSION["role"] == "cf";
	}

	# true for an administrator (someone in the leaders table) in their own hall
	function isStaff(){
		return isset($_SESSION["role"]) && $_SESSION["role"] == "staff";
	}

	# true if this user may add or change things for this hall
	function can_manage($hall){
		return (isCF() || isStaff()) && $_SESSION["hall"] == $hall;
	}

	# Put at the top of a page only CFs and staff of this hall may open (Sarayu's manage page)
	function require_cf($hall){
		require_login();
		if(!can_manage($hall)){
			header("Location: events.php?hall=".urlencode($hall)."&denied=1");
			exit();
		}
	}

	# 'cf', 'staff' or 'student' for this email IN THIS HALL, so a CF only gets
	# the event tools for the hall they actually work in. $email and $hall must already be safe for SQL.
	function role_for($email, $hall){
		global $connection;
		if($connection->query("SELECT id FROM leaders WHERE email = '$email' AND hall_key = '$hall'")->num_rows > 0){
			return "staff";
		}
		if($connection->query("SELECT id FROM cfs WHERE email = '$email' AND hall_key = '$hall'")->num_rows > 0){
			return "cf";
		}
		return "student";
	}

	# True if this hall is the one the student lives in
	function isMyHall($hall){
		return $hall == $_SESSION["hall"];
	}
?>