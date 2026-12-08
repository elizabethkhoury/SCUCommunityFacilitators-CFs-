-- run this file first, it makes the database and the halls table
CREATE DATABASE IF NOT EXISTS cf_site CHARACTER SET utf8mb4;
USE cf_site;
SET NAMES utf8mb4;

DROP TABLE IF EXISTS halls;
CREATE TABLE halls(
	id INT unsigned AUTO_INCREMENT PRIMARY KEY,
	hall_key VARCHAR(20) NOT NULL UNIQUE,
	name TEXT NOT NULL,
	short_name TEXT NOT NULL,
	photo TEXT NOT NULL,
	duty_phone TEXT,
	duty_hours TEXT,
	desk_hours TEXT,
	sort_order INT NOT NULL DEFAULT 0
) DEFAULT CHARSET=utf8mb4;

-- blank values show "coming soon" on the site
INSERT INTO halls (hall_key, name, short_name, photo, duty_phone, duty_hours, desk_hours, sort_order) VALUES
('graham', 'Graham Residence Hall', 'Graham', 'images/graham/graham-hall.jpg', '(408) 687-0202', 'Sun–Thu nights 7 PM – 8 AM, and all weekend from Fri 7 PM to Sun 7 PM', 'Open daily, 5 PM – 12 AM', 10),
('finn', 'Finn Residence Hall', 'Finn', 'images/finn/finn-hall.jpg', '', '', '', 20),
('magis', 'Campisi & Sanfilippo (Magis)', 'Campisi & Sanfilippo', 'images/magis/campisi-hall.jpg', '', '', '', 30),
('sobrato', 'Sobrato Residence Hall', 'Sobrato', 'images/sobrato/sobrato-hall.jpg', '', '', '', 40),
('casa', 'Casa Italiana', 'Casa Italiana', 'images/casa/casa-italiana-hall.jpg', '', '', '', 50),
('swig', 'Swig Residence Hall', 'Swig', 'images/swig/swig-hall.jpg', '(408) 595-1410', '', '', 60),
('dunne', 'Dunne Residence Hall', 'Dunne', 'images/dunne/dunne-hall.jpg', '', '', '', 70),
('mcwalsh', 'McLaughlin-Walsh & Nobili', 'McLaughlin-Walsh & Nobili', 'images/mcwalsh/mclaughlin-walsh-hall.jpg', '', '', '', 80),
('villas', 'University Villas', 'Villas', 'images/villas/villas-hall.jpg', '', '', '', 90);
