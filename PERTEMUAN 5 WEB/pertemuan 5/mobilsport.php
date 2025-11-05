<?php 
class MobilSport extends Mobil 
{
    public $turbo = true;

    function jalankanTurbo()
    {
        $this->turbo = true;
        return "menjalankan turbo!";
    }

}