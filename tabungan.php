<?php
$tabungan_awal = floatval($_POST['tabungan_awal']);
$bunga = floatval($_POST['bunga']);
$biaya_admin = floatval($_POST['biaya_admin']);
$bulan = intval($_POST['bulan']);

$saldo = $tabungan_awal;

echo "<h2>Hasil Perhitungan Tabungan</h2>";
echo "Tabungan awal: Rp " . number_format($tabungan_awal, 0, ',', '.') . "<br>";
echo "Bunga per bulan: $bunga%<br>";
echo "Biaya administrasi per bulan: Rp " . number_format($biaya_admin, 0, ',', '.') . "<br>";
echo "Jumlah bulan: $bulan<br><br>";

echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>Bulan</th><th>Saldo Awal</th><th>Bunga</th><th>Biaya Admin</th><th>Saldo Akhir</th></tr>";

for ($i = 1; $i <= $bulan; $i++) {
    $bunga_bulan = $saldo * ($bunga / 100);
    $saldo_akhir = $saldo + $bunga_bulan - $biaya_admin;

    echo "<tr>";
    echo "<td>$i</td>";
    echo "<td>Rp " . number_format($saldo, 0, ',', '.') . "</td>";
    echo "<td>Rp " . number_format($bunga_bulan, 0, ',', '.') . "</td>";
    echo "<td>Rp " . number_format($biaya_admin, 0, ',', '.') . "</td>";
    echo "<td>Rp " . number_format($saldo_akhir, 0, ',', '.') . "</td>";
    echo "</tr>";

    $saldo = $saldo_akhir;
}

echo "</table>";
?>