<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class LuasPermVolume extends Controller //menambahkan extends controller
{
    public function luaspermvolume()
    {
        return view('luaspermvolume');
    }

    public function hitungluaspermvolume(Request $x) //hitung kubus
    {
        $sisi = $x->sisi;
        $luas = 6 * ($sisi * $sisi);
        $volume = $sisi * $sisi * $sisi;

        echo "Sisi: " . $sisi . "<br>";
        echo "Luas Permukaan Kubus: " . $luas . "<br>";
        echo "Volume Kubus: " . $volume . "<br>";
    }

    public function hitungluas(Request $x) //hitung kubus
    {
        $sisi = $x->sisi;
        $luas = 6 * ($sisi * $sisi);

        echo "Sisi: " . $sisi . "<br>";
        echo "Luas Permukaan Kubus: " . $luas . "<br>";
    }

    public function hitungvolume(Request $x) //hitung kubus
    {
        $sisi = $x->sisi;
        $volume = $sisi * $sisi * $sisi;

        echo "Sisi: " . $sisi . "<br>";
        echo "Volume Kubus: " . $volume . "<br>";
    }
}