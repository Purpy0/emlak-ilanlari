<?php
require_once "ayarlar.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
    $bul = $db->prepare("SELECT resim FROM ilanlar WHERE id = ?");
    $bul->execute([$id]);
    $ilan = $bul->fetch(PDO::FETCH_ASSOC);

    if ($ilan && !empty($ilan['resim']) && file_exists("uploads/" . $ilan['resim'])) {
        unlink("uploads/" . $ilan['resim']);
    }

    $sil = $db->prepare("DELETE FROM ilanlar WHERE id = ?");
    $sil->execute([$id]);
}
header("Location: index.php");
exit;