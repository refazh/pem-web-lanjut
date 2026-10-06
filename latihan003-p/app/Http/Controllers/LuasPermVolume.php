<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class LuasPermVolume extends Controller //menambahkan extends controller
{
    public function luaspermvolume()
    {
        return view('luaspermvolume');
    }

    public function hitungluaskubus(Request $x) //hitung kubus
    {
        $sisi = $x->sisi;
        $luas = 6 * ($sisi * $sisi);

        echo "Sisi: " . $sisi . "<br>";
        echo "Luas Permukaan Kubus: " . $luas . "<br>";
    }

    public function hitungvolumekubus(Request $x) //hitung volume kubus
    {
        $sisi = $x->sisi;
        $volume = $sisi * $sisi * $sisi;

        echo "Sisi: " . $sisi . "<br>";
        echo "Volume Kubus: " . $volume . "<br>";
    }

    public function hitungluasbalok(Request $x) //hitung balok
    {
        $panjang = $x->panjang;
        $lebar = $x->lebar;
        $tinggi = $x->tinggi;

        $luas = 2 * ($panjang * $lebar + $panjang * $tinggi + $lebar * $tinggi);
        $volume = $panjang * $lebar * $tinggi;

        echo "Panjang: " . $panjang . "<br>";
        echo "Lebar: " . $lebar . "<br>";
        echo "Tinggi: " . $tinggi . "<br>";
        echo "Luas Permukaan Balok: " . $luas . "<br>";
    }

    public function hitungvolumebalok(Request $x) //hitung volume balok
    {
        $panjang = $x->panjang;
        $lebar = $x->lebar;
        $tinggi = $x->tinggi;

        $volume = $panjang * $lebar * $tinggi;

        echo "Panjang: " . $panjang . "<br>";
        echo "Lebar: " . $lebar . "<br>";
        echo "Tinggi: " . $tinggi . "<br>";
        echo "Volume Balok: " . $volume . "<br>";
    }

    public function hitungluastabung(Request $x) //hitung tabung
    {
        $jari_jari = $x->jari_jari;
        $tinggi = $x->tinggi;

        $luas = 2 * 3.14 * $jari_jari * ($jari_jari + $tinggi);

        echo "Jari-jari: " . $jari_jari . "<br>";
        echo "Tinggi: " . $tinggi . "<br>";
        echo "Luas Permukaan Tabung: " . $luas . "<br>";
    }

    public function hitungvolumetabung(Request $x) //hitung volume tabung
    {
        $jari_jari = $x->jari_jari;
        $tinggi = $x->tinggi;

        $volume = 3.14 * $jari_jari * $jari_jari * $tinggi;

        echo "Jari-jari: " . $jari_jari . "<br>";
        echo "Tinggi: " . $tinggi . "<br>";
        echo "Volume Tabung: " . $volume . "<br>";
    }

}