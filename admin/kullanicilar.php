<?php 
session_start();
if(!isset($_SESSION['kullanici_id']) || $_SESSION['yetki'] != 'admin'){
    header("Location: ../giris.php");
    exit;
}
include '../inc/baglanti.php';

// Kullanıcı silme
if(isset($_GET['sil']) && is_numeric($_GET['sil'])){
    $id = $_GET['sil'];
    
    // Önce kullanıcının sepetini temizle
    $pdo->prepare("DELETE FROM sepet WHERE kullanici_id = ?")->execute([$id]);
    
    // Kullanıcıyı sil
    $sorgu = $pdo->prepare("DELETE FROM kullanicilar WHERE id = ?");
    $sorgu->execute([$id]);
    
    header("Location: kullanicilar.php?silindi=1");
    exit;
}

// Kullanıcı yetkisini değiştirme (admin yap / kaldır)
if(isset($_GET['yetki'])){
    $id = $_GET['yetki'];
    $yeni_yetki = $_GET['tip'] ?? 'kullanici';
    
    $pdo->prepare("UPDATE kullanicilar SET yetki = ? WHERE id = ?")->execute([$yeni_yetki, $id]);
    header("Location: kullanicilar.php");
    exit;
}

// Tüm kullanıcıları çek (adminler dahil)
$kullanicilar = $pdo->query("SELECT * FROM kullanicilar ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kullanıcı Yönetimi | Admin Panel</title>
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
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }
        .admin-sidebar {
            width: 260px;
            background: #1e1e2a;
            color: white;
            padding: 30px 20px;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        .admin-sidebar h3 {
            margin-bottom: 30px;
            font-size: 20px;
        }
        .admin-sidebar a {
            display: block;
            color: #ccc;
            padding: 12px;
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 8px;
            transition: 0.2s;
        }
        .admin-sidebar a:hover, .admin-sidebar a.active {
            background: #d44c6f;
            color: white;
        }
        .admin-sidebar a i {
            margin-right: 10px;
            width: 20px;
        }
        .admin-content {
            flex: 1;
            margin-left: 260px;
            padding: 30px;
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .page-header h1 {
            font-size: 28px;
        }
        .alert {
            background: #e8f8f0;
            color: #2e7d64;
            padding: 12px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        .user-table {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            width: 100%;
            border-collapse: collapse;
        }
        .user-table th {
            background: #f8f8f8;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            border-bottom: 1px solid #eee;
        }
        .user-table td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
        }
        .user-table tr:hover {
            background: #fafafa;
        }
        .admin-badge {
            display: inline-block;
            background: #d44c6f;
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }
        .user-badge {
            display: inline-block;
            background: #3498db;
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        .btn-make-admin, .btn-remove-admin, .btn-delete {
            padding: 6px 12px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .btn-make-admin {
            background: #f39c12;
            color: white;
        }
        .btn-make-admin:hover {
            background: #e67e22;
        }
        .btn-remove-admin {
            background: #e74c3c;
            color: white;
        }
        .btn-remove-admin:hover {
            background: #c0392b;
        }
        .btn-delete {
            background: #7f8c8d;
            color: white;
        }
        .btn-delete:hover {
            background: #6c7a7a;
        }
        .empty-row td {
            text-align: center;
            padding: 50px;
            color: #999;
        }
    </style>
</head>
<body>

<div class="admin-wrapper">
    <div class="admin-sidebar">
        <h3>💄 Makyaj Admin</h3>
        <a href="index.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
        <a href="urunler.php"><i class="fa-solid fa-box"></i> Ürünler</a>
        <a href="urun-ekle.php"><i class="fa-solid fa-plus"></i> Ürün Ekle</a>
        <a href="siparisler.php"><i class="fa-solid fa-truck"></i> Siparişler</a>
        <a href="iletisim.php"><i class="fa-solid fa-envelope"></i> İletişim</a>
        <a href="kullanicilar.php" class="active"><i class="fa-solid fa-users"></i> Kullanıcılar</a>
        <a href="../cikis.php"><i class="fa-solid fa-sign-out-alt"></i> Çıkış</a>
    </div>
    
    <div class="admin-content">
        <div class="page-header">
            <h1><i class="fa-solid fa-users"></i> Kullanıcı Yönetimi</h1>
            <span><?= count($kullanicilar) ?> kayıtlı kullanıcı</span>
        </div>
        
        <?php if(isset($_GET['silindi'])): ?>
            <div class="alert">✅ Kullanıcı başarıyla silindi!</div>
        <?php endif; ?>
        
        <table class="user-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Ad Soyad</th>
                    <th>E-posta</th>
                    <th>Kayıt Tarihi</th>
                    <th>Yetki</th>
                    <th>İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($kullanicilar) == 0): ?>
                    <tr class="empty-row">
                        <td colspan="6">👥 Henüz hiç kullanıcı kaydı yok.</span></td>
                    </tr>
                <?php else: ?>
                    <?php foreach($kullanicilar as $kullanici): ?>
                        <tr>
                            <td>#<?= $kullanici['id'] ?></span></td>
                            <td><strong><?= htmlspecialchars($kullanici['ad_soyad']) ?></strong></td>
                            <td><?= htmlspecialchars($kullanici['email']) ?></span></td>
                            <td><?= date('d.m.Y H:i', strtotime($kullanici['kayit_tarihi'])) ?></td>
                            <td>
                                <?php if($kullanici['yetki'] == 'admin'): ?>
                                    <span class="admin-badge">👑 Admin</span>
                                <?php else: ?>
                                    <span class="user-badge">👤 Kullanıcı</span>
                                <?php endif; ?>
                              </span>
                            <td>
                                <div class="action-buttons">
                                    <?php if($kullanici['yetki'] == 'admin'): ?>
                                        <?php if($kullanici['id'] != $_SESSION['kullanici_id']): ?>
                                            <a href="?yetki=<?= $kullanici['id'] ?>&tip=kullanici" class="btn-remove-admin" onclick="return confirm('Bu kullanıcının admin yetkisini kaldırmak istediğine emin misin?')">
                                                <i class="fa-solid fa-user-minus"></i> Admin'den Çıkar
                                            </a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <a href="?yetki=<?= $kullanici['id'] ?>&tip=admin" class="btn-make-admin" onclick="return confirm('Bu kullanıcıyı admin yapmak istediğine emin misin?')">
                                            <i class="fa-solid fa-user-plus"></i> Admin Yap
                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php if($kullanici['id'] != $_SESSION['kullanici_id']): ?>
                                        <a href="?sil=<?= $kullanici['id'] ?>" class="btn-delete" onclick="return confirm('<?= htmlspecialchars($kullanici['ad_soyad']) ?> kullanıcısını silmek istediğine emin misin? Bu işlem geri alınamaz!')">
                                            <i class="fa-solid fa-trash"></i> Sil
                                        </a>
                                    <?php endif; ?>
                                </div>
                              </span>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>