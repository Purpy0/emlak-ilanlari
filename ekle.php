<?php
require_once "ayarlar.php";

$mesaj = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $baslik = trim($_POST['baslik']);
    $tur = $_POST['tur'];
    $oda = trim($_POST['oda_sayisi']);
    $sehir = trim($_POST['sehir']);
    $fiyat = (int)$_POST['fiyat'];
    $aciklama = trim($_POST['aciklama']);
    $resimAdi = "";

    if (!empty($_FILES['resim']['name'])) {
        $uzanti = strtolower(pathinfo($_FILES['resim']['name'], PATHINFO_EXTENSION));
        $izinli = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($uzanti, $izinli)) {
            if (!is_dir("uploads")) {
                mkdir("uploads", 0755, true);
            }
            $resimAdi = uniqid("ilan_") . "." . $uzanti;
            move_uploaded_file($_FILES['resim']['tmp_name'], "uploads/" . $resimAdi);
        } else {
            $mesaj = "Sadece jpg, jpeg, png veya webp yükleyebilirsiniz.";
        }
    }

    if ($mesaj === "") {
        $ekle = $db->prepare("INSERT INTO ilanlar (baslik, tur, oda_sayisi, sehir, fiyat, resim, aciklama) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $ekle->execute([$baslik, $tur, $oda, $sehir, $fiyat, $resimAdi, $aciklama]);
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>İlan Ekle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4" style="max-width: 650px;">
    <h3 class="mb-3">Yeni Emlak İlanı</h3>

    <?php if ($mesaj !== ""): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($mesaj) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label class="form-label">İlan Başlığı</label>
            <input type="text" name="baslik" class="form-control" required>
        </div>
        <div class="row g-2 mb-3">
            <div class="col-md-4">
                <label class="form-label">Tür</label>
                <select name="tur" class="form-select" required>
                    <option value="Satılık">Satılık</option>
                    <option value="Kiralık">Kiralık</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Oda Sayısı</label>
                <input type="text" name="oda_sayisi" class="form-control" placeholder="3+1" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Şehir</label>
                <input type="text" name="sehir" class="form-control" required>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Fiyat (TL)</label>
            <input type="number" name="fiyat" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Açıklama</label>
            <textarea name="aciklama" rows="3" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">İlan Resmi</label>
            <input type="file" name="resim" class="form-control" accept=".jpg,.jpeg,.png,.webp">
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Kaydet</button>
            <a href="index.php" class="btn btn-secondary">Vazgeç</a>
        </div>
    </form>
</div>
</body>
</html>