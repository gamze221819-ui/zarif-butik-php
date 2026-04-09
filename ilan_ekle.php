<?php
session_start();
// Kullanıcı giriş yapmamışsa login'e atıyoruz
if (!isset($_SESSION['kullanici'])) {
    header("Location: login.php");
    exit;
}

include 'header.php';
$mesaj = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $baslik = $_POST['baslik'];
    $kategori = $_POST['kategori'];
    $fiyat = $_POST['fiyat'];
    $aciklama = $_POST['aciklama'];
    $satici = $_SESSION['kullanici']; // İlanı veren kişinin adı
    $tarih = date("d.m.Y");

    // RESİM YÜKLEME İŞLEMİ (SİHİRLİ KISIM)
    $hedef_klasor = "img/";
    // Aynı isimde resim yüklenirse eskisi silinmesin diye resim adının başına saati (time) ekliyoruz
    $resim_adi = time() . "_" . basename($_FILES["resim"]["name"]);
    $hedef_dosya = $hedef_klasor . $resim_adi;

    // Resmi geçici hafızadan alıp 'img' klasörüne taşıyoruz
    if (move_uploaded_file($_FILES["resim"]["tmp_name"], $hedef_dosya)) {
        
        // Mevcut ilanları oku
        $json_veri = @file_get_contents('veri/ilanlar.json');
        $ilanlar = $json_veri ? json_decode($json_veri, true) : [];

        // Yeni ilanı diziye ekle
        $yeni_ilan = [
            "id" => time(),
            "satici" => $satici,
            "baslik" => $baslik,
            "aciklama" => $aciklama,
            "fiyat" => $fiyat,
            "kategori" => $kategori,
            "resim" => $hedef_dosya,
            "tarih" => $tarih
        ];

        $ilanlar[] = $yeni_ilan;
        
        // JSON dosyasını Türkçe karakterleri bozmadan kaydet
        file_put_contents('veri/ilanlar.json', json_encode($ilanlar, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        
        $mesaj = "<div style='color: #27ae60; font-weight:bold; margin-bottom:15px;'>🎉 İlanın başarıyla vitrine eklendi!</div>";
    } else {
        $mesaj = "<div class='hata-mesaji'>Resim yüklenemedi. Lütfen 'img' klasörünün var olduğundan emin ol.</div>";
    }
}
?>

<div class="form-kutu" style="width: 450px; margin-top: 40px;">
    <h2>Yeni İlan Ver</h2>
    <?php echo $mesaj; ?>
    
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="baslik" placeholder="İlan Başlığı (Örn: Siyah İpek Şal)" required>
        
        <select name="kategori" required>
            <option value="">Kategori Seçin...</option>
            <option value="Kıyafetler">Kıyafetler</option>
            <option value="Şallar">Şallar</option>
            <option value="Kolyeler">Kolyeler</option>
            <option value="Saatler">Saatler</option>
            <option value="Bileklikler">Bileklikler</option>
        </select>

        <input type="number" name="fiyat" placeholder="Fiyat (₺)" required>
        
        <input type="text" name="aciklama" placeholder="Ürün Açıklaması (Örn: Sadece 1 kez kullanıldı)" required>
        
        <div style="text-align: left; margin: 10px 5%; font-size: 14px; color: #777;">Ürün Fotoğrafı:</div>
        <input type="file" name="resim" accept="image/*" required>
        
        <button type="submit" style="margin-top: 20px;">İlanı Yayınla</button>
    </form>
</div>
<div style="text-align: center; padding: 40px 20px 20px 20px; color: #888; font-size: 15px; border-top: 1px solid #eaeaea; margin-top: 30px;">
        Bu web projesi <strong>Gamze Kılıç</strong> tarafından geliştirilmiştir.
    </div>
</body>
</html>