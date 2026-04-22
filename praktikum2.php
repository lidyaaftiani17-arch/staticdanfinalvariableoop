<?php

class Matematika {

    public static function kali($a, $b) {
        return $a * $b;
    }

    public static function bagi($a, $b) {
        return $a / $b;
    }

    // Tambahan method
    public static function tambah($a, $b) {
        return $a + $b;
    }

    public static function kurang($a, $b) {
        return $a - $b;
    }

    // Luas persegi
    public static function luasPersegi($sisi) {
        return $sisi * $sisi;
    }
}

?>

<!-- Tampilan HTML -->
<!DOCTYPE html>
<html>
<head>
    <title>Matematika</title>
</head>
<body>

<h2>Perhitungan Matematika</h2>

<form method="post">
    Angka 1: <input type="number" name="a"><br><br>
    Angka 2: <input type="number" name="b"><br><br>
    Sisi Persegi: <input type="number" name="sisi"><br><br>
    <button type="submit">Hitung</button>
</form>

<?php
if ($_POST) {
    $a = $_POST['a'];
    $b = $_POST['b'];
    $sisi = $_POST['sisi'];

    echo "<h3>Hasil:</h3>";
    echo "Tambah: " . Matematika::tambah($a, $b) . "<br>";
    echo "Kurang: " . Matematika::kurang($a, $b) . "<br>";
    echo "Kali: " . Matematika::kali($a, $b) . "<br>";
    echo "Bagi: " . Matematika::bagi($a, $b) . "<br>";
    echo "Luas Persegi: " . Matematika::luasPersegi($sisi);
}
?>

</body>
</html>