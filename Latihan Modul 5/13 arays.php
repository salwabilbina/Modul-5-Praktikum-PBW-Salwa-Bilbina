<?php
// Modifikasi Tema: Indexed Array Daftar Mata Kuliah
$matakuliah_pilihan = [
    "Pemrograman Web",
    "Sistem Manajemen Basis Data",
    "Keamanan Jaringan Komputer",
    "Interaksi Manusia dan Komputer"
];

echo "<h4>Daftar Mata Kuliah Semester Ini:</h4>";
echo "<ol>"; // Nomor akan dibuat otomatis oleh HTML
foreach ($matakuliah_pilihan as $matkul) {
    echo "<li>Mata Kuliah " . $matkul . "</li>";
}
echo "</ol>";
?>