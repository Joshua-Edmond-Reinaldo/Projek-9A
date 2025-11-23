<!DOCTYPE html>
<html>
<head>
    <title>Test Penyisipan PHP Pada HTML</title>
</head>
<body>
Kapal Asing, Silakan identifikasikan diri Anda! <br>
<?php
// Berikut ini adalah inisiasi beberapa variabel
$namad = "Bejo";
$namat = "Noto";
$namab = "Negoro";
?>
<b>Ini adalah kapal Federasi Planet USS Enterprise.<br></b>
<?php
    print("Saya $namad, $namat, $namab, kapten kapal.</b>");
    echo $namad, $namat, $namab;
    echo "<br>";
    echo "saya", $namad, $namat, $namab;
?>
</body>
</html>
<!--
Ketika saya mencoba membuka file ini di browser yang menjalankan PHP, yang menyebabkan error paling jelas adalah baris:

    print $namad, $namat, $namab;

Masalahnya: fungsi print di PHP tidak menerima beberapa argumen yang dipisah dengan koma — tulisan seperti di atas akan menimbulkan parse error. Untuk memperbaikinya ada dua pilihan sederhana:
- Gunakan echo yang bisa menerima beberapa argumen, misal:
    echo $namad, $namat, $namab;
- Atau gabungkan semua string menjadi satu sebelum dicetak, misal:
    print $namad . $namat . $namab;

Solusi:
1) Ganti "print $namad, $namat, $namab;" menjadi "echo $namad, $namat, $namab;" atau "print $namad . $namat . $namab;".
2) Perbaiki tag HTML (hapus atau sesuaikan penutup <b> jika perlu).
3) Jalankan lewat server lokal yang memiliki PHP.