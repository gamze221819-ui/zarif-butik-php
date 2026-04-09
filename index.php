<?php 
// 1. GÜVENLİK KAPISI: Oturumu başlat
session_start();

// Kullanıcının "VIP kartı" (oturumu) yoksa, onu giriş sayfasına şutla!
if (!isset($_SESSION['kullanici'])) {
    header("Location: login.php");
    exit;
}

// 2. Çatıyı (Üst menüyü) sayfaya dahil ediyoruz
include 'header.php'; 
?>

<div class="container">
    <?php
    // Linkten gelen kategoriyi al (Eğer tıklanmadıysa boş bırak)
    $secilen_kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';

    // JSON dosyasını oku ve PHP dizisine çevir (Hata vermemesi için @ koyduk ve boşsa dizi döndürdük)
    $json_veri = @file_get_contents('veri/ilanlar.json');
    $ilanlar = $json_veri ? json_decode($json_veri, true) : [];
    $urun_bulundu = false;

    if (!empty($ilanlar)) {
        // İlanları tarihe göre tersten (en yeni en üstte) sıralayalım
        $ilanlar = array_reverse($ilanlar); 

        foreach ($ilanlar as $ilan) {
            // Eğer kategori seçilmemişse (Ana Sayfa) VEYA seçilen kategori ilanın kategorisine eşitse ürünü göster
            if ($secilen_kategori == '' || $secilen_kategori == $ilan['kategori']) {
                $urun_bulundu = true;
                echo '<div class="urun-karti">';
                echo '  <img src="' . htmlspecialchars($ilan['resim']) . '" alt="Ürün Resmi">';
                echo '  <div class="urun-bilgi">';
                echo '      <h3>' . htmlspecialchars($ilan['baslik']) . '</h3>';
                echo '      <p>' . htmlspecialchars($ilan['aciklama']) . '</p>';
                echo '      <div class="fiyat">' . htmlspecialchars($ilan['fiyat']) . ' ₺</div>';
                echo '      <small>Satıcı: ' . htmlspecialchars($ilan['satici']) . '</small>';
                echo '  </div>';
                echo '</div>';
            }
        }
    }

    // Seçilen kategoride hiç ürün yoksa bilgi ver
    if (!$urun_bulundu) {
        if ($secilen_kategori != '') {
            echo '<h3 style="color:#d4b5b0;">Bu kategoride henüz ürün bulunmuyor.</h3>';
        } else {
            echo '<h3 style="color:#d4b5b0;">Henüz vitrine ürün eklenmemiş.</h3>';
        }
    }
    ?>
</div>
<div style="text-align: center; padding: 40px 20px 20px 20px; color: #888; font-size: 15px; border-top: 1px solid #eaeaea; margin-top: 30px;">
        Bu web projesi <strong>Gamze Kılıç</strong> tarafından geliştirilmiştir.
    </div>
</body>
</html>