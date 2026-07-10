<?php
// Modifikasi Tema: Fungsi Selamat Datang Lab
function sambutan_lab($nama_praktikan, $nomor_komputer) {
    echo "Selamat Datang di Lab IT, <strong>$nama_praktikan</strong>! Anda terdaftar pada PC nomor: $nomor_komputer.";
}

// Menjalankan fungsi
sambutan_lab("Salwa Bilbina", "04");
?>