<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
class PenjualanController extends Controller
{
    public function index()
    {
    
        $items = [
            ['kode' => 1, 
            'nama_item' => 'Laptop Asus Vivobook', 
            'harga' => 8500000, 
            'kategori' => 'Elektronik', 
            'diskon_persen' => 10],
            ['kode' => 2, 
            'nama_item' => 'Mouse Wireless Silent',
            'harga' => 125000,
            'kategori' => 'Elektronik',
            'diskon_persen' => 45],
            ['kode' => 3,
            'nama_item' => 'Flashdisk 64GB USB 3.0',
            'harga' => 85000,
            'kategori' => 'Elektronik',
            'diskon_persen' => 0],
            ['kode' => 4,
            'nama_item' => 'Keyboard Mechanical RGB',
            'harga' => 450000,
            'kategori' => 'Elektronik',
            'diskon_persen' => 15],
            ['kode' => 5,
            'nama_item' => 'Headset Gaming Stereo',
            'harga' => 350000,
            'kategori' => 'Elektronik',
            'diskon_persen' => 25]
        ];

        return view('item.praktikum.katalog', [
            'items' => $items,
        ]);
    }

}
