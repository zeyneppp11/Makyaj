<?php
session_start();
include 'inc/baglanti.php';

$mesaj_gonderildi = false;
$hata = '';

// İletişim formu gönderildi mi?
if($_POST){
    $ad = trim($_POST['ad']);
    $email = trim($_POST['email']);
    $konu = trim($_POST['konu']);
    $mesaj = trim($_POST['mesaj']);
    
    if(empty($ad) || empty($email) || empty($konu) || empty($mesaj)){
        $hata = 'Lütfen tüm alanları doldurun!';
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $hata = 'Geçerli bir e-posta adresi girin!';
    } else {
        // İletişim mesajını veritabanına kaydet (tablo oluşturacağız)
        $sql = "CREATE TABLE IF NOT EXISTS iletisim_mesajlari (
            id INT AUTO_INCREMENT PRIMARY KEY,
            ad VARCHAR(100),
            email VARCHAR(100),
            konu VARCHAR(200),
            mesaj TEXT,
            tarih TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $pdo->exec($sql);
        
        $sorgu = $pdo->prepare("INSERT INTO iletisim_mesajlari (ad, email, konu, mesaj) VALUES (?,?,?,?)");
        if($sorgu->execute([$ad, $email, $konu, $mesaj])){
            $mesaj_gonderildi = true;
        } else {
            $hata = 'Mesaj gönderilirken bir hata oluştu!';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>İletişim | Makyaj Dükkanı</title>
    <link rel="stylesheet" href="CSS/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .contact-container {
            max-width: 1200px;
            margin: 60px auto;
            padding: 0 20px;
        }
        .contact-header {
            text-align: center;
            margin-bottom: 50px;
        }
        .contact-header h1 {
            font-size: 36px;
            color: #1e1e1e;
            margin-bottom: 10px;
        }
        .contact-header p {
            color: #666;
        }
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
        }
        .contact-info {
            background: white;
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }
        .info-item {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #f0f0f0;
        }
        .info-icon {
            width: 50px;
            height: 50px;
            background: #fdf2f8;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .info-icon i {
            font-size: 24px;
            color: #d44c6f;
        }
        .info-text h3 {
            font-size: 18px;
            margin-bottom: 8px;
        }
        .info-text p {
            color: #666;
            line-height: 1.5;
        }
        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        .social-links a {
            width: 40px;
            height: 40px;
            background: #f5f5f7;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #d44c6f;
            transition: 0.2s;
        }
        .social-links a:hover {
            background: #d44c6f;
            color: white;
            transform: translateY(-3px);
        }
        .contact-form {
            background: white;
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid #e5e5e5;
            border-radius: 12px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none;
            border-color: #d44c6f;
        }
        .btn-submit {
            width: 100%;
            background: #d44c6f;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }
        .btn-submit:hover {
            background: #b83a5a;
            transform: translateY(-2px);
        }
        .alert {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        .alert.success {
            background: #e8f8f0;
            color: #2e7d64;
            border-left: 4px solid #2ecc71;
        }
        .alert.error {
            background: #fee;
            color: #c0392b;
            border-left: 4px solid #e74c3c;
        }
        .map-container {
            margin-top: 50px;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }
        .map-container iframe {
            width: 100%;
            height: 400px;
            border: none;
        }
        @media (max-width: 768px) {
            .contact-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<?php include 'inc/header.php'; ?>

<div class="contact-container">
    <div class="contact-header">
        <h1>İletişim</h1>
        <p>Size nasıl yardımcı olabiliriz? Bize ulaşın!</p>
    </div>

    <div class="contact-grid">
        <!-- İletişim Bilgileri -->
        <div class="contact-info">
            <div class="info-item">
                <div class="info-icon">
                    <i class="fa-solid fa-location-dot"></i>
                </div>
                <div class="info-text">
                    <h3>Adres</h3>
                    <p>İstanbul, Türkiye<br>Mağazamızı ziyaret edin</p>
                </div>
            </div>
            
            <div class="info-item">
                <div class="info-icon">
                    <i class="fa-solid fa-phone"></i>
                </div>
                <div class="info-text">
                    <h3>Telefon</h3>
                    <p>+90 212 555 1234<br>+90 212 555 5678</p>
                </div>
            </div>
            
            <div class="info-item">
                <div class="info-icon">
                    <i class="fa-regular fa-envelope"></i>
                </div>
                <div class="info-text">
                    <h3>E-posta</h3>
                    <p>info@makyajdukkani.com<br>destek@makyajdukkani.com</p>
                </div>
            </div>
            
            <div class="info-item">
                <div class="info-icon">
                    <i class="fa-regular fa-clock"></i>
                </div>
                <div class="info-text">
                    <h3>Çalışma Saatleri</h3>
                    <p>Pazartesi - Cumartesi: 09:00 - 20:00<br>Pazar: 12:00 - 18:00</p>
                </div>
            </div>
            
            <div class="social-links">
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                <a href="#"><i class="fa-brands fa-twitter"></i></a>
                <a href="#"><i class="fa-brands fa-youtube"></i></a>
                <a href="#"><i class="fa-brands fa-tiktok"></i></a>
                <a href="#"><i class="fa-brands fa-facebook"></i></a>
            </div>
        </div>

        <!-- İletişim Formu -->
        <div class="contact-form">
            <h3 style="margin-bottom: 20px;">Bize Mesaj Gönderin</h3>
            
            <?php if($mesaj_gonderildi): ?>
                <div class="alert success">✅ Mesajınız başarıyla gönderildi! En kısa sürede size dönüş yapacağız.</div>
            <?php endif; ?>
            
            <?php if($hata): ?>
                <div class="alert error">❌ <?= $hata ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <input type="text" name="ad" placeholder="Ad Soyad" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" placeholder="E-posta Adresiniz" required>
                </div>
                <div class="form-group">
                    <select name="konu" required>
                        <option value="">Konu Seçin</option>
                        <option value="Ürün Sorusu">Ürün Sorusu</option>
                        <option value="Sipariş Durumu">Sipariş Durumu</option>
                        <option value="İade ve Değişim">İade ve Değişim</option>
                        <option value="Şikayet">Şikayet</option>
                        <option value="Diğer">Diğer</option>
                    </select>
                </div>
                <div class="form-group">
                    <textarea name="mesaj" rows="5" placeholder="Mesajınız..." required></textarea>
                </div>
                <button type="submit" class="btn-submit">
                    <i class="fa-regular fa-paper-plane"></i> Mesaj Gönder
                </button>
            </form>
        </div>
    </div>

    <!-- Harita -->
    <div class="map-container">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3009.234567890123!2d28.9784!3d41.037!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14cab7654321abcd%3A0x123456789abcdef!2s%C4%B0stanbul%2C%20T%C3%BCrkiye!5e0!3m2!1str!2s!4v1234567890123!5m2!1str!2s" 
            allowfullscreen="" 
            loading="lazy">
        </iframe>
    </div>
</div>

<?php include 'inc/footer.php'; ?>
</body>
</html>