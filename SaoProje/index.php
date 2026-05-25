<?php
try {
    $db = new PDO('sqlite:cv.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}
$info = $db->query("SELECT * FROM general_info LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$education = $db->query("SELECT * FROM education")->fetchAll(PDO::FETCH_ASSOC);
$skills = $db->query("SELECT * FROM skills")->fetchAll(PDO::FETCH_ASSOC);
$hobbies = $db->query("SELECT * FROM hobbies")->fetchAll(PDO::FETCH_ASSOC);
$certificates = $db->query("SELECT * FROM certificates")->fetchAll(PDO::FETCH_ASSOC);

// Ödev kağıdında kesinlikle yazılması istenen spesifik sıralı sorgu:
$jobs = $db->query("SELECT * FROM jobs ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV - <?php echo htmlspecialchars($info['fullname']); ?></title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; max-width: 850px; margin: 30px auto; padding: 20px; background-color: #f4f6f9; color: #333; line-height: 1.6; }
        .section { background: white; padding: 25px; margin-bottom: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        
        /* Fotoğraf ve Üst Alan Düzeni */
        .profile-container { display: flex; align-items: center; gap: 25px; border-left: 5px solid #007BFF; }
        .profile-pic { width: 130px; height: 130px; border-radius: 50%; object-fit: cover; border: 3px solid #007BFF; background-color: #eee; }
        .info-details h1 { margin: 0 0 10px 0; font-size: 26px; color: #111; }
        .contact-info { margin: 0; color: #555; font-size: 14px; }
        
        h2 { color: #007BFF; font-size: 18px; margin-top: 0; border-bottom: 2px solid #eef2f5; padding-bottom: 10px; }
        ul { list-style: none; padding: 0; margin: 0; }
        li { padding: 10px 0; border-bottom: 1px solid #f1f1f1; }
        li:last-child { border-bottom: none; }
        
        .item-title { font-weight: bold; color: #222; }
        .item-sub { color: #666; font-size: 14px; }
        .badge-list { display: flex; flex-wrap: wrap; gap: 8px; }
        .badge { background: #e7f1ff; color: #007BFF; padding: 6px 12px; border-radius: 20px; font-size: 13px; font-weight: 500; }
    </style>
</head>
<body>

    <div class="section profile-container">
        <img src="<?php echo htmlspecialchars($info['profile_image_path']); ?>" alt="Profil Fotoğrafı" class="profile-pic">
        <div class="info-details">
            <h1><?php echo htmlspecialchars($info['fullname']); ?></h1>
            <p class="contact-info">
                <strong>Şehir:</strong> <?php echo htmlspecialchars($info['city']); ?> &nbsp;|&nbsp; 
                <strong>E-posta:</strong> <?php echo htmlspecialchars($info['email']); ?> <br>
                <strong>Telefon:</strong> <?php echo htmlspecialchars($info['phone']); ?>
            </p>
        </div>
    </div>

    <div class="section">
        <h2>Eğitim Bilgileri</h2>
        <ul>
            <?php foreach ($education as $edu): ?>
                <li>
                    <div class="item-title"><?php echo htmlspecialchars($edu['school']); ?></div>
                    <div class="item-sub"><?php echo htmlspecialchars($edu['department']); ?> (<?php echo htmlspecialchars($edu['years']); ?>)</div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="section">
        <h2>İş Deneyimleri</h2>
        <ul>
            <?php foreach ($jobs as $job): ?>
                <li>
                    <div class="item-title"><?php echo htmlspecialchars($job['title']); ?></div>
                    <div class="item-sub"><?php echo htmlspecialchars($job['company']); ?> (<?php echo htmlspecialchars($job['years']); ?>)</div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="section">
        <h2>Bilgisayar Bilgisi</h2>
        <div class="badge-list">
            <?php foreach ($skills as $skill): ?>
                <span class="badge"><?php echo htmlspecialchars($skill['skill_name']); ?></span>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="section">
        <h2>Sertifikalar</h2>
        <ul>
            <?php foreach ($certificates as $cert): ?>
                <li><div class="item-title">✓ <?php echo htmlspecialchars($cert['certificate_name']); ?></div></li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="section">
        <h2>Hobiler</h2>
        <ul>
            <?php foreach ($hobbies as $hobby): ?>
                <li>• <?php echo htmlspecialchars($hobby['hobby_name']); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>

</body>
</html>