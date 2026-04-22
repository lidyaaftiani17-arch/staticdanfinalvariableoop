<?php

class Produk {
    public static $jumlahProduk = 0;

    public $nama;
    public $harga;

    public function __construct($nama, $harga) {
        $this->nama = $nama;
        $this->harga = $harga;
    }

    public function tambahProduk() {
        self::$jumlahProduk++;
    }
}

class Transaksi {
    final public function prosesTransaksi() {
        echo "<br>Transaksi diproses...";
    }
}

// Membuat minimal 3 produk
$p1 = new Produk("Laptop", 7000000);
$p2 = new Produk("Mouse", 150000);
$p3 = new Produk("Keyboard", 300000);

// Tambah produk
$p1->tambahProduk();
$p2->tambahProduk();
$p3->tambahProduk();

// Tampilkan produk
echo "<h3>Daftar Produk:</h3>";
echo "1. {$p1->nama} - Rp {$p1->harga} <br>";
echo "2. {$p2->nama} - Rp {$p2->harga} <br>";
echo "3. {$p3->nama} - Rp {$p3->harga} <br>";

// Total produk
echo "<br>Total Produk: " . Produk::$jumlahProduk;

// Simulasi transaksi
$trx = new Transaksi();
$trx->prosesTransaksi();

?>