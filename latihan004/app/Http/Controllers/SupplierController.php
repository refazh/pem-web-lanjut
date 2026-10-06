<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
class SupplierController extends Controller
{
    public function index()
    {
        $wilayah = "Jawa Barat";
      
        $supplier = [
            ['id' => 1, 
            'nama' => 'PT. Sumber Makmur',
            'alamat' => 'Jl. Raya No. 123, Jakarta',
            'is_active' => true],
            ['id' => 2, 
            'nama' => 'CV. Maju Jaya',
            'alamat' => 'Jl. Merdeka No. 456, Bandung',
            'is_active' => true],
            ['id' => 3,
            'nama' => 'UD. Sejahtera',
            'alamat' => 'Jl. Pahlawan No. 789, Surabaya',
            'is_active' => false],

            ];
    

        return view('item.supplier.supplier', [
            'wilayah' => $wilayah,
            'supplier' => $supplier,
        ]);
    }

}
