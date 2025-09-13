<?php
$jam_normal = 7;
$hari_kerja = 5;
$upah_per_jam = 50000;
$upah_lembur_per_jam = 20000;

// Hitung gaji normal
$gaji_normal = $jam_normal * $hari_kerja * $upah_per_jam;

// Ambil data lembur dari input
$lembur_input = trim($_POST['lembur']);
$lembur_array = explode(';', $lembur_input);

$total_jam_lembur = 0;
foreach ($lembur_array as $item) {
    list($hari, $jam) = explode(',', $item);
    $total_jam_lembur += intval($jam);
}

$gaji_lembur = $total_jam_lembur * $upah_lembur_per_jam;
$gaji_total = $gaji_normal + $gaji_lembur;

echo "<h2>Rincian Gaji Pekerja Kontraktor</h2>";
echo "Gaji normal (7 jam x 5 hari x Rp 50.000): Rp " . number_format($gaji_normal, 0, ',', '.') . "<br>";
echo "Total jam lembur: $total_jam_lembur jam<br>";
echo "Gaji lembur (Rp 20.000/jam): Rp " . number_format($gaji_lembur, 0, ',', '.') . "<br><br>";
echo "<b>Total gaji minggu ini: Rp " . number_format($gaji_total, 0, ',', '.') . "</b>";
?>