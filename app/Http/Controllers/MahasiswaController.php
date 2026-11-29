<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = [
            'Budi Santoso',
            'Siti Aminah',
            'Andi Wijaya'
        ];

        return view('pages.mahasiswa', ['mahasiswa' => $mahasiswa]);
    }
}