<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class LuasKelilingController extends Controller //menambahkan extends controller
{
    public function formluaskeliling()
    {
        return view('luaskeliling');
    }

    public function hitungluaspersegi(Request $x) //hitung luas persegi
    {
        $sisi = $x->sisi;
        $luas = $sisi * $sisi;

        echo "Sisi: " . $sisi . "<br>";
        echo "Luas Persegi: " . $luas . "<br>";
    }

      public function hitungkelilingpersegi(Request $x) //hitung keliling persegi
    {
        $sisi = $x->sisi;
        $keliling = 4 * $sisi;

        echo "Sisi: " . $sisi . "<br>";
        echo "Keliling Persegi: " . $keliling . "<br>";
    }
    
    public function hitungluaslingkaran(Request $x) //hitung luas lingkaran
    {
        $jari_jari = $x->jari_jari;
        $luas = 3.14 * $jari_jari * $jari_jari;

        echo "Jari-jari: " . $jari_jari . "<br>";
        echo "Luas Lingkaran: " . $luas . "<br>";
    }

    public function hitungkelilinglingkaran(Request $x) //hitung keliling lingkaran
    {
        $jari_jari = $x->jari_jari;
        $keliling = 2 * 3.14 * $jari_jari;

        echo "Jari-jari: " . $jari_jari . "<br>";
        echo "Keliling Lingkaran: " . $keliling . "<br>";
    }
}