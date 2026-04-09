<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zarif Butik | İkinci El Tesettür Giyim</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="navbar">
        <h1>Zarif Butik</h1>
        <div class="menu">
            
            <a href="index.php">Ana Sayfa</a>
            <a href="index.php?kategori=Kıyafetler">Kıyafetler</a>
            <a href="index.php?kategori=Şallar">Şallar</a>
            <a href="index.php?kategori=Kolyeler">Kolyeler</a>
            <a href="index.php?kategori=Saatler">Saatler</a>
            <a href="index.php?kategori=Bileklikler">Bileklikler</a>
            
            <span class="ayirici">|</span>
            
            <span style="color:#fff; margin-right:15px; font-weight:bold;">
                Hoş geldin, <?php echo htmlspecialchars($_SESSION['kullanici']); ?>
            </span>
            
            <a href="ilan_ekle.php" style="background: #fff; color: #d4b5b0;">İlan Ver</a>
            <a href="cikis.php">Çıkış Yap</a>
        
        </div>
    </div>