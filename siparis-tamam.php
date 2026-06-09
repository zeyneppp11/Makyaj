<?php 
session_start();
include 'inc/baglanti.php';

// Kullanıcı giriş kontrolü
if(!isset($_SESSION['kullanici_id'])){
    header("Location: giris.php");
    exit;
}

// Son sipariş ID'sini al (en son eklenen sipariş)
$siparis_id = $pdo->prepare("SELECT id FROM siparisler WHERE kullanici_id = ? ORDER BY id DESC LIMIT 1");
$siparis_id->execute([$_SESSION['kullanici_id']]);
$son_siparis = $siparis_id->fetchColumn();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sipariş Tamamlandı | Makyaj Dükkanı</title>
    <link rel="stylesheet" href="CSS/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f5f7 0%, #fdf2f8 100%);
            min-height: 100vh;
        }
        .success-container {
            max-width: 600px;
            margin: 80px auto;
            background: white;
            border-radius: 28px;
            padding: 50px 40px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            animation: fadeIn 0.5s ease;
        }
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .success-icon {
            width: 100px;
            height: 100px;
            background: #e8f8f0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
        }
        .success-icon i {
            font-size: 55px;
            color: #2ecc71;
        }
        .success-container h1 {
            font-size: 32px;
            color: #1e1e1e;
            margin-bottom: 12px;
        }
        .order-number {
            background: #f5f5f7;
            display: inline-block;
            padding: 8px 20px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 600;
            color: #d44c6f;
            margin: 15px 0;
        }
        .success-container p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 10px;
        }
        .button-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        .btn-primary {
            background: #d44c6f;
            color: white;
            padding: 14px 28px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-primary:hover {
            background: #b83a5a;
            transform: translateY(-2px);
        }
        .btn-secondary {
            background: white;
            color: #d44c6f;
            padding: 14px 28px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            border: 2px solid #d44c6f;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-secondary:hover {
            background: #d44c6f;
            color: white;
            transform: translateY(-2px);
        }
        .delivery-info {
            background: #fdf2f8;
            border-radius: 16px;
            padding: 20px;
            margin-top: 30px;
            text-align: left;
        }
        .delivery-info h4 {
            color: #d44c6f;
            margin-bottom: 12px;
        }
        .delivery-info p {
            font-size: 14px;
            margin-bottom: 8px;
        }
        @media (max-width: 768px) {
            .success-container {
                margin: 40px 20px;
                padding: 30px 20px;
            }
            .button-group {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<?php include 'inc/header.php'; ?>

<div class="success-container">
    <div class="success-icon">
        <i class="fa-regular fa-circle-check"></i>
    </div>
    
    <h1>Siparişiniz Alındı! 🎉</h1>
    
    <?php if($son_siparis): ?>
        <div class="order-number">
            📦 Sipariş No: #<?= $son_siparis ?>
        </div>
    <?php endif; ?>
    
    <p>Siparişiniz başarıyla oluşturuldu.</p>
    <p>En kısa sürede kargoya verilecektir.</p>
    
    <div class="delivery-info">
        <h4><i class="fa-regular fa-clock"></i> Tahmini Teslimat Süresi</h4>
        <p>📅 Siparişiniz 1-3 iş günü içerisinde kargolanacaktır.</p>
        <p>🚚 Teslimat süresi: 2-4 iş günü</p>
        <p>📞 Müşteri hizmetleri: 0212 555 1234</p>
    </div>
    
    <div class="button-group">
        <a href="index.php" class="btn-primary">
            <i class="fa-solid fa-house"></i> Ana Sayfaya Dön
        </a>
        <a href="profil.php" class="btn-secondary">
            <i class="fa-solid fa-truck"></i> Siparişlerim
        </a>
        <a href="urunler.php" class="btn-secondary">
            <i class="fa-solid fa-bag-shopping"></i> Alışverişe Devam Et
        </a>
    </div>
</div>

<?php include 'inc/footer.php'; ?>
</body>
</html>