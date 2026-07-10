<?php
// Modifikasi Tema: Indexed Array Platform Fintech
$dompet_digital = ["DANA", "OVO", "GoPay", "LinkAja", "SeaBank"];

echo "<h3>Metode Pembayaran Digital yang Didukung:</h3>";
echo "<ul>";
foreach ($dompet_digital as $platform) {
    echo "<li>Aplikasi " . $platform . "</li>";
}
echo "</ul>";
?>