<?php
// Modifikasi Tema: Klasifikasi Usia
$usia_pengguna = 15; // Ganti nilai ini untuk menguji kondisi lain

if ($usia_pengguna >= 18) {
    echo "Usia $usia_pengguna tahun: Kategori DEWASA.";
} elseif ($usia_pengguna >= 12) {
    echo "Usia $usia_pengguna tahun: Kategori REMAJA.";
} else {
    echo "Usia $usia_pengguna tahun: Kategori ANAK-ANAK.";
}
?>