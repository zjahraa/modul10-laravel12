<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SapaController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\CategoryController;

Route::resource('category', CategoryController::class);
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);
Route::get('/sapa', [SapaController::class, 'index']);
// Route::get('/product', [ProductController::class, 'getProduct']);
Route::get('/product', [ProductController::class, 'index']);
Route::get('/product/addProduct', [ProductController::class, 'addProduct']);

Route::get('/product/{id}', [ProductController::class, 'show']);
Route::get('/product/{id}/edit', [ProductController::class, 'edit']);
Route::put('/product/{id}', [ProductController::class, 'update']);
Route::delete('/product/{id}', [ProductController::class, 'destroy']);
// Halaman Utama & Beranda

Route::get('/', function () {
    return view('pages.beranda');
});

Route::get('/home', function () {
    return view('pages.home');
});

Route::get('/about', function () {
    return view('pages.about', [
        'nama'  => 'Mafazahra Inkan Hakim',
        'kelas' => 'D4SM-48-04',
        'nim'   => '707082400053',
        'prodi' => 'TRM',
    ]);
});

Route::get('/profile', function () {
    return view('pages.profile');
});


// Halaman Lainnya
Route::get('/hello', function () {
    return view('pages.hello');
});

Route::get('/contact', function () {
    return view('pages.contact', [
        'pesan' => 'Selamat datang di halaman kontak kami'
    ]);
});

// Route::get('/product', function () {
//     return view('pages.product');
// });

Route::get('/latihan', function () {
    $matakuliah = ['Pemrograman Web', 'Basis Data', 'UI/UX'];
    return view('pages.latihan', ['matakuliah' => $matakuliah]);
});

Route::post('/product', [ProductController::class, 'store']);
// Route::get('/product', function () {
//     // Array data produk
//     $products = [
//         [
//             'nama'  => 'Laptop',
//             'stok'  => 10,
//             'harga' => 'Rp. 12.000.000'
//         ],
//         [
//             'nama'  => 'Mouse',
//             'stok'  => 5,
//             'harga' => 'Rp. 50.000'
//         ],
//         [
//             'nama'  => 'Keyboard',
//             'stok'  => 4,
//             'harga' => 'Rp. 550.000'
//         ],
//         [
//             'nama'  => 'Monitor',
//             'stok'  => 10,
//             'harga' => 'Rp. 9.000.000'
//         ],
//     ];

//     return view('pages.product', ['products' => $products]);
// });

