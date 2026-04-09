<?php
session_start();
session_destroy(); // Oturumu yok et
header("Location: login.php"); // Login sayfasına geri şutla
exit;
?>