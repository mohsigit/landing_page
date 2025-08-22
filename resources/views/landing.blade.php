@extends('layouts.app')

@section('content')
    {{-- HERO SECTION --}}
    <section id="hero" class="position-relative overflow-hidden" style="height: 100vh;">
        <div id="heroCarousel" class="carousel slide h-100" data-bs-ride="carousel">
            <div class="carousel-indicators">
                @foreach($sliders as $key => $slider)
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $key }}" class="{{ $key === 0 ? 'active' : '' }}"></button>
                @endforeach
            </div>
            <div class="carousel-inner h-100">
                @foreach($sliders as $key => $slider)
                    <div class="carousel-item {{ $key === 0 ? 'active' : '' }} h-100">
                        <img src="{{ asset('storage/' . $slider->image) }}" class="d-block w-100 h-100 object-fit-cover industrial-img" alt="Hero {{ $key }}">
                        <div class="carousel-caption d-flex flex-column align-items-center justify-content-center text-center p-3">
                            <h1 class="display-1 fw-bolder text-uppercase animate__animated animate__fadeInDown">{{ $company->company_name ?? 'Nama Perusahaan' }}</h1>
                            <p class="lead mt-3 mb-4 text-white-75 animate__animated animate__fadeInUp">{{ $company->tagline ?? 'Tagline perusahaan Anda yang memukau' }}</p>
                            <div class="d-flex gap-3 animate__animated animate__zoomIn">
                                <a href="#products" class="btn btn-dark rounded-0 px-5 shadow">Lihat Produk</a>
                                <a href="https://wa.me/{{ $company->whatsapp }}" class="btn btn-outline-light rounded-0 px-5 shadow">Hubungi Kami</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </section>

    {{-- ABOUT SECTION --}}
    <section id="about" class="py-5 bg-dark text-white-50">
        <div class="container py-lg-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 text-center text-lg-start">
                    <h2 class="display-5 fw-bold text-white mb-3 text-uppercase">Tentang Kami</h2>
                    <p class="lead">{{ $company->about ?? 'Ceritakan tentang perusahaan Anda, misi, dan nilai-nilai yang Anda pegang. Kami adalah tim yang berdedikasi untuk menciptakan solusi berkualitas tinggi dengan sentuhan desain industrial yang unik.' }}</p>
                </div>
                <div class="col-lg-6 d-flex justify-content-center">
                    <img src="{{ asset('images/logo1.jpg') }}" alt="Logo Perusahaan" class="img-fluid rounded-0 shadow" style="max-height: 250px;">
                </div>
            </div>
        </div>
    </section>

    {{-- PRODUCTS SECTION --}}
    <section id="products" class="py-5 industrial-bg">
    <div class="container py-lg-5">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold text-dark text-uppercase">Koleksi Produk & Jasa</h2>
            <p class="text-muted mt-2">Temukan solusi terbaik dari produk dan layanan unggulan kami.</p>
        </div>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 justify-content-center">
            @foreach($products as $product)
                <div class="col">
                    <div class="card h-100 border-0 rounded-0 shadow product-card-industrial">
                        <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top object-fit-cover rounded-0" alt="{{ $product->name }}" style="height: 250px;">
                            <div class="card-body p-4 text-center">
                                <h5 class="card-title fw-bold text-uppercase">{{ $product->name }}</h5>
                                <p class="card-text text-muted">{{ Str::limit($product->description, 100) }}</p>
                                <a href="https://wa.me/{{ $company->whatsapp }}" class="btn btn-dark rounded-0 btn-sm mt-3 px-4">Pesan Sekarang</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- MAP SECTION --}}
    <section id="map" class="py-5 bg-dark">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="display-5 fw-bold text-white-50 text-uppercase">Lokasi Kami</h2>
            </div>
            <div class="ratio ratio-16x9 rounded-0 overflow-hidden shadow">
                <iframe src="{{ $company->google_maps }}" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </section>

    {{-- CONTACT SECTION --}}
    <section id="contact" class="py-5 bg-light text-center">
        <div class="container py-lg-4">
            <h2 class="display-5 fw-bold mb-5 text-uppercase">Hubungi Kami</h2>
            <div class="row g-4 justify-content-center">
                {{-- KOTAK WHATSAPP --}}
                <div class="col-md-4">
                    <a href="https://wa.me/{{ $company->whatsapp }}" class="text-decoration-none text-dark d-block h-100">
                        <div class="card h-100 border rounded-0 shadow-sm transform-on-hover">
                            <div class="card-body p-4">
                                <i class="bi bi-whatsapp display-4 mb-3 text-success"></i>
                                <h5 class="fw-bold">WhatsApp</h5>
                                <p class="card-text text-muted">{{ $company->whatsapp }}</p>
                            </div>
                        </div>
                    </a>
                </div>

                {{-- KOTAK EMAIL --}}
                <div class="col-md-4">
                    <a href="mailto:{{ $company->email }}" class="text-decoration-none text-dark d-block h-100">
                        <div class="card h-100 border rounded-0 shadow-sm transform-on-hover">
                            <div class="card-body p-4">
                                <i class="bi bi-envelope-fill display-4 mb-3 text-primary"></i>
                                <h5 class="fw-bold">Email</h5>
                                <p class="card-text text-muted">{{ $company->email }}</p>
                            </div>
                        </div>
                    </a>
                </div>

                {{-- KOTAK TELEPON --}}
                <div class="col-md-4">
                    <a href="tel:{{ $company->phone }}" class="text-decoration-none text-dark d-block h-100">
                        <div class="card h-100 border rounded-0 shadow-sm transform-on-hover">
                            <div class="card-body p-4">
                                <i class="bi bi-telephone-fill display-4 mb-3 text-info"></i>
                                <h5 class="fw-bold">Telepon</h5>
                                <p class="card-text text-muted">{{ $company->phone }}</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- FOOTER SECTION --}}
    <footer class="bg-dark text-white-50 py-5">
        <div class="container">
            <div class="row">
                {{-- Kolom Kiri: Nama Perusahaan dan Alamat --}}
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5 class="text-white fw-bold">{{ $company->company_name ?? 'Nama Perusahaan' }}</h5>
                    <p class="small">{{ $company->address ?? 'Alamat perusahaan Anda' }}</p>
                    <p class="small">&copy; {{ date('Y') }} {{ $company->company_name ?? 'Nama Perusahaan' }}. All Rights Reserved.</p>
                </div>

                {{-- Kolom Tengah: Kontak --}}
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5 class="text-white fw-bold">Kontak Kami</h5>
                    <ul class="list-unstyled">
                        <li><i class="bi bi-telephone me-2"></i> {{ $company->phone ?? 'Nomor Telepon' }}</li>
                        <li><i class="bi bi-envelope me-2"></i> {{ $company->email ?? 'Alamat Email' }}</li>
                        <li><i class="bi bi-whatsapp me-2"></i> {{ $company->whatsapp ?? 'Nomor WhatsApp' }}</li>
                    </ul>
                </div>

                {{-- Kolom Kanan: Tautan Cepat atau Media Sosial --}}
                <div class="col-md-4">
                    <h5 class="text-white fw-bold">Ikuti Kami</h5>
                    <ul class="list-unstyled d-flex gap-3">
                        {{-- Contoh Tautan Media Sosial (Tambahkan/hapus sesuai kebutuhan) --}}
                        <li>
                            <a href="#" class="text-white-50"><i class="bi bi-facebook fs-4"></i></a>
                        </li>
                        <li>
                            <a href="#" class="text-white-50"><i class="bi bi-instagram fs-4"></i></a>
                        </li>
                        <li>
                            <a href="#" class="text-white-50"><i class="bi bi-twitter fs-4"></i></a>
                        </li>
                    </ul>
                    <p class="mt-3 small">
                        Dibuat dengan <i class="bi bi-heart-fill text-danger"></i> di Indonesia.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    {{-- Back to Top Button --}}
    <button id="backToTopBtn" class="back-to-top">
        <i class="bi bi-arrow-up-short"></i>
    </button>

    {{-- Custom CSS untuk tema industrialis dan tombol --}}
    <style>
        :root {
            --bs-industrial-bg: #f5f5f5;
            --bs-industrial-dark: #212529;
            --bs-industrial-text: #4a4a4a;
        }

        body {
            font-family: 'Poppins', sans-serif;
        }

        h1, h2, h5 {
            font-family: 'Montserrat', sans-serif;
        }

        .industrial-img {
            filter: grayscale(80%) brightness(0.7) contrast(1.2);
        }

        .carousel-caption {
            padding: 2rem !important;
            border-radius: 5px;
        }
        
        .carousel-caption h1 {
            letter-spacing: 5px;
        }

        .btn-dark {
            border: 2px solid var(--bs-white);
            transition: all 0.3s ease;
        }

        .btn-outline-light {
            border: 2px solid var(--bs-white);
            color: var(--bs-white);
            transition: all 0.3s ease;
        }

        .btn-outline-light:hover {
            background-color: var(--bs-white);
            color: var(--bs-dark);
        }

        .industrial-bg {
            background-color: var(--bs-industrial-bg);
            background-image: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%239C92AC" fill-opacity="0.1"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zm12 0V0h-2v4h-4v2h4v4h2V6h4V4h-4zm-24 0V0h-2v4h-4v2h4v4h2V6h4V4h-4zm0 30V30h-2v4h-4v2h4v4h2v-4h4v-2h-4zM12 30V0h-2v4h-4v2h4v4h2V6h4V4h-4zm-6 0V0H4v4H0v2h4v4h2V6h4V4H6zm0 24V24H4v4H0v2h4v4h2v-4h4v-2H6zm0 12v-4H4v4H0v2h4v4h2v-4h4v-2H6zm0 12v-4H4v4H0v2h4v4h2v-4h4v-2H6zm6-24V24h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0 12v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0 12v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zM24 0v-4h-2v4h-4v2h4v4h2V6h4V4h-4zm0 12V8h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0 12v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0 12v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0 12v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm12-24V8h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0 12v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0 12v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm12-24V8h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0 12v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0 12v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zM0 0v-4h-2v4H0v2h4v4h2V6h4V4H6V0zm0 12V8h-2v4H0v2h4v4h2v-4h4v-2H6zm0 12v-4h-2v4H0v2h4v4h2v-4h4v-2H6zm0 12v-4h-2v4H0v2h4v4h2v-4h4v-2H6zm0 12v-4h-2v4H0v2h4v4h2v-4h4v-2H6zM12 0v-4h-2v4h-4v2h4v4h2V6h4V4h-4zm0 12V8h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0 12v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0 12v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0 12v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm24-24V0h-2v4h-4v2h4v4h2V6h4V4h-4zm0 12V8h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0 12v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0 12v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm12-24V0h-2v4h-4v2h4v4h2V6h4V4h-4zm0 12V8h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0 12v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0 12v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm-24 0V40h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-12V28h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-12V16h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-12V4h-2v4h-4v2h4v4h2V8h4V6h-4zm12 0V4h-2v4h-4v2h4v4h2V8h4V6h-4z"%3E%3C/path%3E%3C/g%3E%3C/g%3E%3C/svg%3E');
        }

        .product-card-industrial {
            border: 2px solid var(--bs-gray-400);
            border-radius: 0 !important;
            transition: all 0.3s ease;
        }

        .product-card-industrial:hover {
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2) !important;
            transform: translateY(-5px);
        }

        .back-to-top {
            position: fixed;
            right: 25px;
            bottom: 25px;
            z-index: 996;
            width: 50px;
            height: 50px;
            background: rgba(33, 37, 41, 0.7); /* Latar belakang sedikit transparan */
            color: #fff;
            border: none;
            border-radius: 5px; /* Tetap kotak dengan sudut sedikit rounded */
            transition: all 0.3s ease-in-out;
            opacity: 0; /* Awalnya tidak terlihat */
            visibility: hidden;
            cursor: pointer;
        }

        .back-to-top.show {
            opacity: 1; /* Muncul saat digulir ke bawah */
            visibility: visible;
        }

        .back-to-top i {
            font-size: 1.5rem;
            line-height: 1;
        }

        .back-to-top:hover {
            background: #4a4a4a; /* Warna lebih terang saat hover */
        }

        .transform-on-hover:hover {
            transform: translateY(-5px);
            transition: transform 0.3s ease-in-out;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1) !important;
        }
    </style>

    {{-- Script untuk Back to Top yang lebih baik --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
        const backToTopBtn = document.getElementById('backToTopBtn');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                backToTopBtn.classList.add('show');
            } else {
                backToTopBtn.classList.remove('show');
            }
        });

        backToTopBtn.addEventListener('click', (e) => {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    });
    </script>
@endsection