<?php

class Pengunjung {
    public static $jumlah = 0;

    public function __construct() {
        self::$jumlah++;
    }

    // Method reset
    public static function reset() {
        self::$jumlah = 0;
    }
}

// Membuat 5 objek
$p1 = new Pengunjung();
$p2 = new Pengunjung();
$p3 = new Pengunjung();
$p4 = new Pengunjung();
$p5 = new Pengunjung();

// Sebelum reset
echo "Jumlah pengunjung sebelum reset: " . Pengunjung::$jumlah;
echo "<br>";

// Reset
Pengunjung::reset();

// Setelah reset
echo "Jumlah pengunjung setelah reset: " . Pengunjung::$jumlah;

?>