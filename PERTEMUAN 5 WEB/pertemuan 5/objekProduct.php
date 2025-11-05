<?php
require_once "product.php";
//objek product
$produk = new Product("Laptop", 15000000);
echo $produk->getNama();
echo "<br>";
echo $produk->getHarga();

