<?php 
session_start();
include 'inc/baglanti.php';

// Kullanıcı zaten giriş yaptıysa ana sayfaya yönlendir
if(isset($_SESSION['kullanici_id'])){
    if($_SESSION['yetki'] == 'admin'){
        header("Location: admin/index.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

$hata = '';
$mesaj = '';

// URL'den mesaj kontrolü
if(isset($_GET['mesaj'])){
    if($_GET['mesaj'] == 'lutfen_giris_yapin'){
        $mesaj = '<div class="alert warning">⚠️ Sepete eklemek için önce giriş yapmalısın!</div>';
    }
}

if($_POST){
    $email = $_POST['email'];
    $sifre = md5($_POST['sifre']);
    
    $sorgu = $pdo->prepare("SELECT * FROM kullanicilar WHERE email=? AND sifre=?");
    $sorgu->execute([$email, $sifre]);
    $kullanici = $sorgu->fetch();
    
    if($kullanici){
        $_SESSION['kullanici_id'] = $kullanici['id'];
        $_SESSION['kullanici_ad'] = $kullanici['ad_soyad'];
        $_SESSION['yetki'] = $kullanici['yetki'];
        
        if($kullanici['yetki'] == 'admin'){
            header("Location: admin/index.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        $hata = '<div class="alert error">❌ Hatalı email veya şifre!</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Giriş Yap | Makyaj Dükkanı</title>
    <link rel="stylesheet" href="CSS/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .login-container {
            max-width: 450px;
            margin: 80px auto;
            background: white;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            padding: 40px;
        }
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-header i {
            font-size: 50px;
            color: #d44c6f;
        }
        .login-header h2 {
            margin-top: 10px;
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
            transition: 0.2s;
        }
        .form-group input:focus {
            outline: none;
            border-color: #d44c6f;
            box-shadow: 0 0 0 3px rgba(212,76,111,0.1);
        }
        .login-btn {
            width: 100%;
            background: #1e1e1e;
            color: white;
            padding: 14px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }
        .login-btn:hover {
            background: #d44c6f;
        }
        .register-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }
        .register-link a {
            color: #d44c6f;
            text-decoration: none;
            font-weight: 600;
        }
        .alert {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert.warning {
            background: #fff3e0;
            color: #e67e22;
            border-left: 4px solid #e67e22;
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

<div class="login-container">
    <div class="login-header">
        <i class="fa-regular fa-circle-user"></i>
        <h2>Giriş Yap</h2>
        <p>Hesabına giriş yap ve alışverişe başla!</p>
    </div>
    
    <?= $mesaj ?>
    <?= $hata ?>
    
    <form method="POST">
        <div class="form-group">
            <input type="email" name="email" placeholder="E-posta adresin" required>
        </div>
        <div class="form-group">
            <input type="password" name="sifre" placeholder="Şifre" required>
        </div>
        <button type="submit" class="login-btn">Giriş Yap</button>
    </form>
    
    <div class="register-link">
        Hesabın yok mu? <a href="kayit.php">Hemen kaydol</a>
    </div>
</div>

<?php include 'inc/footer.php'; ?>
</body>
</html>