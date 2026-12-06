<?php
	# copy this file and name it config.php
	# config.php is not pushed to GitHub

	# which database to use: "mysql" (XAMPP) or "sqlite" (SCU SSL server, which has no MySQL for PHP)
	# for sqlite, make the database file first with: php sql/sqlite_setup.php
	$dbType = "mysql";
	$sqliteFile = __DIR__."/data/cf_site.db";

	# database login (XAMPP default)
	$server = "localhost";
	$username = "root";
	$password = "";
	$database = "cf_site";

	# hCaptcha test keys
	$hcaptchaSiteKey = "10000000-ffff-ffff-ffff-000000000001";
	$hcaptchaSecret = "0x0000000000000000000000000000000000000000";

	# set to false to turn off hCaptcha
	$useCaptcha = true;
?>
