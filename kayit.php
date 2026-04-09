<?php
session_start();
$hata = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kullanici_adi = $_POST['kullanici_adi'];
    $sifre = $_POST['sifre'];

    // Mevcut kullanıcıları çek
    $json_veri = file_get_contents('veri/kullanicilar.json');
    $kullanicilar = json_decode($json_veri, true);

    // Kullanıcı adı daha önce alınmış mı kontrol et
    $isim_alinmis_mi = false;
    foreach ($kullanicilar as $k) {
        if ($k['kullanici_adi'] == $kullanici_adi) {
            $isim_alinmis_mi = true;
            break;
        }
    }

    if ($isim_alinmis_mi) {
        $hata = "Bu kullanıcı adı zaten alınmış!";
    } else {
        // Yeni kullanıcıyı diziye ekle ve JSON'a kaydet
        $yeni_kullanici = array(
            "kullanici_adi" => $kullanici_adi,
            "sifre" => $sifre
        );
        $kullanicilar[] = $yeni_kullanici;
        file_put_contents('veri/kullanicilar.json', json_encode($kullanicilar, JSON_PRETTY_PRINT));
        
        // Kayıt başarılıysa direkt giriş yaptır ve anasayfaya at
        $_SESSION['kullanici'] = $kullanici_adi;
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kayıt Ol - Zarif Butik</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body style="background-color: #d4b5b0;"> <div class="form-kutu">
        <h2>Aramıza Katıl</h2>
        <?php if($hata != "") echo "<div class='hata-mesaji'>$hata</div>"; ?>
        
        <form method="POST">
            <input type="text" name="kullanici_adi" placeholder="Kullanıcı Adı" required>
            <input type="password" name="sifre" placeholder="Şifre" required>
            <button type="submit">Kayıt Ol</button>
        </form>
        <p style="margin-top: 20px; font-size: 14px;">
            Zaten hesabın var mı? <a href="login.php" style="color: #d4b5b0; text-decoration: none; font-weight:bold;">Giriş Yap</a>
        </p>
    </div>
</body>
</html>