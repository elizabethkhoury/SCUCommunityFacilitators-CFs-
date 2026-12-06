-- Sarayu: events table
USE cf_site;
SET NAMES utf8mb4;

DROP TABLE IF EXISTS events;
CREATE TABLE events(
	id INT unsigned AUTO_INCREMENT PRIMARY KEY,
	hall_key VARCHAR(20) NOT NULL,
	title VARCHAR(150) NOT NULL,
	event_date DATE NOT NULL,
	event_time VARCHAR(30) NOT NULL DEFAULT '',
	location VARCHAR(100) NOT NULL DEFAULT '',
	hosts VARCHAR(100) NOT NULL DEFAULT '',
	flyer VARCHAR(200) NOT NULL DEFAULT ''
) DEFAULT CHARSET=utf8mb4;
-- hall_key is graham, finn, magis, sobrato, casa, swig, dunne or mcwalsh
-- flyer is a path like images/graham/flyers/yoga-and-boba.jpg

-- sample rows: replace with the real 77 events later
INSERT INTO events (hall_key, title, event_date, event_time, location, hosts, flyer) VALUES
('graham', 'Yoga and Boba', '2026-12-10', '7:00 PM', 'Graham Lounge', 'Graham CFs', 'images/graham/flyers/yoga-and-boba.jpg'),
('swig', 'Swigsgiving', '2026-12-11', '6:30 PM', 'Swig Courtyard', 'Swig CFs', 'images/swig/flyers/swigsgiving.jpg'),
('finn', 'Froyoga', '2026-12-12', '', 'Finn Lounge', 'Finn CFs', 'images/finn/flyers/froyoga.jpg');