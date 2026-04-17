{{-- FILE: resources/views/pages/privacy.blade.php --}}
@extends('layouts.app')
@section('title', 'Kebijakan Privasi – Accecories Zone')
@section('content')
<div class="static-page">
    <div class="static-page-hero">
        <h1>🔒 Kebijakan Privasi</h1>
        <p>Terakhir diperbarui: April 2026</p>
    </div>
    <div class="static-section">
        <h2>Data yang Kami Kumpulkan</h2>
        <p>Saat kamu mendaftar dan berbelanja, kami mengumpulkan informasi berikut:</p>
        <ul>
            <li>Nama lengkap dan alamat email</li>
            <li>Nomor telepon dan alamat pengiriman</li>
            <li>Riwayat pesanan dan preferensi belanja</li>
            <li>Data teknis seperti IP address dan browser (untuk keamanan)</li>
        </ul>
    </div>
    <div class="static-section">
        <h2>Penggunaan Data</h2>
        <p>Data kamu digunakan untuk:</p>
        <ul>
            <li>Memproses dan mengirim pesanan</li>
            <li>Mengirimkan konfirmasi dan update status pesanan</li>
            <li>Memberikan layanan pelanggan yang lebih baik</li>
            <li>Meningkatkan pengalaman belanja di platform kami</li>
        </ul>
    </div>
    <div class="static-section">
        <h2>Keamanan Data</h2>
        <p>Kami menggunakan enkripsi SSL standar industri untuk melindungi data pribadimu. Data pembayaran diproses sepenuhnya oleh <strong>Midtrans</strong> yang telah bersertifikat PCI-DSS — kami tidak menyimpan data kartu kreditmu.</p>
    </div>
    <div class="static-section">
        <h2>Berbagi Data dengan Pihak Ketiga</h2>
        <p>Kami <strong>tidak</strong> menjual atau membagikan data pribadimu kepada pihak ketiga untuk kepentingan komersial. Data hanya dibagikan kepada mitra kurir yang diperlukan untuk proses pengiriman pesanan.</p>
    </div>
    <div class="static-section">
        <h2>Hak Pengguna</h2>
        <p>Kamu berhak untuk mengakses, mengubah, atau menghapus data pribadimu kapan saja melalui halaman <a href="{{ route('profile.edit') }}" style="color:var(--orange); font-weight:600;">Pengaturan Akun</a>.</p>
    </div>
    <div class="static-section">
        <h2>Hubungi Kami</h2>
        <p style="margin-top:0;">Pertanyaan seputar privasi? Email kami di <a href="mailto:support@acceszone.com" style="color:var(--orange);">support@acceszone.com</a></p>
    </div>
</div>
@endsection