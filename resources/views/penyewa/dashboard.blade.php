@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="fw-bold">Selamat Datang, {{ Auth::user()->nama }}! 👋</h2>
            <p class="text-muted">Kelola aktivitas pencarian dan pemesanan kos Anda di sini.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-8">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 bg-primary text-white">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="opacity-75">Booking Aktif</h6>
                                    {{-- Ganti 0 menjadi variabel $bookingAktif --}}
                                    <h2 class="fw-bold mb-0">{{ $bookingAktif }}</h2>
                                </div>
                                <i class="bi bi-clock-history fs-1 opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 bg-success text-white">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="opacity-75">Total Riwayat</h6>
                                    {{-- Ganti 0 menjadi variabel $totalRiwayat --}}
                                    <h2 class="fw-bold mb-0">{{ $totalRiwayat }}</h2>
                                </div>
                                <i class="bi bi-check2-circle fs-1 opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 mt-4">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-body p-4 d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <div class="bg-light text-primary rounded-circle p-3 me-3">
                                    <i class="bi bi-journal-text fs-4"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-1">Daftar Booking Saya</h5>
                                    <p class="text-muted small mb-0">Pantau status pembayaran dan persetujuan pemilik kos.</p>
                                </div>
                            </div>
                            <a href="{{ route('penyewa.booking') }}" class="btn btn-primary rounded-pill px-4">Buka</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 text-center">
                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-person-fill text-secondary" style="font-size: 2.5rem;"></i>
                    </div>
                    <h5 class="fw-bold mb-1">{{ Auth::user()->nama }}</h5>
                    <p class="badge bg-soft-primary text-primary px-3 rounded-pill">Pencari Kos</p>
                    <hr class="my-4 opacity-10">
                    <div class="text-start">
                        <div class="mb-3">
                            <label class="text-muted small d-block">Email</label>
                            <span class="fw-medium">{{ Auth::user()->email }}</span>
                        </div>
                        <div>
                            <label class="text-muted small d-block">Status Akun</label>
                            <span class="text-success"><i class="bi bi-patch-check-fill me-1"></i> Aktif</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection