-- cfs table and the CFs in each hall
-- only some halls have photos and emails for now
USE cf_site;
SET NAMES utf8mb4;

DROP TABLE IF EXISTS cfs;
CREATE TABLE cfs(
	id INT unsigned AUTO_INCREMENT PRIMARY KEY,
	hall_key VARCHAR(20) NOT NULL,
	name TEXT NOT NULL,
	floor TEXT,
	year TEXT,
	major TEXT,
	email VARCHAR(100),
	photo TEXT,
	about TEXT,
	sort_order INT NOT NULL DEFAULT 0
) DEFAULT CHARSET=utf8mb4;

-- graham
INSERT INTO cfs (hall_key, name, floor, year, major, email, photo, about, sort_order) VALUES ('graham', 'Bennett', '1st', '2nd year', 'Business Management | Entrepreneurship', 'brbrady@scu.edu', 'images/graham/cfs/bennett.jpg', 'From Bellevue, WA. Favorite food on campus: TJ tacos from La Parilla. Fun fact: I speak Spanish!', 10);
INSERT INTO cfs (hall_key, name, floor, year, major, email, photo, about, sort_order) VALUES ('graham', 'Hannah', '1st', '4th year', 'Accounting | Business Analytics', 'hespinoza@scu.edu', 'images/graham/cfs/hannah.jpg', 'From Midlothian, TX. Favorite spot on campus: the pool. Fun fact: I have a twin brother!', 20);
INSERT INTO cfs (hall_key, name, floor, year, major, email, photo, about, sort_order) VALUES ('graham', 'Jasmine', '1st', '4th year', 'Mechanical & Aerospace Engineering', 'jsenteza@scu.edu', 'images/graham/cfs/jasmine.jpg', 'From Los Angeles, CA. Favorite spot near campus: Cafe In. Fun fact: I hate bread!', 30);
INSERT INTO cfs (hall_key, name, floor, year, major, email, photo, about, sort_order) VALUES ('graham', 'Max', '2nd', '3rd year', 'Psychology | Sociology', 'mkanter2@scu.edu', 'images/graham/cfs/max.jpg', 'From San Martin, CA. Favorite spot on campus: 2nd floor of the library. Fun fact: I like music!', 40);
INSERT INTO cfs (hall_key, name, floor, year, major, email, photo, about, sort_order) VALUES ('graham', 'Ben', '2nd', '3rd year', 'Finance', 'bkilbreath@scu.edu', 'images/graham/cfs/ben.jpg', 'From Snoqualmie, WA. Favorite food on campus: the açaí bowl from Benson. Fun fact: I like to go hiking.', 50);
INSERT INTO cfs (hall_key, name, floor, year, major, email, photo, about, sort_order) VALUES ('graham', 'Sofia', '2nd', '2nd year', 'Marketing | Digital Filmmaking', 'saguilar@scu.edu', 'images/graham/cfs/sofia.jpg', 'From Carlsbad, CA. Favorite spot on campus: Bucky''s Closet for free clothes. Fun fact: I play club field hockey!', 60);
INSERT INTO cfs (hall_key, name, floor, year, major, email, photo, about, sort_order) VALUES ('graham', 'Keerthi', '3rd', '3rd year', 'Electrical & Computer Engineering', 'kramakuri@scu.edu', 'images/graham/cfs/keerthi.jpg', 'From Fremont, CA. Favorite spots near campus: Valley Fair & Santana Row. Fun fact: I have a very high spice tolerance!', 70);
INSERT INTO cfs (hall_key, name, floor, year, major, email, photo, about, sort_order) VALUES ('graham', 'Liz', '3rd', '3rd year', 'Computer Science & Engineering | Math', 'ekhoury@scu.edu', 'images/graham/cfs/liz.jpg', 'From Lodi, CA. Favorite study spot: SCDI. Fun fact: I can solve a Rubik''s Cube!', 80);
INSERT INTO cfs (hall_key, name, floor, year, major, email, photo, about, sort_order) VALUES ('graham', 'Raymond', '3rd', '3rd year', 'Economics | Real Estate', 'rgravely@scu.edu', 'images/graham/cfs/raymond.jpg', 'From Los Angeles, CA. Favorite spot near campus: Valley Fair. Fun fact: I''ve been to over ten states!', 90);
INSERT INTO cfs (hall_key, name, floor, year, major, email, photo, about, sort_order) VALUES ('graham', 'Michelle', '3rd', '4th year', 'Neuroscience | Public Health & Biology', 'marellanoreyes@scu.edu', 'images/graham/cfs/michelle.jpg', 'From Gilroy, CA. Favorite food spot near campus: Croissante. Fun fact: I can play the piano and guitar!', 100);
INSERT INTO cfs (hall_key, name, floor, year, major, email, photo, about, sort_order) VALUES ('graham', 'Jonah', '4th', '3rd year', 'Civil Engineering | Sustainability', 'jkchun@scu.edu', 'images/graham/cfs/jonah.jpg', 'From Oahu, Hawaii. Favorite spot near campus: Trader Joe''s. Fun fact: I used to do glassblowing!', 110);
INSERT INTO cfs (hall_key, name, floor, year, major, email, photo, about, sort_order) VALUES ('graham', 'Anna', '4th', '3rd year', 'Marketing & Psychology', 'aedwards2@scu.edu', 'images/graham/cfs/anna.jpg', 'From Berkhamsted, England. Favorite spot near campus: Da Vien. Fun fact: I don''t like tea, despite being from England.', 120);

-- swig (listed in floor order)
INSERT INTO cfs (hall_key, name, email, photo, sort_order) VALUES ('swig', 'Jazmin', 'jarenasrojas@scu.edu', 'images/swig/cfs/jazmin.jpg', 10);
INSERT INTO cfs (hall_key, name, email, photo, sort_order) VALUES ('swig', 'Angelina', 'avigilante@scu.edu', 'images/swig/cfs/angelina.jpg', 20);
INSERT INTO cfs (hall_key, name, email, photo, sort_order) VALUES ('swig', 'Riley', 'rmorello@scu.edu', 'images/swig/cfs/riley.jpg', 30);
INSERT INTO cfs (hall_key, name, email, photo, sort_order) VALUES ('swig', 'Mahi', 'mshah8@scu.edu', 'images/swig/cfs/mahi.jpg', 40);
INSERT INTO cfs (hall_key, name, email, photo, sort_order) VALUES ('swig', 'Bijan', 'bbozorgchami@scu.edu', 'images/swig/cfs/bijan.jpg', 50);
INSERT INTO cfs (hall_key, name, email, photo, sort_order) VALUES ('swig', 'Emma', 'valvarez@scu.edu', 'images/swig/cfs/emma.jpg', 60);
INSERT INTO cfs (hall_key, name, email, photo, sort_order) VALUES ('swig', 'Kyanh', 'kglover@scu.edu', 'images/swig/cfs/kyanh.jpg', 70);
INSERT INTO cfs (hall_key, name, email, photo, sort_order) VALUES ('swig', 'Marcia', 'mssantos@scu.edu', 'images/swig/cfs/marcia.jpg', 80);
INSERT INTO cfs (hall_key, name, email, photo, sort_order) VALUES ('swig', 'Kashi', 'kdaceus@scu.edu', 'images/swig/cfs/kashi.jpg', 90);
INSERT INTO cfs (hall_key, name, email, photo, sort_order) VALUES ('swig', 'Dom', 'dgmagana@scu.edu', 'images/swig/cfs/dom.jpg', 100);

-- finn
INSERT INTO cfs (hall_key, name, photo, sort_order) VALUES ('finn', 'Anjie', 'images/finn/cfs/anjie.jpg', 10);
INSERT INTO cfs (hall_key, name, photo, sort_order) VALUES ('finn', 'Arpitha', 'images/finn/cfs/arpitha.jpg', 20);
INSERT INTO cfs (hall_key, name, photo, sort_order) VALUES ('finn', 'Celeste', 'images/finn/cfs/celeste.jpg', 30);
INSERT INTO cfs (hall_key, name, photo, sort_order) VALUES ('finn', 'Claire', 'images/finn/cfs/claire.jpg', 40);
INSERT INTO cfs (hall_key, name, photo, sort_order) VALUES ('finn', 'Colin', 'images/finn/cfs/colin.jpg', 50);
INSERT INTO cfs (hall_key, name, photo, sort_order) VALUES ('finn', 'Eli', 'images/finn/cfs/eli.jpg', 60);
INSERT INTO cfs (hall_key, name, photo, sort_order) VALUES ('finn', 'Emerson', 'images/finn/cfs/emerson.jpg', 70);
INSERT INTO cfs (hall_key, name, photo, sort_order) VALUES ('finn', 'Graciela', 'images/finn/cfs/graciela.jpg', 80);
INSERT INTO cfs (hall_key, name, photo, sort_order) VALUES ('finn', 'Kenna', 'images/finn/cfs/kenna.jpg', 90);
INSERT INTO cfs (hall_key, name, photo, sort_order) VALUES ('finn', 'Lavanya', 'images/finn/cfs/lavanya.jpg', 100);
INSERT INTO cfs (hall_key, name, photo, sort_order) VALUES ('finn', 'Mia', 'images/finn/cfs/mia.jpg', 110);
INSERT INTO cfs (hall_key, name, photo, sort_order) VALUES ('finn', 'Vignesh', 'images/finn/cfs/vignesh.jpg', 120);

-- sobrato
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('sobrato', 'Ashley', 10);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('sobrato', 'Damian', 20);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('sobrato', 'Daniel', 30);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('sobrato', 'Gracie', 40);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('sobrato', 'Jacob', 50);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('sobrato', 'Robbie', 60);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('sobrato', 'Roman', 70);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('sobrato', 'Sarah', 80);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('sobrato', 'Valeria', 90);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('sobrato', 'Wudase', 100);

-- magis
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('magis', 'Amarachi', 10);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('magis', 'Andy', 20);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('magis', 'Carolyn', 30);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('magis', 'Derek', 40);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('magis', 'Izzy', 50);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('magis', 'Josephine', 60);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('magis', 'Lasya', 70);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('magis', 'Matthew', 80);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('magis', 'Olu', 90);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('magis', 'Rick', 100);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('magis', 'Tessa', 110);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('magis', 'Toby', 120);

-- casa
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('casa', 'Aidan', 10);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('casa', 'Anixia', 20);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('casa', 'Annesley', 30);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('casa', 'Callan', 40);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('casa', 'Daniela', 50);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('casa', 'Elhannen', 60);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('casa', 'Jacob', 70);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('casa', 'Jessica', 80);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('casa', 'Matteo', 90);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('casa', 'Viki', 100);

-- dunne
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('dunne', 'Barbara', 10);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('dunne', 'Ben', 20);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('dunne', 'Cole', 30);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('dunne', 'Emerson', 40);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('dunne', 'Fernanda', 50);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('dunne', 'Holly', 60);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('dunne', 'Manuel', 70);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('dunne', 'Matthew', 80);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('dunne', 'Meg', 90);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('dunne', 'Song', 100);

-- mcwalsh
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('mcwalsh', 'Alan', 10);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('mcwalsh', 'Charlie', 20);
INSERT INTO cfs (hall_key, name, email, photo, about, sort_order) VALUES ('mcwalsh', 'Darasimi', 'eogunleye@scu.edu', 'images/mcwalsh/cfs/darasimi.jpg', 'McLaughlin-Walsh 3rd Floor · she/her', 30);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('mcwalsh', 'Leslie', 40);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('mcwalsh', 'Lety', 50);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('mcwalsh', 'Maya', 60);
INSERT INTO cfs (hall_key, name, email, photo, about, sort_order) VALUES ('mcwalsh', 'Migo', 'jhizon@scu.edu', 'images/mcwalsh/cfs/migo.jpg', 'Nobili 3rd Floor · he/him', 70);
INSERT INTO cfs (hall_key, name, email, photo, about, sort_order) VALUES ('mcwalsh', 'Omar', 'oservaciotrinidad@scu.edu', 'images/mcwalsh/cfs/omar.jpg', 'Nobili 2nd Floor · he/him', 80);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('mcwalsh', 'Priyanka', 90);
INSERT INTO cfs (hall_key, name, sort_order) VALUES ('mcwalsh', 'Varun', 100);
