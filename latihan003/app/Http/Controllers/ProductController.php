<?php
// 1. membuat productcontroller.php di folder controller
namespace App\Http\Controllers;

class ProductController extends Controller //menambahkan extends controller
{
    public function products()
    {
        echo "Fungsi Product";
    }

    public function detailproducts()
    {
        echo "Fungsi Detail Product";
    }

     public function noteproducts($id, $nama)
    {
        echo $id;
        echo "<br>";
        echo $nama;
        echo "<br>";
    }
}
