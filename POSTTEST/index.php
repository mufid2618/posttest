<?php
// Cek apakah cookie ada
if (isset($_COOKIE['admin'])) {
    echo "<h1>Selamat datang, Admin!</h1>";
    echo "<a href='logout.php'>Logout</a>";
} else {
    echo "<h3>Cookie sudah habis, silakan login ulang.</h3>";
    echo "<a href='cookie.php'>Login lagi</a>";
}
?>
