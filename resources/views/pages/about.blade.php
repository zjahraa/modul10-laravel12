<!-- <!doctype html>
<html lang="en">

<head>
    Required meta tags
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Tentang Kami - Belajar Laravel 12</title>
</head>

<body> -->
    {{-- NAVBAR --}}
    <!-- <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Belajar Laravel 12</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="/about">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/contact">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-3"> -->
        <!-- <h1>Selamat Datang di Halaman About</h1>
        
        {{-- Menampilkan data yang dikirim dari Route web.php --}}
        <div class="p-3 border bg-light mt-3">
            Selamat datang <strong>{{ $nama }}</strong>, dari kelas <strong>{{ $kelas }}</strong> dengan NIM <strong>{{ $nim }}</strong>. 
            Program Studi: <strong>{{ $prodi }}</strong>.
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
</body>

</html> --> 


@extends('layouts.master')

@section('content')
<div class="container mt-4">
    <h2>Selamat datang!!</h2>
    <p class="fs-5">
        Perkenalkan saya <strong>{{ $nama }}</strong>, dari kelas <strong>{{ $kelas }}</strong> dengan nim 
        <strong>{{ $nim }}</strong>
    </p>
</div>
@endsection



