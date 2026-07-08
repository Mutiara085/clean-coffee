@extends('layouts.app')

@section('title', "Tentang Kami - Clean Coffee")

@section('content')
<div class="hero-fitsu text-center">
    <div class="container">
        <h1>Tentang Clean Coffee ☕</h1>
        <p class="lead">Cerita kecil di balik secangkir kopi favoritmu.</p>
    </div>
</div>

<div class="container my-5">
    <div class="row align-items-center g-5">
        <div class="col-md-6">
            <div class="card-fitsu p-4">
                <h3 class="section-title">Berdiri Sejak 2025</h3>
                <p>Clean Coffee lahir pada tahun <strong>2025</strong> dari kecintaan pada kopi berkualitas yang diseduh dengan proses yang bersih dan konsisten — sesuai dengan nama kami, "Clean".</p>
                <p>Kami hadir secara online agar siapa pun bisa menikmati kopi favorit tanpa harus keluar rumah — atau kalau mau, kamu juga bisa pesan dulu online lalu ambil langsung di kedai kami tanpa dikenakan biaya pengiriman.</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card-fitsu p-4">
                <h3 class="section-title">Visi & Misi</h3>
                <ul class="mt-3">
                    <li class="mb-2">Menyajikan kopi berkualitas dengan proses yang bersih dan higienis.</li>
                    <li class="mb-2">Memberi kemudahan pesan online maupun ambil di kedai.</li>
                    <li class="mb-2">Menghadirkan pengalaman ngopi yang nyaman dan berkelas.</li>
                    <li>Selalu konsisten menjaga kualitas biji kopi pilihan.</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="row mt-5 g-4 text-center">
        <div class="col-md-4">
            <div class="card-fitsu p-4">
                <div class="fs-1">📍</div>
                <h5 class="brand-font mt-2">Lokasi Kedai</h5>
                <p class="small mb-0">Jl. Contoh Bersih No. 25, Bandung, Jawa Barat</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-fitsu p-4">
                <div class="fs-1">🕒</div>
                <h5 class="brand-font mt-2">Jam Operasional</h5>
                <p class="small mb-0">Setiap Hari, 08.00 - 22.00 WIB</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-fitsu p-4">
                <div class="fs-1">📞</div>
                <h5 class="brand-font mt-2">Kontak Kami</h5>
                <p class="small mb-0">WhatsApp: 0812-3456-7890</p>
            </div>
        </div>
    </div>
</div>
@endsection
