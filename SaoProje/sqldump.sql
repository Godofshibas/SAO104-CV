
DROP TABLE IF EXISTS general_info;
DROP TABLE IF EXISTS education;
DROP TABLE IF EXISTS jobs;
DROP TABLE IF EXISTS skills;
DROP TABLE IF EXISTS hobbies;
DROP TABLE IF EXISTS certificates;

CREATE TABLE general_info (
    id INTEGER PRIMARY KEY, 
    fullname TEXT, 
    city TEXT, 
    email TEXT, 
    phone TEXT, 
    profile_image_path TEXT
);

CREATE TABLE education (
    id INTEGER PRIMARY KEY, 
    school TEXT, 
    department TEXT, 
    years TEXT
);

CREATE TABLE jobs (
    id INTEGER PRIMARY KEY, 
    title TEXT, 
    company TEXT, 
    years TEXT
);

CREATE TABLE skills (
    id INTEGER PRIMARY KEY, 
    skill_name TEXT
);

CREATE TABLE hobbies (
    id INTEGER PRIMARY KEY, 
    hobby_name TEXT
);

CREATE TABLE certificates (
    id INTEGER PRIMARY KEY, 
    certificate_name TEXT
);

INSERT INTO general_info (fullname, city, email, phone, profile_image_path) 
VALUES ('Harun Can Karakurt', 'İstanbul', 'karakurth24@itu.edu.tr', '0555 004 2005', 'profile.jpeg');

INSERT INTO education (school, department, years) 
VALUES ('İstanbul Teknik Üniversitesi (İTÜ)', 'Siber Güvenlik Analistliği ve Operatörlüğü', '2024 - Devam Ediyor');

INSERT INTO jobs (title, company, years) 
VALUES ('İşkur Gençlik Programı', 'İTÜ Siber MYO', '2025-2026');

INSERT INTO skills (skill_name) 
VALUES ('SOC Analizi');

INSERT INTO hobbies (hobby_name) 
VALUES ('Doğa Yürüyüşü'), ('Sahil kenarı yürüyüşü'), ('Yürümek');

INSERT INTO certificates (certificate_name) 
VALUES ('Siber Vatan - Beyaz Şapkalı Hacker Eğitimi Başarı Belgesi');