@extends('layouts.app')

@push('styles')
<style>
    /* Hero Section Styling */
    .hero-minimalist {
        background: linear-gradient(135deg, #0d6efd 0%, #003d99 100%);
        padding: 120px 0 160px;
        color: white;
        clip-path: ellipse(150% 100% at 50% 0%);
    }

    /* Floating Search Bar */
    .search-box {
        margin-top: -80px;
        z-index: 10;
        position: relative;
    }

    /* Card Styling */
    .card-kos {
        border: 1px solid #f0f0f0 !important;
        border-radius: 20px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: #fff;
    }

    .card-kos .card-body {
        transition: background 0.3s ease;
    }

    .card-kos:hover {
        transform: translateY(-12px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08) !important;
    }

    .feature-list {
        font-size: 0.8rem;
        color: #6c757d;
        display: flex;
        gap: 10px;
    }

    .image-container {
        position: relative;
        overflow: hidden;
        border-radius: 20px 20px 0 0;
    }

    .image-container img {
        transition: transform 0.5s ease;
    }

    .card-kos:hover .image-container img {
        transform: scale(1.1);
    }

    .badge-price {
        position: absolute;
        bottom: 15px;
        left: 15px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(5px);
        padding: 8px 15px;
        border-radius: 12px;
        color: #0d6efd;
        font-weight: 700;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .bg-soft-blue {
        background-color: #e7f1ff;
        color: #0d6efd;
        font-weight: 600;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
    }

    /* Biarkan background bisa discroll saat modal muncul */
    .modal-open {
        overflow: auto !important;
        padding-right: 0 !important;
    }

    /* Efek melayang sedikit transparan pada backdrop jika diinginkan */
    #adsModal.modal.fade.show {
        background-color: rgba(0, 0, 0, 0.2);
        /* Gelap tipis saja */
    }

    .btn-detail-hover {
        transition: all 0.3s;
        background: #f8f9fa;
        border: none;
        color: #0d6efd;
    }

    .card-kos:hover .btn-detail-hover {
        background: #0d6efd;
        color: white;
    }
</style>
@endpush

@section('content')
<section class="hero-minimalist text-center position-relative">
    <div class="container">
        <span class="badge bg-white text-primary rounded-pill px-3 py-2 mb-3 fw-bold shadow-sm">
            #1 Platform Sewa Kos Terpercaya
        </span>
        <h1 class="display-3 fw-bold mb-3">Hunian Nyaman,<br><span class="text-warning">Masa Depan</span> Gemilang.</h1>
        <p class="opacity-75 fs-5 mb-4 mx-auto" style="max-width: 600px;">
            Temukan ribuan pilihan kamar kos strategis yang telah terverifikasi untuk kenyamanan istirahat Anda.
        </p>

        <div class="d-flex justify-content-center gap-4 mt-2 opacity-75 small">
            <span><i class="bi bi-check-circle-fill me-1"></i> 2000+ Kos</span>
            <span><i class="bi bi-shield-check me-1"></i> Terverifikasi</span>
            <span><i class="bi bi-star-fill me-1"></i> 4.9 Rating</span>
        </div>
    </div>
</section>

<section class="container search-box">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card p-3 shadow-lg border-0 rounded-4">
                <form action="{{ route('home') }}" method="GET" class="row g-3 align-items-center">
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-0 text-primary">
                                <i class="bi bi-geo-alt-fill"></i>
                            </span>
                            <input type="text" name="search" class="form-control border-0 shadow-none"
                                placeholder="Cari lokasi, kota, atau nama kos..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select name="tipe" class="form-select border-0 shadow-none fw-medium">
                            <option value="">Semua Tipe</option>
                            <option value="Bulanan" {{ request('tipe') == 'Bulanan' ? 'selected' : '' }}>Bulanan</option>
                            <option value="Harian" {{ request('tipe') == 'Harian' ? 'selected' : '' }}>Harian</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100 py-3 rounded-3 fw-bold shadow-sm">
                            <i class="bi bi-search me-2"></i> Cari Sekarang
                        </button>
                    </div>
                    <div class="container mt-4 text-center">
                        <div class="d-flex justify-content-center gap-2 overflow-auto pb-2 flex-nowrap" style="scrollbar-width: none;">
                            <button class="btn btn-white shadow-sm rounded-pill px-4 border active">Semua</button>
                            <button class="btn btn-white shadow-sm rounded-pill px-4 border text-nowrap"><i class="bi bi-gender-male text-primary me-1"></i> Khusus Pria</button>
                            <button class="btn btn-white shadow-sm rounded-pill px-4 border text-nowrap"><i class="bi bi-gender-female text-danger me-1"></i> Khusus Wanita</button>
                            <button class="btn btn-white shadow-sm rounded-pill px-4 border text-nowrap"><i class="bi bi-wifi text-success me-1"></i> Free WiFi</button>
                            <button class="btn btn-white shadow-sm rounded-pill px-4 border text-nowrap"><i class="bi bi-snow text-info me-1"></i> Full AC</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="container py-5 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Rekomendasi Terbaru</h3>
        <a href="#" class="text-primary text-decoration-none fw-bold small">Lihat Semua <i class="bi bi-arrow-right"></i></a>
    </div>

    <div class="row">
        @forelse($semua_kos as $kos)
        <div class="col-md-4 mb-4">
            <div class="card card-kos shadow-sm h-100 overflow-hidden">
                <div class="image-container">
                    <div class="position-absolute top-0 end-0 m-3 z-index-1">
                        <span class="badge bg-success rounded-pill shadow-sm">Tersedia</span>
                    </div>

                    <img src="{{ asset('uploads/kos/' . $kos->foto) }}"
                        class="card-img-top" alt="{{ $kos->nama_kos }}"
                        style="height: 220px; object-fit: cover;">

                    <div class="badge-price">
                        Rp {{ number_format($kos->harga, 0, ',', '.') }}<span class="small fw-normal">/{{ $kos->tipe_sewa }}</span>
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h5 class="fw-bold text-dark mb-1">{{ $kos->nama_kos }}</h5>
                            <p class="text-muted small mb-2">
                                <i class="bi bi-geo-alt me-1 text-danger"></i> {{ Str::limit($kos->alamat, 35) }}
                            </p>
                        </div>
                        <div class="text-warning small fw-bold">
                            <i class="bi bi-star-fill"></i> 4.8
                        </div>
                    </div>

                    <div class="feature-list mb-3">
                        <span><i class="bi bi-droplet"></i> KM Dalam</span>
                        <span>•</span>
                        <span><i class="bi bi-lightning-charge"></i> Incl. Listrik</span>
                    </div>

                    <div class="d-grid mt-3">
                        <a href="{{ route('kos.detail', $kos->id_kos) }}"
                            class="btn btn-detail-hover fw-bold rounded-pill py-2">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <i class="bi bi-house-exclamation text-muted display-1"></i>
            <p class="text-muted mt-3">Belum ada kos yang tersedia saat ini.</p>
        </div>
        @endforelse
    </div>
</section>
@endsection

<div class="modal fade" id="adsModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center pt-0">
                <img src="https://img.freepik.com/free-vector/special-offer-modern-sale-banner-template_1017-20667.jpg"
                    class="img-fluid rounded-4 mb-3" alt="Promo">

                <h4 class="fw-bold text-dark">Promo Ramadhan! 🌙</h4>
                <p class="text-muted small">Dapatkan diskon hingga 20% untuk penyewaan kos pertama kali melalui aplikasi SewaKos.</p>

                <div class="d-grid gap-2">
                    <a href="#" class="btn btn-primary rounded-pill fw-bold">Ambil Promo</a>
                </div>

                <div class="form-check mt-3 d-flex justify-content-center">
                    <input class="form-check-input me-2" type="checkbox" id="dontShowToday">
                    <label class="form-check-label small text-muted" for="dontShowToday">
                        Jangan tampilkan lagi hari ini
                    </label>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const adsModal = new bootstrap.Modal(document.getElementById('adsModal'));
        const dontShowCheckbox = document.getElementById('dontShowToday');

        // Cek data di Local Storage
        const hideAdsDate = localStorage.getItem('hideAdsUntil');
        const today = new Date().toDateString();

        // Jika tidak ada instruksi sembunyikan, atau sudah ganti hari, maka tampilkan
        if (hideAdsDate !== today) {
            adsModal.show();
        }

        // Logika saat checkbox diklik atau modal ditutup
        document.getElementById('adsModal').addEventListener('hidden.bs.modal', function() {
            if (dontShowCheckbox.checked) {
                // Simpan tanggal hari ini ke local storage
                localStorage.setItem('hideAdsUntil', today);
            }
        });
    });
</script>
@endpush