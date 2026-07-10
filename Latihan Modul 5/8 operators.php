<?php
// Modifikasi Tema: Kelulusan Mata Kuliah
$nilai_ujian = 80; 
$kehadiran_persen = 85; 

// Kondisi: Nilai ujian minimal 75 DAN kehadiran minimal 80%
if ($nilai_ujian >= 75 && $kehadiran_persen >= 80) {
    echo "Selamat! Anda dinyatakan LULUS mata kuliah ini.";
} else {
    echo "Mohon maaf, Anda dinyatakan TIDAK LULUS.";
}
?>