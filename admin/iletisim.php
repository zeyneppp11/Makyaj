<?php
session_start();
if(!isset($_SESSION['kullanici_id']) || $_SESSION['yetki'] != 'admin'){
    header("Location: ../giris.php");
    exit;
}
include '../inc/baglanti.php';

// Mesaj silme
if(isset($_GET['sil'])){
    $id = $_GET['sil'];
    $pdo->prepare("DELETE FROM iletisim_mesajlari WHERE id = ?")->execute([$id]);
    // Yönlendirme YOK - sadece sayfayı yenile
}

// Mesaj okundu işaretleme
if(isset($_GET['okundu'])){
    $id = $_GET['okundu'];
    $pdo->prepare("UPDATE iletisim_mesajlari SET durum = 'okundu' WHERE id = ?")->execute([$id]);
    // Yönlendirme YOK - sadece sayfayı yenile
}

// Mesajları çek
$mesajlar = $pdo->query("SELECT * FROM iletisim_mesajlari ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>İletişim Mesajları</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:Arial,sans-serif;background:#f5f5f7;}
        .sidebar{width:250px;background:#1e1e2a;color:#fff;position:fixed;height:100%;padding:20px;}
        .sidebar h3{margin-bottom:30px;}
        .sidebar a{display:block;color:#ccc;padding:10px;text-decoration:none;margin-bottom:5px;border-radius:8px;}
        .sidebar a:hover{background:#d44c6f;color:#fff;}
        .content{margin-left:260px;padding:30px;}
        h1{margin-bottom:20px;}
        .alert{background:#e8f8f0;color:#2e7d64;padding:12px;border-radius:10px;margin-bottom:20px;}
        table{width:100%;background:#fff;border-collapse:collapse;border-radius:16px;overflow:hidden;}
        th,td{padding:12px;text-align:left;border-bottom:1px solid #eee;}
        th{background:#f8f8f8;}
        .okunmadi{background:#fff9e6;}
        .badge-okundu{background:#e8f8f0;color:#2ecc71;padding:4px 10px;border-radius:20px;font-size:12px;}
        .badge-okunmadi{background:#ffeaa7;color:#e67e22;padding:4px 10px;border-radius:20px;font-size:12px;}
        .btn{padding:6px 12px;border-radius:8px;text-decoration:none;font-size:12px;display:inline-block;}
        .btn-blue{background:#3498db;color:#fff;}
        .btn-red{background:#e74c3c;color:#fff;}
    </style>
</head>
<body>

<div class="sidebar">
    <h3>💄 Makyaj Admin</h3>
    <a href="index.php">Dashboard</a>
    <a href="urunler.php">Ürünler</a>
    <a href="urun-ekle.php">Ürün Ekle</a>
    <a href="siparisler.php">Siparişler</a>
    <a href="iletisim.php" style="background:#d44c6f;">İletişim</a>
    <a href="kullanicilar.php">Kullanıcılar</a>
    <a href="../cikis.php">Çıkış</a>
</div>

<div class="content">
    <h1>📧 İletişim Mesajları</h1>
    
    <?php if(isset($_GET['sil'])): ?>
        <div class="alert">✅ Mesaj silindi!</div>
    <?php endif; ?>
    
    <?php if(isset($_GET['okundu'])): ?>
        <div class="alert">✅ Mesaj okundu olarak işaretlendi!</div>
    <?php endif; ?>
    
    <table>
        <thead>
            <tr><th>ID</th><th>Ad</th><th>E-posta</th><th>Konu</th><th>Mesaj</th><th>Tarih</th><th>Durum</th><th>İşlem</th></tr>
        </thead>
        <tbody>
            <?php if(count($mesajlar) == 0): ?>
                <tr><td colspan="8" style="text-align:center;padding:50px;">📭 Henüz mesaj yok</td></tr>
            <?php else: ?>
                <?php foreach($mesajlar as $m): ?>
                <tr class="<?= $m['durum'] == 'okundu' ? '' : 'okunmadi' ?>">
                    <td>#<?= $m['id'] ?></td>
                    <td><?= htmlspecialchars($m['ad']) ?></td>
                    <td><?= htmlspecialchars($m['email']) ?></td>
                    <td><?= htmlspecialchars($m['konu']) ?></td>
                    <td><?= htmlspecialchars(substr($m['mesaj'], 0, 50)) ?>...</td>
                    <td><?= date('d.m.Y H:i', strtotime($m['tarih'])) ?></td>
                    <td>
                        <?php if($m['durum'] == 'okundu'): ?>
                            <span class="badge-okundu">✓ Okundu</span>
                        <?php else: ?>
                            <span class="badge-okunmadi">📩 Okunmadı</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($m['durum'] != 'okundu'): ?>
                            <a href="?okundu=<?= $m['id'] ?>" class="btn btn-blue" onclick="return confirm('Okundu olarak işaretlensin mi?')">Okundu</a>
                        <?php endif; ?>
                        <a href="?sil=<?= $m['id'] ?>" class="btn btn-red" onclick="return confirm('Silmek istediğine emin misin?')">Sil</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>