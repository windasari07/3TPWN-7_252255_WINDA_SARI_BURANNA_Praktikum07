<?php
// cek.php - alat bantu diagnosa login. HAPUS setelah selesai dipakai.
ini_set("display_errors", 1);
error_reporting(E_ALL);

echo "cek.php berjalan<br>";

require __DIR__ . "/koneksi.php";
echo "koneksi OK<br>";

$r = mysqli_query($koneksi, "SELECT username, sandi, LENGTH(sandi) AS panjang FROM pengguna");
echo "jumlah baris: ", mysqli_num_rows($r), "<br>";

while ($b = mysqli_fetch_assoc($r)) {
    echo htmlspecialchars($b["username"]),
         " | panjang sandi: ", $b["panjang"],
         " | cocok dengan 123: ", var_export(password_verify("123", $b["sandi"]), true),
         "<br>";
}
