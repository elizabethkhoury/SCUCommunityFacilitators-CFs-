-- Sarayu: events table + every hall's fall quarter events (from the CF flyers)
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

-- graham
INSERT INTO events (hall_key, title, event_date, event_time, location, hosts, flyer) VALUES
('graham', 'Pilgrahamage', '2026-09-30', '7:30 PM', 'Every wing', 'every wing''s CF', 'images/graham/flyers/pilgrahamage.jpg'),
('graham', 'Graham Grand Prix', '2026-10-08', '6:00 PM', 'Graham Commons', 'Bennett & Anna', 'images/graham/flyers/graham-grand-prix.jpg'),
('graham', 'DIY Body Butter', '2026-10-14', '8:00 PM', 'Graham Commons', 'Keerthi & Ben', 'images/graham/flyers/diy-body-butter.jpg'),
('graham', 'Yoga and Boba', '2026-10-22', '7:00 PM', 'Graham Commons', 'Hannah & Max', 'images/graham/flyers/yoga-and-boba.jpg'),
('graham', 'Tea with your TIR', '2026-11-03', '6:30 PM', 'Graham Front Desk', 'Max & TIR Andrea', 'images/graham/flyers/tea-with-your-tir.jpg'),
('graham', 'Food from Around the World', '2026-11-04', '7:30 PM', 'Graham Commons', 'Jasmine, Sofia, Max & Anna', 'images/graham/flyers/food-from-around-the-world.jpg'),
('graham', 'Broke but Make It Cute', '2026-11-11', '7:30 PM', '', 'Michelle & Jasmine', 'images/graham/flyers/broke-but-make-it-cute.jpg'),
('graham', 'Suckers for Succulents', '2026-11-16', '7:30 - 8:30 PM', 'Graham Commons', 'Raymond & Jonah', 'images/graham/flyers/suckers-for-succulents.jpg'),
('graham', 'Gingerbread Engineering', '2026-12-01', '7:00 PM', 'Graham Commons', 'Liz & Sofia', 'images/graham/flyers/gingerbread-engineering.jpg');

-- finn
INSERT INTO events (hall_key, title, event_date, event_time, location, hosts, flyer) VALUES
('finn', 'Ice Cream Social', '2026-09-21', '9:00 PM', 'Finn Commons', 'Finn CFs', 'images/finn/flyers/ice-cream-social.jpg'),
('finn', 'Cura Crafts: Pennants & Pizza', '2026-09-23', '7:30 PM', 'Finn Commons', 'FD Chan', 'images/finn/flyers/cura-crafts-pennants-pizza.jpg'),
('finn', 'Froyoga', '2026-09-30', '7:30 PM', 'Finn Commons', 'Finn CFs', 'images/finn/flyers/froyoga.jpg'),
('finn', 'Cura Cafe: Mud Cups', '2026-10-05', '8:00 PM', 'Finn', 'CF Eli', 'images/finn/flyers/cura-cafe-mud-cups.jpg'),
('finn', 'Beyond the Books', '2026-10-07', '7:30 PM', 'Finn Commons', 'FD Chan & Finn CFs', 'images/finn/flyers/beyond-the-books.jpg'),
('finn', 'Roblox Social', '2026-10-13', '8:00 PM', 'Finn Commons', 'CFs Graciela & Colin', 'images/finn/flyers/roblox-social.jpg'),
('finn', 'Día de los Muertos: Ofrenda Building', '2026-10-14', '8:00 PM', 'Finn Commons', 'CF Kenna', 'images/finn/flyers/dia-de-los-muertos.jpg'),
('finn', 'Mochi Donut Night', '2026-10-19', '7:30 PM', 'Finn Commons', 'Finn CFs (CF Dessert Night)', 'images/finn/flyers/mochi-donut-night.jpg'),
('finn', 'Mocktails & Mingle', '2026-10-20', '8:00 PM', '1st Floor Lounge', 'CFs Claire, Lavanya & Eli', 'images/finn/flyers/mocktails-and-mingle.jpg'),
('finn', 'Gratitude Journal', '2026-10-21', '7:30 PM', 'Finn Commons', 'Finn CFs', 'images/finn/flyers/gratitude-journal.jpg'),
('finn', 'Monday Night Dessert', '2026-11-02', '7:30 PM', 'Finn Commons', 'CFs Claire & Lavanya', 'images/finn/flyers/monday-night-dessert.jpg'),
('finn', 'Cookies with the Career Center', '2026-11-04', '7:30 PM', 'Finn Commons', 'CF Graciela', 'images/finn/flyers/cookies-career-center.jpg'),
('finn', 'Matcha Cookies & Spin Night', '2026-11-11', '7:00 PM', 'Finn Commons', 'Cura (financial wellness)', 'images/finn/flyers/matcha-cookies-spin-night.jpg'),
('finn', 'Ultimate Frisbee Tournament', '2026-11-13', '', 'Res Life Cup competition', 'Res Life (represent your RLC!)', 'images/finn/flyers/ultimate-frisbee.jpg'),
('finn', 'Wing 1B Wing Social', '2026-11-14', '1:00 PM', 'Wing 1B', 'CF Anjie', 'images/finn/flyers/wing-1b-social.jpg'),
('finn', 'TJ''s & PJ''s Party', '2026-11-19', '8:00 - 9:30 PM', 'First Floor Lounge', 'CFs Kenna & Celeste', 'images/finn/flyers/tjs-and-pjs.jpg'),
('finn', 'Just Dance Off', '2026-12-02', '7:30 PM', 'Finn Commons', 'CFs Celeste & Colin', 'images/finn/flyers/just-dance-off.jpg');

-- sobrato
INSERT INTO events (hall_key, title, event_date, event_time, location, hosts, flyer) VALUES
('sobrato', 'Games & Cookies', '2026-09-25', '6:30 PM', 'The Den', 'CF Damien', 'images/sobrato/flyers/games-and-cookies.jpg'),
('sobrato', 'Hot Ones', '2026-09-29', '6:45 PM', 'Sobrato Commons', 'Loyola RLC', 'images/sobrato/flyers/hot-ones.jpg'),
('sobrato', 'Roll the Dice, Break the Ice', '2026-10-01', '6:00 PM', 'Sobrato Commons', 'Loyola RLC', 'images/sobrato/flyers/roll-the-dice.jpg'),
('sobrato', 'Tea & Totes', '2026-10-05', '5:00 PM', 'The Den', 'Sobrato CFs', 'images/sobrato/flyers/tea-and-totes.jpg'),
('sobrato', 'Create the Cats', '2026-10-12', '8:00 PM', 'Sobrato Commons', 'Sobrato CFs', 'images/sobrato/flyers/create-the-cats.jpg'),
('sobrato', 'Sip & Bloom', '2026-10-15', '7:30 PM', 'Sobrato Commons', 'CFs Gracie, Valeria, Wudase, Ashely & SF Taylor', 'images/sobrato/flyers/sip-and-bloom.jpg'),
('sobrato', 'Eat the Movie: The Princess and the Frog', '2026-10-28', '7:00 PM', 'Sobrato', 'CFs Gracie, Valeria & Wudase', 'images/sobrato/flyers/eat-the-movie.jpg'),
('sobrato', 'Squeeze the Stress Away', '2026-12-03', '8:00 - 9:00 PM', 'Front Desk', 'CFs Gracie & Sarah', 'images/sobrato/flyers/squeeze-the-stress-away.jpg'),
('sobrato', 'Finals Sweet Treat', '2026-12-07', 'starting at 5:00 PM', 'Front Desk', 'CF Sarah', 'images/sobrato/flyers/finals-sweet-treat.jpg');

-- magis
INSERT INTO events (hall_key, title, event_date, event_time, location, hosts, flyer) VALUES
('magis', 'Say Cheese! and Meet Magis', '2026-09-25', '7:30 PM', 'Magis Courtyard', 'Magis CFs', 'images/magis/flyers/say-cheese.jpg'),
('magis', 'Safe Sips', '2026-10-01', '7:30 - 8:30 PM', 'Flip Front Desk', 'Magis CFs', 'images/magis/flyers/safe-sips.jpg'),
('magis', 'The Magis Doodle Booth', '2026-10-06', '7:00 - 8:00 PM', 'Camp Front Desk', 'CF Josephine', 'images/magis/flyers/doodle-booth.jpg'),
('magis', 'Pumpkin Painting', '2026-10-08', '7:30 - 8:30 PM', 'Flip Front Desk', 'CFs Toby & Carolyn', 'images/magis/flyers/pumpkin-painting.jpg'),
('magis', 'Magis Ice Cream Social', '2026-10-12', '7:30 PM', 'Campisi Lobby', 'CFs Izzy & Rick', 'images/magis/flyers/ice-cream-social.jpg'),
('magis', 'Cane''s & Keychains', '2026-10-13', '7:00 - 8:00 PM', 'Campisi Front Desk', 'CFs Josephine & Amarachi', 'images/magis/flyers/canes-and-keychains.jpg'),
('magis', 'Pause & Play: FIFA and Reflect', '2026-10-27', '7:00 PM', 'Campisi Basement', 'CF Olu', 'images/magis/flyers/pause-and-play.jpg'),
('magis', 'Potions & Pastries', '2026-10-30', '8:00 - 9:30 PM', 'Camp Basement', 'CFs Matthew & Carolyn', 'images/magis/flyers/potions-and-pastries.jpg'),
('magis', 'Walking Tacos', '2026-11-01', '7:00 PM', 'Flip/Camp Courtyard', 'CFs Derek & Matthew', 'images/magis/flyers/walking-tacos.jpg'),
('magis', 'Mario Kart Tournament: Race Responsibly', '2026-11-17', '7:00 PM', 'Campisi Basement', 'CF Amarachi', 'images/magis/flyers/mario-kart.jpg'),
('magis', 'Give Thanks!', '2026-11-18', '7:00 PM', 'Campisi Basement', 'CFs Lasya & Josephine and SF Bianca', 'images/magis/flyers/give-thanks.jpg'),
('magis', 'Crumbl & Connections', '2026-11-19', '7:30 - 8:30 PM', 'Camp Lobby', 'CFs Josephine & Toby', 'images/magis/flyers/crumbl-and-connections.jpg'),
('magis', 'Thanksgiving Dinner', '2026-11-26', '', 'Details sent after you RSVP', 'CF Toby', 'images/magis/flyers/thanksgiving-dinner.jpg'),
('magis', 'Desserts & Discussions (every Wednesday)', '2026-12-09', '7:30 - 8:30 PM', 'Camp Lobby', 'SF Bianca', 'images/magis/flyers/desserts-and-discussions.jpg');

-- swig
INSERT INTO events (hall_key, title, event_date, event_time, location, hosts, flyer) VALUES
('swig', 'Plant a Little Happiness', '2026-10-07', '8:00 PM', 'Swig Lobby', 'Swig CFs', 'images/swig/flyers/plant-a-little-happiness.jpg'),
('swig', 'Sugar & Slime', '2026-10-07', '8:00 PM', 'Swig Lobby', 'CFs Kashi & Angelina', 'images/swig/flyers/sugar-and-slime.jpg'),
('swig', 'Yoga & Boba', '2026-10-15', '7:00 - 8:00 PM', 'Sky Lounge', 'CF Jazmin', 'images/swig/flyers/yoga-and-boba.jpg'),
('swig', 'Swig Soda Social', '2026-10-20', '8:30 PM', 'Swig Sky Lounge', 'CFs Mahi & Kyanh', 'images/swig/flyers/soda-social.jpg'),
('swig', 'Paint & Unwind', '2026-10-21', '8:00 PM', 'Swig Lobby', 'CF Marcia', 'images/swig/flyers/paint-and-unwind.jpg'),
('swig', 'Carve Out Your Quarter', '2026-10-23', '4:30 PM', 'Forge Garden', 'Swig & the Forge Garden', 'images/swig/flyers/carve-out-your-quarter.jpg'),
('swig', 'Fright Fest', '2026-10-28', '5:30 - 7:00 PM', 'Swig Lawn', 'West Campus', 'images/swig/flyers/fright-fest.jpg'),
('swig', 'Scared of Your Spending?', '2026-10-28', '8:00 - 9:00 PM', 'Sky Lounge', 'CF Riley', 'images/swig/flyers/scared-of-your-spending.jpg'),
('swig', 'Día de los Muertos', '2026-11-02', '7:00 PM', 'Swig Lobby', 'Swig CFs', 'images/swig/flyers/dia-de-los-muertos.jpg'),
('swig', 'Matcha & Mingle', '2026-11-03', '7:00 PM', 'Swig Lobby', 'CFs Angelina & Marcia', 'images/swig/flyers/matcha-and-mingle.jpg'),
('swig', 'Sips and Succulents', '2026-11-04', '8:00 - 9:00 PM', 'Swig Lobby', 'Swig CFs', 'images/swig/flyers/sips-and-succulents.jpg'),
('swig', 'Swigsgiving Dinner', '2026-11-15', '6:30 PM', 'Sky Lounge', 'Swig CFs', 'images/swig/flyers/swigsgiving.jpg'),
('swig', 'Grind-N-Dine', '2026-11-17', '8:00 PM', 'Swig Lobby', 'CFs Kashi & Riley', 'images/swig/flyers/grind-n-dine.jpg'),
('swig', 'LinkedIn & Lattes', '2026-11-18', '8:00 PM', 'Swig Lobby', 'CF Emma', 'images/swig/flyers/linkedin-and-lattes.jpg'),
('swig', 'Cozy Winter Night', '2026-12-01', '8:00 - 9:30 PM', 'Swig', 'CFs Emma & Dom', 'images/swig/flyers/cozy-winter-night.jpg'),
('swig', 'Squeeze the Stress Away', '2026-12-02', '7:30 - 8:30 PM', 'Swig Lobby', 'CFs Kyanh & Dom', 'images/swig/flyers/squeeze-the-stress-away.jpg');

-- Graham Pilgrahamage wing flyers (Sep 30)
INSERT INTO events (hall_key, title, event_date, event_time, location, hosts, flyer) VALUES
('graham', 'Popsicle Party', '2026-09-30', '', 'Wing 1B', 'Jasmine', 'images/graham/flyers/pilgrahamage-1b-jasmine.jpg'),
('graham', 'Pie Time', '2026-09-30', '', 'Wing 1C', 'Bennett', 'images/graham/flyers/pilgrahamage-1c-bennett.jpg'),
('graham', 'Fresh Fruit', '2026-09-30', '', 'Wing 1D', 'Hannah', 'images/graham/flyers/pilgrahamage-1d-hannah.jpg'),
('graham', 'Popcorn & Films', '2026-09-30', '', 'Wing 2B', 'Max', 'images/graham/flyers/pilgrahamage-2b-max.jpg'),
('graham', 'Trivia for Costco Cookies', '2026-09-30', '', 'Wing 2C', 'Ben', 'images/graham/flyers/pilgrahamage-2c-ben.jpg'),
('graham', 'Spin for S''mores', '2026-09-30', '', 'Wing 2D', 'Sofia', 'images/graham/flyers/pilgrahamage-2d-sofia.jpg'),
('graham', 'Singing & Sundaes', '2026-09-30', '', 'Wing 3A', 'Raymond', 'images/graham/flyers/pilgrahamage-3a-raymond.jpg'),
('graham', 'Pizookies', '2026-09-30', '', 'Wing 3B', 'Michelle', 'images/graham/flyers/pilgrahamage-3b-michelle.jpg'),
('graham', 'Nacho Bingo', '2026-09-30', '', 'Wing 3C', 'Keerthi', 'images/graham/flyers/pilgrahamage-3c-keerthi.jpg'),
('graham', 'Lemonade', '2026-09-30', '', 'Wing 3D', 'Liz', 'images/graham/flyers/pilgrahamage-3d-liz.jpg'),
('graham', 'Breakfast for Dinner', '2026-09-30', '', 'Wing 4C', 'Anna', 'images/graham/flyers/pilgrahamage-4c-anna.jpg'),
('graham', 'Pancakes & Waffles', '2026-09-30', '', 'Wing 4D', 'Jonah', 'images/graham/flyers/pilgrahamage-4d-jonah.jpg');
