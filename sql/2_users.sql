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
('finn', 'Lupe Ponce-Gome', 'Resident Director (RD)', 'lponcegomez@scu.edu', 'images/finn/leadership/lupe.jpg', 10),
('finn', 'Kira Whetstone', 'Assistant Resident Director (ARD)', 'kwhetstone@scu.edu', 'images/finn/leadership/kira.jpg', 20),
('finn', 'Dr. Chan Thai', 'Faculty Director (FD)', 'cthai@scu.edu', 'images/finn/leadership/chan.jpg', 30),
('finn', 'Shelley Byron', 'Spirituality Facilitator (SF)', 'sbyron@scu.edu', 'images/finn/leadership/shelley.jpg', 40),
('mcwalsh', 'Jamie Ly', 'Resident Director (RD)', 'jly2@scu.edu', 'images/mcwalsh/leadership/jamie.jpg', 10),
-- the rest come from each hall's Contact Us section on scu.edu/living
-- no photo yet, so the card shows their first initial
('mcwalsh', 'Aarush Malik', 'Assistant Resident Director (ARD)', 'aimalik@scu.edu', NULL, 20),
('mcwalsh', 'Khushi Dahiya', 'Spirituality Facilitator (SF)', 'kdahiya@scu.edu', NULL, 30),
('mcwalsh', 'Evelyn Ferraro', 'Faculty Director (FD)', 'eferraro@scu.edu', NULL, 40),
-- Magis RD is listed as "To Be Announced", so it stays "coming soon"
('magis', 'Armen Kazazean', 'Assistant Resident Director (ARD)', 'akazazean@scu.edu', NULL, 20),
('magis', 'Bianca Duarte', 'Spirituality Facilitator (SF)', 'bduarte@scu.edu', NULL, 30),
('magis', 'Katie Dowse', 'Faculty Director (FD)', 'kdowse@scu.edu', NULL, 40),
('sobrato', 'Vanessa Blaylock', 'Resident Director (RD)', 'vblaylock@scu.edu', NULL, 10),
('sobrato', 'Faith Dang', 'Assistant Resident Director (ARD)', 'fldang@scu.edu', NULL, 20),
('sobrato', 'Taylor Monge', 'Spirituality Facilitator (SF)', 'tmonge@scu.edu', NULL, 30),
('sobrato', 'Brita Bookser', 'Faculty Director (FD)', 'bbookser@scu.edu', NULL, 40),
('casa', 'Anna Eidmann', 'Resident Director (RD)', 'aeidmann@scu.edu', NULL, 10),
('casa', 'Victor Bueno Garcia', 'Assistant Resident Director (ARD)', 'vbgarcia@scu.edu', NULL, 20),
('casa', 'Justin Seidel', 'Spirituality Facilitator (SF)', 'jseidel@scu.edu', NULL, 30),
('casa', 'Michael Taylor', 'Faculty Director (FD)', 'mjtaylor@scu.edu', NULL, 40),
('dunne', 'Marqueze Kennedy', 'Resident Director (RD)', 'mkennedy2@scu.edu', NULL, 10),
('dunne', 'Shloka Raghavan', 'Assistant Resident Director (ARD)', 'sraghavan3@scu.edu', NULL, 20),
('dunne', 'Ore Otegbade', 'Spirituality Facilitator (SF)', 'ootegbade@scu.edu', NULL, 30),
('dunne', 'Hamed Akbari', 'Faculty Director (FD)', 'hakbari@scu.edu', NULL, 40);


-- Keeps people logged in for 30 days (see includes/auth.php)
DROP TABLE IF EXISTS remember_tokens;
CREATE TABLE remember_tokens(
	selector CHAR(24) PRIMARY KEY,
	token_hash CHAR(64) NOT NULL,
	user_id INT unsigned NOT NULL,
	expires_at INT unsigned NOT NULL
);
