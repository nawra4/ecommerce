@extends('layouts')

@section('title', 'Welcome')

@section('content')
    <!-- Hero -->
    <section class="hero" style="padding:80px 50px;text-align:center;background:linear-gradient(135deg,#f8f9fa 0%,#e9ecef 100%)">
        <h1 style="font-size:3rem;margin-bottom:20px;color:#333;font-weight:bold">Selamat Datang di Lumea</h1>
        <p style="font-size:1.2rem;color:#666;max-width:600px;margin:0 auto 30px;">
            Temukan produk terbaik dengan kualitas premium dan harga terjangkau.
        </p>
        <div style="display:flex;gap:15px;justify-content:center;flex-wrap:wrap;">
            <a href="{{ route('products') }}" class="btn-primary" style="background:#800000;color:#fff;padding:12px 24px;text-decoration:none;border-radius:5px;font-weight:bold;">Belanja Sekarang</a>
            <a href="#" class="btn-secondary" style="border:2px solid #800000;color:#800000;padding:12px 24px;text-decoration:none;border-radius:5px;font-weight:bold;">Pelajari Lebih Lanjut</a>
        </div>
    </section>

    <!-- Features -->
    <section class="section" style="padding:60px 50px;">
        <h2 style="font-size:2rem;text-align:center;margin-bottom:40px;">Kenapa Memilih Kami?</h2>
        <div class="features" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:30px;max-width:800px;margin:0 auto;">
            <div class="feature" style="text-align:center;">
                <div class="feature-icon" style="width:60px;height:60px;background:#800000;color:#fff;display:flex;align-items:center;justify-content:center;border-radius:50%;margin:0 auto 15px;">✔</div>
                <h3>Kualitas Premium</h3>
                <p>Produk kami dibuat dengan standar kualitas terbaik.</p>
            </div>
            <div class="feature" style="text-align:center;">
                <div class="feature-icon" style="width:60px;height:60px;background:#800000;color:#fff;display:flex;align-items:center;justify-content:center;border-radius:50%;margin:0 auto 15px;">⚡</div>
                <h3>Pengiriman Cepat</h3>
                <p>Pesanan dikirim dengan cepat dan aman.</p>
            </div>
            <div class="feature" style="text-align:center;">
                <div class="feature-icon" style="width:60px;height:60px;background:#800000;color:#fff;display:flex;align-items:center;justify-content:center;border-radius:50%;margin:0 auto 15px;">💳</div>
                <h3>Pembayaran Mudah</h3>
                <p>Mendukung berbagai metode pembayaran.</p>
            </div>
        </div>
    </section>
@endsection
