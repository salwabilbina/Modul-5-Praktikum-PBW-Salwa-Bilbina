<?php
// Modifikasi Tema: Paket Menu Kafe
$kode_paket = "B";

switch ($kode_paket) {
    case "A":
        echo "Paket A: Nasi Goreng + Es Teh Manis.";
        break;
    case "B":
        echo "Paket B: Mie Goreng Spesial + Juice Alpukat.";
        break;
    case "C":
        echo "Paket C: Ayam Bakar Madu + Lemondade.";
        break;
    default:
        echo "Paket Menu tidak tersedia. Silakan pilih paket A, B, atau C.";
}
?>