-- Amita: users table (filled when people sign up) and leaders table
USE cf_site;
SET NAMES utf8mb4;

DROP TABLE IF EXISTS users;
CREATE TABLE users(
	id INT unsigned AUTO_INCREMENT PRIMARY KEY,
	name TEXT NOT NULL,
	email VARCHAR(100) NOT NULL UNIQUE,
	password_hash TEXT NOT NULL,
	hall_key VARCHAR(20) NOT NULL,
	role VARCHAR(10) NOT NULL DEFAULT 'student'
) DEFAULT CHARSET=utf8mb4;
-- role is 'student', 'cf' or 'staff'.
-- signup.php sets it for you: emails in the cfs table become 'cf',
-- emails in the leaders table become 'staff', everyone else is 'student'.

DROP TABLE IF EXISTS leaders;
CREATE TABLE leaders(
	id INT unsigned AUTO_INCREMENT PRIMARY KEY,
	hall_key VARCHAR(20) NOT NULL,
	name TEXT NOT NULL,
	role TEXT NOT NULL,
	email VARCHAR(100),
	photo TEXT,
	sort_order INT NOT NULL DEFAULT 0
) DEFAULT CHARSET=utf8mb4;

INSERT INTO leaders (hall_key, name, role, email, photo, sort_order) VALUES
('graham', 'Kaitlyn Bladt', 'Resident Director (RD)', 'kbladt@scu.edu', 'images/graham/leadership/kaitlyn.jpg', 10),
('graham', 'Zach Carlson', 'Assistant Resident Director (ARD)', 'zcarlson@scu.edu', 'images/graham/leadership/zach.jpg', 20),
('graham', 'Hunter Fredericksen', 'Spirituality Facilitator (SF)', 'rfredericksen@scu.edu', 'images/graham/leadership/hunter.jpg', 30),
('graham', 'Dr. Susan Kennedy', 'Faculty Director (FD)', 'skennedy3@scu.edu', 'images/graham/leadership/kennedy.jpg', 40),
('swig', 'Gabriela Ruelas', 'Resident Director (RD)', 'ganayaruelas@scu.edu', 'images/swig/leadership/gabriela.jpg', 10),
('swig', 'Tommy Goyette', 'Assistant Resident Director (ARD)', 'tgoyette@scu.edu', 'images/swig/leadership/tommy.jpg', 20),
('swig', 'Nick Snyder', 'Spirituality Facilitator (SF)', 'nsnyder@scu.edu', 'images/swig/leadership/nick.jpg', 30),
('swig', 'Sreela Sarkar', 'Faculty Director (FD)', 'ssarkar@scu.edu', 'images/swig/leadership/sreela.jpg', 40),
('finn', 'Lupe', 'Resident Director (RD)', NULL, 'images/finn/leadership/lupe.jpg', 10),
('finn', 'Kira', 'Assistant Resident Director (ARD)', NULL, 'images/finn/leadership/kira.jpg', 20),
('finn', 'Dr. Chan Thai', 'Faculty Director (FD)', NULL, 'images/finn/leadership/chan.jpg', 30),
('finn', 'Shelley Byron', 'Spirituality Facilitator (SF)', NULL, 'images/finn/leadership/shelley.jpg', 40),
('mcwalsh', 'Jamie Ly', 'Resident Director (RD)', 'jly2@scu.edu', 'images/mcwalsh/leadership/jamie.jpg', 10);


-- Keeps people logged in for 30 days (see includes/auth.php)
DROP TABLE IF EXISTS remember_tokens;
CREATE TABLE remember_tokens(
	selector CHAR(24) PRIMARY KEY,
	token_hash CHAR(64) NOT NULL,
	user_id INT unsigned NOT NULL,
	expires_at INT unsigned NOT NULL
);
