<?php
session_start();
// Eğer zaten giriş yapmışsa direkt anasayfaya gönder
if(isset($_SESSION['kullanici'])){
    header("Location: index.php");
    exit;
}

$hata = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kullanici_adi = $_POST['kullanici_adi'];
    $sifre = $_POST['sifre'];

    $json_veri = @file_get_contents('veri/kullanicilar.json');
    $kullanicilar = $json_veri ? json_decode($json_veri, true) : [];
    
    $giris_basarili = false;
    foreach ($kullanicilar as $k) {
        if ($k['kullanici_adi'] == $kullanici_adi && $k['sifre'] == $sifre) {
            $giris_basarili = true;
            break;
        }
    }

    if ($giris_basarili) {
        $_SESSION['kullanici'] = $kullanici_adi;
        header("Location: index.php");
        exit;
    } else {
        $hata = "Kullanıcı adı veya şifre hatalı!";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Giriş Yap - Zarif Butik</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body style="background-color: #d4b5b0; display: flex; flex-direction: column; min-height: 100vh; margin: 0;">
    
    <div style="flex: 1;">
        <div class="form-kutu" style="margin-top: 100px;">
            <h3 style="color: #777; font-weight: normal; margin-top: 0; font-style: italic;">Butik sayfamıza hoşgeldiniz ✨</h3>
            <h2>Giriş Yap</h2>
            
            <?php if($hata != "") echo "<div class='hata-mesaji'>$hata</div>"; ?>
            
            <form method="POST">
                <input type="text" name="kullanici_adi" placeholder="Kullanıcı Adı" required>
                <input type="password" name="sifre" placeholder="Şifre" required>
                <button type="submit">Giriş Yap</button>
            </form>
            <p style="margin-top: 20px; font-size: 14px;">
                Hesabın yok mu? <a href="kayit.php" style="color: #d4b5b0; text-decoration: none; font-weight:bold;">Kayıt Ol</a>
            </p>
        </div>
    </div>

    <div style="text-align: center; padding: 20px; color: #fff; font-size: 15px; letter-spacing: 1px; background-color: rgba(0,0,0,0.05);">
        Bu web projesi <strong>Gamze Kılıç</strong> tarafından geliştirilmiştir.
    </div>

</body>
</html>