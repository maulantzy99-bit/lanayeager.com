<?php
$nama = $_POST['nama'];
$harga = $_POST['harga'];
$cpu = $_POST['cpu'];
$ram = $_POST['ram'];
$storage = $_POST['storage'];
$baterai = $_POST['baterai'];

$w = [
    'harga' => 0.30,
    'cpu' => 0.25,
    'ram' => 0.15,
    'storage' => 0.10,
    'baterai' => 0.20
];

$max_cpu = max($cpu);
$max_ram = max($ram);
$max_storage = max($storage);
$max_baterai = max($baterai);
$min_harga = min($harga);

$nilai = [];

for ($i=0; $i<count($nama); $i++) {
    $nilai[$nama[$i]] =
        ($min_harga / $harga[$i]) * $w['harga'] +
        ($cpu[$i] / $max_cpu) * $w['cpu'] +
        ($ram[$i] / $max_ram) * $w['ram'] +
        ($storage[$i] / $max_storage) * $w['storage'] +
        ($baterai[$i] / $max_baterai) * $w['baterai'];
}

arsort($nilai);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hasil Perankingan</title>
</head>
<body>
<h3>Hasil Perhitungan Metode SAW</h3>

<table border="1" cellpadding="5">
<tr>
    <th>Ranking</th>
    <th>Nama Laptop</th>
    <th>Nilai Preferensi</th>
</tr>

<?php
$rank = 1;
foreach ($nilai as $key => $val) {
    echo "<tr>
        <td>$rank</td>
        <td>$key</td>
        <td>".round($val,4)."</td>
    </tr>";
    $rank++;
}
?>
</table>

</body>
</html>
