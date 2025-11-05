<?php 
class product {
    //deklarasi variabel
    private String $nama;
    private float $harga;

    function __construct(String $nama, float $harga) {
        $this->nama = $nama;
        $this->harga = $harga;
    }
    public function getNama(): String {
        return $this->nama;
    }

    public function getHarga(): int {
        return $this->harga;
    }
}
?>