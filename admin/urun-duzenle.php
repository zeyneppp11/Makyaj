<?php 
session_start();
if(!isset($_SESSION['kullanici_id']) || $_SESSION['yetki'] != 'admin'){
    header("Location: ../giris.php");
    exit;
}
include '../inc/baglanti.php';

$id = $_GET['id'] ?? 0;
$urun = $pdo->prepare("SELECT * FROM urunler WHERE id = ?");
$urun->execute([$id]);
$urun = $urun->fetch();

if(!$urun){
    header("Location: urunler.php");
    exit;
}

$hata = '';
$basari = '';

if($_POST){
    $urun_adi = trim($_POST['urun_adi']);
    $kategori = $_POST['kategori'];
    $marka = $_POST['marka'] ?? '';
    $fiyat = $_POST['fiyat'];
    $stok = $_POST['stok'];
    $aciklama = trim($_POST['aciklama']);
    
    if(empty($urun_adi)){
        $hata = 'Ürün adı gerekli!';
    } elseif($fiyat <= 0){
        $hata = 'Geçerli bir fiyat girin!';
    } elseif($stok < 0){
        $hata = 'Geçerli bir stok adedi girin!';
    } else {
        $resim_adi = $urun['resim'];
        
        // Yeni resim yüklendiyse
        if($_FILES['resim']['name']){
            $izinli = ['jpg', 'jpeg', 'png', 'webp'];
            $uzanti = strtolower(pathinfo($_FILES['resim']['name'], PATHINFO_EXTENSION));
            
            if(!in_array($uzanti, $izinli)){
                $hata = 'Sadece JPG, PNG veya WEBP formatında resim yükleyebilirsiniz!';
            } else {
                // Eski resmi sil
                if($urun['resim'] && file_exists("../img/".$urun['resim'])){
                    unlink("../img/".$urun['resim']);
                }
                $resim_adi = time() . '_' . uniqid() . '.' . $uzanti;
                move_uploaded_file($_FILES['resim']['tmp_name'], "../img/".$resim_adi);
            }
        }
        
        if(!$hata){
            $sorgu = $pdo->prepare("UPDATE urunler SET urun_adi=?, kategori=?, marka=?, fiyat=?, stok=?, aciklama=?, resim=? WHERE id=?");
            $sonuc = $sorgu->execute([$urun_adi, $kategori, $marka, $fiyat, $stok, $aciklama, $resim_adi, $id]);
            
            if($sonuc){
                $basari = 'Ürün başarıyla güncellendi!';
                // Veriyi yeniden çek
                $urun = $pdo->prepare("SELECT * FROM urunler WHERE id = ?");
                $urun->execute([$id]);
                $urun = $urun->fetch();
            } else {
                $hata = 'Ürün güncellenirken bir hata oluştu!';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ürün Düzenle | Admin Panel</title>
    <link rel="stylesheet" href="../CSS/style.css">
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
            background: #f5f5f7;
        }
        .edit-container {
            max-width: 800px;
            margin: 50px auto;
            background: white;
            border-radius: 28px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        .edit-header {
            background: linear-gradient(135deg, #1e1e2a 0%, #2a2a3a 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .edit-header i {
            font-size: 48px;
            color: #d44c6f;
            margin-bottom: 10px;
        }
        .edit-body {
            padding: 40px;
        }
        .form-group {
            margin-bottom: 24px;
        }
        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid #e5e5e5;
            border-radius: 14px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none;
            border-color: #d44c6f;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .current-image {
            margin-top: 10px;
        }
        .current-image img {
            max-width: 120px;
            border-radius: 12px;
            border: 2px solid #eee;
        }
        .alert {
            padding: 14px 18px;
            border-radius: 14px;
            margin-bottom: 24px;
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
        .btn-submit {
            width: 100%;
            background: #d44c6f;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-submit:hover {
            background: #b83a5a;
        }
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        .back-link a {
            color: #666;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="edit-container">
    <div class="edit-header">
        <i class="fa-solid fa-pen-to-square"></i>
        <h1>Ürün Düzenle</h1>
        <p>ID: #<?= $urun['id'] ?> | <?= htmlspecialchars($urun['urun_adi']) ?></p>
    </div>
    
    <div class="edit-body">
        <?php if($basari): ?>
            <div class="alert success"><?= $basari ?></div>
        <?php endif; ?>
        
        <?php if($hata): ?>
            <div class="alert error"><?= $hata ?></div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Ürün Adı</label>
                <input type="text" name="urun_adi" value="<?= htmlspecialchars($urun['urun_adi']) ?>" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori" required>
                        <option value="Ruj" <?= $urun['kategori']=='Ruj'?'selected':'' ?>>Ruj</option>
                        <option value="Fondöten" <?= $urun['kategori']=='Fondöten'?'selected':'' ?>>Fondöten</option>
                        <option value="Göz Kalemi" <?= $urun['kategori']=='Göz Kalemi'?'selected':'' ?>>Göz Kalemi</option>
                        <option value="Maskara" <?= $urun['kategori']=='Maskara'?'selected':'' ?>>Maskara</option>
                        <option value="Allık" <?= $urun['kategori']=='Allık'?'selected':'' ?>>Allık</option>
                        <option value="Far" <?= $urun['kategori']=='Far'?'selected':'' ?>>Far</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Marka</label>
                    <input type="text" name="marka" value="<?= htmlspecialchars($urun['marka'] ?? '') ?>">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Fiyat (₺)</label>
                    <input type="number" step="0.01" name="fiyat" value="<?= $urun['fiyat'] ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Stok Adedi</label>
                    <input type="number" name="stok" value="<?= $urun['stok'] ?>" required>
                </div>
            </div>
            
            <div class="form-group">
                <label>Ürün Görseli</label>
                <?php if($urun['resim'] && file_exists("../img/".$urun['resim'])): ?>
                    <div class="current-image">
                        <img src="../img/<?= $urun['resim'] ?>" alt="Mevcut resim">
                        <p><small>📸 Mevcut resim. Yeni resim seçerseniz eski resim silinir.</small></p>
                    </div>
                <?php endif; ?>
                <input type="file" name="resim" accept="image/*">
            </div>
            
            <div class="form-group">
                <label>Açıklama</label>
                <textarea name="aciklama" rows="5"><?= htmlspecialchars($urun['aciklama'] ?? '') ?></textarea>
            </div>
            
            <button type="submit" class="btn-submit">
                <i class="fa-solid fa-save"></i> Değişiklikleri Kaydet
            </button>
        </form>
        
        <div class="back-link">
            <a href="urunler.php"><i class="fa-solid fa-arrow-left"></i> Ürün listesine dön</a>
        </div>
    </div>
</div>

</body>
</html>