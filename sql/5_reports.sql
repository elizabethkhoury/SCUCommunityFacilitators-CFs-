-- reports table for the damage report form
USE cf_site;
SET NAMES utf8mb4;

DROP TABLE IF EXISTS reports;
CREATE TABLE reports(
	id INT unsigned AUTO_INCREMENT PRIMARY KEY,
	hall_key VARCHAR(20) NOT NULL,
	location TEXT NOT NULL,
	description TEXT NOT NULL,
	noticed TEXT,
	photo TEXT,
	contact TEXT,
	is_anonymous INT NOT NULL DEFAULT 0,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) DEFAULT CHARSET=utf8mb4;
