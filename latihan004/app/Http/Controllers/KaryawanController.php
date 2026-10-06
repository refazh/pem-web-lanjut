<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
class KaryawanController extends Controller
{
    public function index()
    {
        $departemen = "Sumber Daya Manusia";
      
        $karyawan = [
            ['id' => 1, 
            'nama' => 'Budi Santoso', 
            'jabatan' => 'Manager',
            'is_active' => true],
            ['id' => 2, 
            'nama' => 'Siti Nurhaliza', 
            'jabatan' => 'Staff',
            'is_active' => true],
            ['id' => 3, 
            'nama' => 'Ahmad Salim',
            'jabatan' => 'Staff',
            'is_active' => false],
            ];
    

        return view('item.karyawan.karyawan', [
            'departemen' => $departemen,
            'karyawan' => $karyawan,
        ]);
    }

}
