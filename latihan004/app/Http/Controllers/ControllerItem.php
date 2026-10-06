<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
class ControllerItem extends Controller
{
    public function index()
{
    $kategori = "Elektronik & Aksesoris";
    $stok = ['php', 'java', 'python'];
    $items = [
        [
            'nama' => 'Laptop',
            'harga' => 8500000,
            'stok' => 4
        ],
        [
            'nama' => 'Mouse',
            'harga' => 125000,
            'stok' => 15
        ]
    ];

    return view('viewitem',
        [
            'kategori' => $kategori,
            'items' => $items,
            'stok' => $stok
        ]
    );
}
}