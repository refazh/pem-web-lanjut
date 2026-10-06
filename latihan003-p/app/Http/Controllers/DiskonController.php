<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class DiskonController extends Controller //menambahkan extends controller
{
    public function formdiskon()
    {
        return view('diskon');
    }

    
     public function hitungdiskon(Request $x)
    {
        $price = $x->harga;
        $diskon = $x->diskon;
        $produk = $x->produk;

        $totaldiskon = $price * ($diskon / 100);
        $total = $price - $totaldiskon;

        // echo "Kode Produk: " . $x->kode . "<br>";
        // echo "Produk: " . $produk . "<br><br>";
        echo "Harga Awal: " . $price . "<br>";
        echo "Diskon: " . $diskon . "%<br>";
        echo "Jumlah Diskon: " . $totaldiskon . "<br>";
        echo "Total Harga Setelah Diskon: " . $total . "<br>";

    }
}