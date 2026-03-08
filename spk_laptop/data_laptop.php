<!DOCTYPE html>
<html>
<head>
    <title>Input Data Laptop</title>
</head>
<body>
<h3>Input Data Laptop</h3>

<form action="proses.php" method="post">
<table border="1" cellpadding="5">
<tr>
    <th>Nama</th>
    <th>Harga</th>
    <th>CPU Score</th>
    <th>RAM (GB)</th>
    <th>Storage (GB)</th>
    <th>Baterai (Jam)</th>
</tr>

<?php
$laptops = ["ASUS", "Acer", "HP", "Lenovo", "MSI"];
for ($i=0; $i<count($laptops); $i++) {
    echo "<tr>
        <td><input type='text' name='nama[]' value='{$laptops[$i]}'></td>
        <td><input type='number' name='harga[]'></td>
        <td><input type='number' name='cpu[]'></td>
        <td><input type='number' name='ram[]'></td>
        <td><input type='number' name='storage[]'></td>
        <td><input type='number' name='baterai[]'></td>
    </tr>";
}
?>
</table>
<br>
<input type="submit" value="Proses SAW">
</form>

</body>
</html>
