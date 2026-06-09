<?php 
session_start();
include 'inc/baglanti.php';

// Zaten giriş yaptıysa yönlendir
if(isset($_SESSION['kullanici_id'])){
    header("Location: index.php");
    exit;
}

$hata = '';
$basari = '';

if($_POST){
    $ad_soyad = $_POST['ad_soyad'];
    $email = $_POST['email'];
    $sifre = md5($_POST['sifre']);
    $sifre_tekrar = md5($_POST['sifre_tekrar']);
    
    // Şifre kontrolü
    if($_POST['sifre'] != $_POST['sifre_tekrar']){
        $hata = '<div class="alert error">❌ Şifreler eşleşmiyor!</div>';
    } else {
        // Email daha önce kayıtlı mı?
        $kontrol = $pdo->prepare("SELECT * FROM kullanicilar WHERE email = ?");
        $kontrol->execute([$email]);
        
        if($kontrol->rowCount() > 0){
            $hata = '<div class="alert error">❌ Bu email zaten kayıtlı!</div>';
        } else {
            $sorgu = $pdo->prepare("INSERT INTO kullanicilar (ad_soyad, email, sifre, yetki) VALUES (?,?,?, 'kullanici')");
            if($sorgu->execute([$ad_soyad, $email, $sifre])){
                $basari = '<div class="alert success">✅ Kayıt başarılı! Şimdi giriş yapabilirsin.</div>';
            } else {
                $hata = '<div class="alert error">❌ Kayıt sırasında bir hata oluştu!</div>';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kayıt Ol | Makyaj Dükkanı</title>
    <link rel="stylesheet" href="CSS/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .register-container {
            max-width: 450px;
            margin: 80px auto;
            background: white;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            padding: 40px;
        }
        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .register-header i {
            font-size: 50px;
            color: #d44c6f;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group input {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            font-size: 15px;
        }
        .form-group input:focus {
            outline: none;
            border-color: #d44c6f;
        }
        .register-btn {
            width: 100%;
            background: #1e1e1e;
            color: white;
            padding: 14px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
        }
        .register-btn:hover {
            background: #d44c6f;
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
        }
        .alert {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        .alert.success {
            background: #e8f8f0;
            color: #2ecc71;
            border-left: 4px solid #2ecc71;
        }
        .alert.error {
            background: #fee;
            color: #e74c3c;
            border-left: 4px solid #e74c3c;
        }
    </style>
</head>
<body>

<?php include 'inc/header.php'; ?>

<div class="register-container">
    <div class="register-header">
        <i class="fa-regular fa-user-plus"></i>
        <h2>Hesap Oluştur</h2>
        <p>Ücretsiz kaydol, indirimlerden faydalan!</p>
    </div>
    
    <?= $basari ?>
    <?= $hata ?>
    
    <form method="POST">
        <div class="form-group">
            <input type="text" name="ad_soyad" placeholder="Ad Soyad" required>
        </div>
        <div class="form-group">
            <input type="email" name="email" placeholder="E-posta adresin" required>
        </div>
        <div class="form-group">
            <input type="password" name="sifre" placeholder="Şifre" required>
        </div>
        <div class="form-group">
            <input type="password" name="sifre_tekrar" placeholder="Şifre (Tekrar)" required>
        </div>
        <button type="submit" class="register-btn">Kayıt Ol</button>
    </form>
    
    <div class="login-link">
        Zaten üye misin? <a href="giris.php">Giriş yap</a>
    </div>
</div>

<?php include 'inc/footer.php'; ?>
</body>
</html>