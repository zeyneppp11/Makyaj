<?php
session_start();
include 'inc/baglanti.php';

if(!isset($_SESSION['kullanici_id'])){
    header("Location: giris.php");
    exit;
}

$kullanici_id = $_SESSION['kullanici_id'];
$mesaj = '';
$hata = '';

// Kullanıcı bilgilerini çek
$sorgu = $pdo->prepare("SELECT * FROM kullanicilar WHERE id = ?");
$sorgu->execute([$kullanici_id]);
$kullanici = $sorgu->fetch();

// Profil güncelleme
if(isset($_POST['guncelle'])){
    $ad_soyad = trim($_POST['ad_soyad']);
    $email = trim($_POST['email']);
    $yeni_sifre = trim($_POST['yeni_sifre']);
    
    if(empty($ad_soyad)){
        $hata = 'Ad soyad boş olamaz!';
    } elseif(empty($email)){
        $hata = 'E-posta boş olamaz!';
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $hata = 'Geçerli bir e-posta adresi girin!';
    } else {
        if(!empty($yeni_sifre)){
            // Şifre değişecek
            if(strlen($yeni_sifre) < 4){
                $hata = 'Şifre en az 4 karakter olmalı!';
            } else {
                $sifre_md5 = md5($yeni_sifre);
                $guncelle = $pdo->prepare("UPDATE kullanicilar SET ad_soyad = ?, email = ?, sifre = ? WHERE id = ?");
                $sonuc = $guncelle->execute([$ad_soyad, $email, $sifre_md5, $kullanici_id]);
                if($sonuc){
                    $_SESSION['kullanici_ad'] = $ad_soyad;
                    $mesaj = '<div class="alert success">✅ Profil başarıyla güncellendi!</div>';
                    // Güncel bilgileri tekrar çek
                    $sorgu = $pdo->prepare("SELECT * FROM kullanicilar WHERE id = ?");
                    $sorgu->execute([$kullanici_id]);
                    $kullanici = $sorgu->fetch();
                } else {
                    $hata = 'Güncelleme sırasında bir hata oluştu!';
                }
            }
        } else {
            // Şifre değişmeyecek
            $guncelle = $pdo->prepare("UPDATE kullanicilar SET ad_soyad = ?, email = ? WHERE id = ?");
            $sonuc = $guncelle->execute([$ad_soyad, $email, $kullanici_id]);
            if($sonuc){
                $_SESSION['kullanici_ad'] = $ad_soyad;
                $mesaj = '<div class="alert success">✅ Profil başarıyla güncellendi!</div>';
                // Güncel bilgileri tekrar çek
                $sorgu = $pdo->prepare("SELECT * FROM kullanicilar WHERE id = ?");
                $sorgu->execute([$kullanici_id]);
                $kullanici = $sorgu->fetch();
            } else {
                $hata = 'Güncelleme sırasında bir hata oluştu!';
            }
        }
    }
}

// Sipariş geçmişini çek
$siparisler = $pdo->prepare("SELECT * FROM siparisler WHERE kullanici_id = ? ORDER BY id DESC");
$siparisler->execute([$kullanici_id]);
$siparis_liste = $siparisler->fetchAll();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Profilim | Makyaj Dükkanı</title>
    <link rel="stylesheet" href="CSS/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .profile-container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 0 20px;
        }
        .profile-grid {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 30px;
        }
        .profile-sidebar {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            text-align: center;
        }
        .profile-avatar {
            width: 100px;
            height: 100px;
            background: #d44c6f;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        .profile-avatar i {
            font-size: 50px;
            color: white;
        }
        .profile-sidebar h3 {
            margin-bottom: 5px;
        }
        .profile-sidebar p {
            color: #666;
            margin-bottom: 20px;
        }
        .profile-menu {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 20px;
        }
        .profile-menu a {
            padding: 10px;
            background: #f5f5f7;
            border-radius: 10px;
            text-decoration: none;
            color: #333;
            transition: 0.2s;
        }
        .profile-menu a:hover, .profile-menu a.active {
            background: #d44c6f;
            color: white;
        }
        .profile-content {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .profile-content h2 {
            margin-bottom: 25px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-weight: 500;
            margin-bottom: 8px;
        }
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 14px;
        }
        .form-group input:focus {
            outline: none;
            border-color: #d44c6f;
        }
        .btn-save {
            background: #d44c6f;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            font-size: 16px;
        }
        .btn-save:hover {
            background: #b83a5a;
        }
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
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
        .orders-table {
            width: 100%;
            border-collapse: collapse;
        }
        .orders-table th, .orders-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        .orders-table th {
            background: #f8f8f8;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-hazirlaniyor {
            background: #ffeaa7;
            color: #e67e22;
        }
        .status-kargoda {
            background: #3498db;
            color: white;
        }
        .status-teslim {
            background: #2ecc71;
            color: white;
        }
        .status-iptal {
            background: #e74c3c;
            color: white;
        }
        .btn-cancel {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 12px;
            text-decoration: none;
            display: inline-block;
        }
        .btn-cancel:hover {
            background: #c0392b;
        }
        .btn-disabled {
            background: #ccc;
            color: #666;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            display: inline-block;
        }
        @media (max-width: 768px) {
            .profile-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<?php include 'inc/header.php'; ?>

<div class="profile-container">
    <?= $mesaj ?>
    <?php if($hata): ?>
        <div class="alert error">❌ <?= $hata ?></div>
    <?php endif; ?>
    
    <div class="profile-grid">
        <div class="profile-sidebar">
            <div class="profile-avatar">
                <i class="fa-regular fa-circle-user"></i>
            </div>
            <h3><?= htmlspecialchars($kullanici['ad_soyad']) ?></h3>
            <p><?= htmlspecialchars($kullanici['email']) ?></p>
            <div class="profile-menu">
                <a href="#" class="active" onclick="showTab('bilgiler')"><i class="fa-regular fa-user"></i> Bilgilerim</a>
                <a href="#" onclick="showTab('siparisler')"><i class="fa-solid fa-truck"></i> Siparişlerim</a>
                <a href="cikis.php"><i class="fa-solid fa-sign-out-alt"></i> Çıkış Yap</a>
            </div>
        </div>
        
        <div class="profile-content">
            <!-- Bilgilerim Tab -->
            <div id="bilgilerTab">
                <h2><i class="fa-regular fa-user"></i> Profil Bilgilerim</h2>
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Ad Soyad</label>
                        <input type="text" name="ad_soyad" value="<?= htmlspecialchars($kullanici['ad_soyad']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>E-posta Adresi</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($kullanici['email']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Yeni Şifre (değiştirmek istemiyorsan boş bırak)</label>
                        <input type="password" name="yeni_sifre" placeholder="Yeni şifreniz">
                        <small>En az 4 karakter</small>
                    </div>
                    <button type="submit" name="guncelle" class="btn-save">Bilgilerimi Güncelle</button>
                </form>
            </div>
            
            <!-- Siparişlerim Tab -->
            <div id="siparislerTab" style="display: none;">
                <h2><i class="fa-solid fa-truck"></i> Sipariş Geçmişim</h2>
                <?php if(count($siparis_liste) == 0): ?>
                    <p style="text-align: center; padding: 40px;">📦 Henüz hiç siparişiniz yok.</p>
                <?php else: ?>
                    <table class="orders-table">
                        <thead>
                            <tr>
                                <th>Sipariş No</th>
                                <th>Tarih</th>
                                <th>Tutar</th>
                                <th>Durum</th>
                                <th>İşlem</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($siparis_liste as $s): ?>
                            <tr>
                                <td>#<?= $s['id'] ?></td>
                                <td><?= date('d.m.Y H:i', strtotime($s['siparis_tarihi'])) ?></td>
                                <td><?= number_format($s['toplam_tutar'], 0, ',', '.') ?> ₺</span></td>
                                <td>
                                    <?php
                                    $durum_class = '';
                                    $durum_text = '';
                                    if($s['durum'] == 'hazırlanıyor'){
                                        $durum_class = 'status-hazirlaniyor';
                                        $durum_text = '⏳ Hazırlanıyor';
                                    } elseif($s['durum'] == 'kargoda'){
                                        $durum_class = 'status-kargoda';
                                        $durum_text = '🚚 Kargoda';
                                    } elseif($s['durum'] == 'teslim edildi'){
                                        $durum_class = 'status-teslim';
                                        $durum_text = '✅ Teslim Edildi';
                                    } elseif($s['durum'] == 'iptal edildi'){
                                        $durum_class = 'status-iptal';
                                        $durum_text = '❌ İptal Edildi';
                                    }
                                    ?>
                                    <span class="status-badge <?= $durum_class ?>"><?= $durum_text ?></span>
                                 </span>
                                <td>
                                    <?php if($s['durum'] == 'hazırlanıyor'): ?>
                                        <a href="?iptal=<?= $s['id'] ?>" class="btn-cancel" onclick="return confirm('Bu siparişi iptal etmek istediğine emin misin?')">
                                            <i class="fa-solid fa-ban"></i> İptal Et
                                        </a>
                                    <?php else: ?>
                                        <span class="btn-disabled">
                                            <i class="fa-solid fa-lock"></i> İptal Edilemez
                                        </span>
                                    <?php endif; ?>
                                 </span>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function showTab(tab) {
    if(tab == 'bilgiler') {
        document.getElementById('bilgilerTab').style.display = 'block';
        document.getElementById('siparislerTab').style.display = 'none';
    } else {
        document.getElementById('bilgilerTab').style.display = 'none';
        document.getElementById('siparislerTab').style.display = 'block';
    }
}
</script>

<?php include 'inc/footer.php'; ?>
</body>
</html>