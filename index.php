<?php
require_once "ayarlar.php";

$tur = isset($_GET['tur']) ? $_GET['tur'] : '';
$where = "";
$params = [];

if ($tur !== '') {
    $where = "WHERE tur = ?";
    $params[] = $tur;
}

$sorgu = $db->prepare("SELECT * FROM ilanlar $where ORDER BY id DESC");
$sorgu->execute($params);
$ilanlar = $sorgu->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Emlak İlanları</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Emlak İlanları</h2>
        <a href="ekle.php" class="btn btn-primary">+ Yeni İlan Ekle</a>
    </div>

    <div class="mb-4 d-flex gap-2">
        <a href="index.php" class="btn btn-sm <?= $tur === '' ? 'btn-dark' : 'btn-outline-dark' ?>">Tümü</a>
        <a href="?tur=Satılık" class="btn btn-sm <?= $tur === 'Satılık' ? 'btn-dark' : 'btn-outline-dark' ?>">Satılık</a>
        <a href="?tur=Kiralık" class="btn btn-sm <?= $tur === 'Kiralık' ? 'btn-dark' : 'btn-outline-dark' ?>">Kiralık</a>
    </div>

    <div class="row g-3">
        <?php foreach ($ilanlar as $ilan): ?>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <?php if (!empty($ilan['resim']) && file_exists("uploads/" . $ilan['resim'])): ?>
                        <img src="uploads/<?= htmlspecialchars($ilan['resim']) ?>" class="card-img-top" style="height:200px; object-fit:cover;" alt="İlan resmi">
                    <?php else: ?>
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height:200px;">Resim Yok</div>
                    <?php endif; ?>
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge <?= $ilan['tur'] === 'Satılık' ? 'bg-danger' : 'bg-info text-dark' ?>"><?= htmlspecialchars($ilan['tur']) ?></span>
                            <small class="text-muted"><?= htmlspecialchars($ilan['sehir']) ?> • <?= htmlspecialchars($ilan['oda_sayisi']) ?></small>
                        </div>
                        <h5 class="card-title"><?= htmlspecialchars($ilan['baslik']) ?></h5>
                        <p class="card-text small text-muted"><?= htmlspecialchars($ilan['aciklama']) ?></p>
                        <div class="mt-auto d-flex justify-content-between align-items-center pt-2">
                            <strong class="text-success"><?= number_format($ilan['fiyat'], 0, ',', '.') ?> TL</strong>
                            <a href="sil.php?id=<?= (int)$ilan['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Bu ilan silinsin mi?')">Sil</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>