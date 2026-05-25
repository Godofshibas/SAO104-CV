<?php
try {
    $db = new PDO('sqlite:cv.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $db->exec("DROP TABLE IF EXISTS general_info");
    $db->exec("DROP TABLE IF EXISTS education");
    $db->exec("DROP TABLE IF EXISTS jobs");
    $db->exec("DROP TABLE IF EXISTS skills");
    $db->exec("DROP TABLE IF EXISTS hobbies");
    $db->exec("DROP TABLE IF EXISTS certificates");

    $db->exec("CREATE TABLE general_info (id INTEGER PRIMARY KEY, fullname TEXT, city TEXT, email TEXT, phone TEXT, profile_image_path TEXT)");
    $db->exec("CREATE TABLE education (id INTEGER PRIMARY KEY, school TEXT, department TEXT, years TEXT)");
    $db->exec("CREATE TABLE jobs (id INTEGER PRIMARY KEY, title TEXT, company TEXT, years TEXT)");
    $db->exec("CREATE TABLE skills (id INTEGER PRIMARY KEY, skill_name TEXT)");
    $db->exec("CREATE TABLE hobbies (id INTEGER PRIMARY KEY, hobby_name TEXT)");
    $db->exec("CREATE TABLE certificates (id INTEGER PRIMARY KEY, certificate_name TEXT)");

    $db->exec("INSERT INTO general_info (fullname, city, email, phone, profile_image_path) 
               VALUES ('Harun Can Karakurt', 'İstanbul', 'karakurth24@itu.edu.tr', '0555 004 2005', 'profile.jpeg')");
    
    $db->exec("INSERT INTO education (school, department, years) 
               VALUES ('İstanbul Teknik Üniversitesi (İTÜ)', 'Siber Güvenlik Analistliği ve Operatörlüğü', '2024 - Devam Ediyor')");
    
    $db->exec("INSERT INTO jobs (title, company, years) VALUES ('İşkur Gençlik Programı', 'İTÜ Siber MYO', '2025-2026')");
    
    $db->exec("INSERT INTO skills (skill_name) VALUES ('SOC Analizi')");
    $db->exec("INSERT INTO hobbies (hobby_name) VALUES ('Doğa Yürüyüşü'), ('Sahil kenarı yürüyüşü'), ('Yürümek')");
    $db->exec("INSERT INTO certificates (certificate_name) VALUES ('Siber Vatan - Beyaz Şapkalı Hacker Eğitimi Başarı Belgesi')");

    echo "<h1>Veritabanı ve Tablolar Başarıyla Kuruldu!</h1><p>Şimdi 127.0.0.1/SaoProje/index.php sayfasına gidip CV'yi görebilirsiniz.</p>";
} catch (PDOException $e) {
    echo "Kurulum Hatası: " . $e->getMessage();
}
?>