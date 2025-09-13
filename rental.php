<?php
$hari = intval($_POST['hari']);

$biaya_sewa_perhari = 300000;
$biaya_supir_perhari = 150000;
$biaya_asuransi_per_sewa = 50000;

$total_sewa = $biaya_sewa_perhari * $hari;
$total_supir = $biaya_supir_perhari * $hari;
$total_asuransi = $biaya_asuransi_per_sewa;

$total_biaya = $total_sewa + $total_supir + $total_asuransi;

echo "<h2>Rincian Biaya Rental Mobil</h2>";
echo "Jumlah hari sewa: $hari hari<br>";
echo "Biaya sewa mobil (Rp 300.000/hari): Rp " . number_format($total_sewa, 0, ',', '.') . "<br>";
echo "Biaya supir (Rp 150.000/hari): Rp " . number_format($total_supir, 0, ',', '.') . "<br>";
echo "Biaya asuransi (per sewa): Rp " . number_format($total_asuransi, 0, ',', '.') . "<br><br>";

echo "<b>Total biaya sewa: Rp " . number_format($total_biaya, 0, ',', '.') . "</b>";
?>