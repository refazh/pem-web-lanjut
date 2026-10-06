<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class LuasKelilingController extends Controller //menambahkan extends controller
{
    public function formluaskeliling()
    {
        return view('luaskeliling');
    }

    public function hitungluaskeliling(Request $x) //hitung luas persegi
    {
        $sisi = $x->sisi;
        $luas = $sisi * $sisi;
        $keliling = 4 * $sisi;

        echo "Sisi: " . $sisi . "<br>";
        echo "Luas Persegi: " . $luas . "<br>";
        echo "Keliling Persegi: " . $keliling . "<br>";
    }

    function hitungluas(Request $x) //hitung luas persegi
    {
        $sisi = $x->sisi;
        $luas = $sisi * $sisi;

        echo "Sisi: " . $sisi . "<br>";
        echo "Luas Persegi: " . $luas . "<br>";
    }

    function hitungkeliling(Request $x) //hitung keliling persegi
    {
        $sisi = $x->sisi;
        $keliling = 4 * $sisi;

        echo "Sisi: " . $sisi . "<br>";
        echo "Keliling Persegi: " . $keliling . "<br>";
    }
}