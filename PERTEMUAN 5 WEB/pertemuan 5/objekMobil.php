<?php 
    require_once "mobil.php";

    //objek
    $mobilSatu = new  Mobil("Brio", "Honda", 2020);
    $mobilDua = new  Mobil("Civic", "Toyota", 2010);
    //menampilkan data mobil
    echo "Nama : $mobilSatu->nama <br>";
    echo "Merk : $mobilSatu->merk <br>";
    echo "Tahun : $mobilSatu->tahun <br>";
    $mobilSatu->tambahKecepatan();

    //menampilkan data mobil "
    echo "<br>";
    echo "<br>";
    echo "Nama : $mobilDua->nama <br>";
    echo "Merk : $mobilDua->merk <br>";
    echo "Tahun : $mobilDua->tahun <br>";

    $mobilSatu->tambahKecepatan();

    
    //var_dump($mobilSatu);
    //var_dump($mobilDua);
?><?php 
    require_once "mobil.php";
    require_once "MobilSport.php";

    //objek mobil
    $brio = new Mobil("Brio", "Honda", 2020);
    echo $brio->infoMobil();

    //objek mobilsport
    $lambo = new MobilSport("Lamborgini", "Lamborgini", 2022);
    echo $lambo->infoMobil();
    echo $lambo->jalankanTurbo();






    // //objek
    // $mobilSatu = new  Mobil("Brio", "Honda", 2020);
    // $mobilDua = new  Mobil("HRV", "Toyota", 2025);
    // //menampilkan data mobil
    // echo "Nama : $mobilSatu->nama <br>";
    // echo "Merk : $mobilSatu->merk <br>";
    // echo "Tahun : $mobilSatu->tahun <br>";
    // $mobilSatu->tambahKecepatan();

    // //menampilkan data mobil "
    // echo "<br>";
    // echo "<br>";
    // echo "Nama : $mobilDua->nama <br>";
    // echo "Merk : $mobilDua->merk <br>";
    // echo "Tahun : $mobilDua->tahun <br>";

    // $mobilSatu->tambahKecepatan();

    // //var_dump($mobilSatu);
    // //var_dump($mobilDua);
?>