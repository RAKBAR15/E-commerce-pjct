@extends('layouts.app')

@section('content')
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
<div class="container py-5">
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="bi bi-person-fill fs-3"></i>
                        </div>
                        <h6 class="fw-bold mb-0">{{ Auth::user()->nama }}</h6>
                        <small class="text-muted">Penyedia Kos</small>
                    </div>
                    <hr class="text-muted">
                    <div class="list-group list-group-flush">
                        <a href="{{ route('penjual.dashboard') }}" class="list-group-item list-group-item-action border-0 active rounded-3 mb-2">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </a>
                        <a href="{{ route('penjual.tambah_kos') }}" class="list-group-item list-group-item-action border-0 rounded-3 mb-2">
                            <i class="bi bi-plus-circle me-2"></i> Tambah Kos
                        </a>
                        <a href="{{ route('penjual.data_kos') }}" class="list-group-item list-group-item-action border-0 rounded-3 mb-2">
                            <i class="bi bi-house-door me-2"></i> Data Kos Saya
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="row mb-4">
                <div class="col-12">
                    <h4 class="fw-bold">Dashboard Penyedia</h4>
                    <p class="text-muted">Pantau dan kelola properti kos Anda dengan mudah.</p>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <div class="card border-0 shadow-sm bg-primary text-white rounded-3">
                        <div class="card-body p-4">
                            <h6>Total Properti</h6>
                            <h2 class="fw-bold mb-0">{{ $total_kos }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card border-0 shadow-sm bg-success text-white rounded-3">
                        <div class="card-body p-4">
                            <h6>Kos Tersewa</h6>
                            <h2 class="fw-bold mb-0">0</h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4 text-center">
                    @if($total_kos == 0)
                    <div class="text-center mb-4 text-primary">
                        <i class="bi bi-house-add" style="font-size: 5rem; filter: drop-shadow(0px 5px 5px rgba(0,0,0,0.1));"></i>
                    </div>
                    <h5>Halo, {{ Auth::user()->nama }}!</h5>
                    <p class="text-muted px-md-5">Anda belum memiliki iklan kos. Mulai promosikan properti Anda sekarang.</p>
                    <a href="{{ route('penjual.tambah_kos') }}" class="btn btn-primary px-4 py-2 rounded-pill">
                        <i class="bi bi-plus-lg me-1"></i> Mulai Tambah Kos
                    </a>
                    @else
                    <div class="text-center mb-3">
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i>
                    </div>
                    <h5>Selamat Datang Kembali, {{ Auth::user()->nama }}!</h5>
                    <p class="text-muted">Properti Anda terpantau aman. Klik tombol di bawah untuk melihat detail kos Anda.</p>
                    <a href="{{ route('penjual.data_kos') }}" class="btn btn-outline-primary px-4 py-2 rounded-pill">
                        Lihat Data Kos Saya
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection