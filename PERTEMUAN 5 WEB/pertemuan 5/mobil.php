<?php
class mobil { //deklarasi variabel
    var String $nama;
    var ?String $merk = null;
    var int $tahun;

    public function __construct(String $nama, String $merk, int $tahun)
    {
        $this->nama = $nama;
        $this->merk = $merk;
        $this->tahun = $tahun;
    }

    function infoMobil()
    {
        return "Nama Mobil : $this->nama, Merk : $this->merk, Tahun : $this->tahun";
    }

    function tambahkecepatan()
    {
        echo "kecepatan bertambah";

    }
}