@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <img src="{{ asset('uploads/kos/' . $kos->foto) }}" class="img-fluid w-100" style="max-height: 500px; object-fit: cover;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="badge bg-primary px-3 py-2 rounded-pill mb-2 text-uppercase">{{ $kos->tipe_sewa }}</span>
                            <h2 class="fw-bold">{{ $kos->nama_kos }}</h2>
                            <p class="text-muted"><i class="bi bi-geo-alt-fill text-danger"></i> {{ $kos->alamat }}</p>
                        </div>
                    </div>

                    <hr class="my-4 opacity-10">

                    <h5 class="fw-bold mb-3">Deskripsi</h5>
                    <p class="text-muted lh-lg">
                        {{-- Menampilkan deskripsi dari database. Jika kosong, tampilkan pesan default --}}
                        {{ $kos->deskripsi ?? 'Pemilik belum menambahkan deskripsi untuk kos ini.' }}
                    </p>

                    <h5 class="fw-bold mb-3 mt-4">Fasilitas Tersedia</h5>
                    <div class="row g-3 mt-2">
                        @forelse($kos->fasilitas as $f)
                        <div class="col-6 col-md-3">
                            <div class="p-3 border rounded-3 text-center h-100 shadow-sm">
                                {{-- Logika sederhana untuk icon berdasarkan nama fasilitas --}}
                                @if(Str::contains(strtolower($f->nama_fasilitas), 'wifi'))
                                <i class="bi bi-wifi fs-3 text-primary"></i>
                                @elseif(Str::contains(strtolower($f->nama_fasilitas), 'ac'))
                                <i class="bi bi-wind fs-3 text-primary"></i>
                                @elseif(Str::contains(strtolower($f->nama_fasilitas), 'kamar mandi') || Str::contains(strtolower($f->nama_fasilitas), 'km'))
                                <i class="bi bi-droplet fs-3 text-primary"></i>
                                @elseif(Str::contains(strtolower($f->nama_fasilitas), 'listrik'))
                                <i class="bi bi-lightning-charge fs-3 text-primary"></i>
                                @else
                                <i class="bi bi-check-circle fs-3 text-primary"></i>
                                @endif

                                <div class="small mt-1 text-muted">{{ $f->nama_fasilitas }}</div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12">
                            <p class="text-muted small italic">Tidak ada fasilitas khusus yang dicantumkan.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-lg rounded-4 sticky-top" style="top: 100px; z-index: 10;">
                <div class="card-body p-4">
                    <h6 class="text-muted mb-1">Mulai Dari</h6>
                    <h3 class="fw-bold text-primary mb-4">
                        Rp {{ number_format($kos->harga, 0, ',', '.') }} <span class="fs-6 fw-normal text-muted">/ {{ $kos->tipe_sewa }}</span>
                    </h3>

                    <div class="alert alert-light border-0 small mb-4">
                        <i class="bi bi-info-circle-fill text-primary me-2"></i>
                        Tersedia 3 kamar kosong saat ini.
                    </div>

                    @auth
                    @if(Auth::user()->role == 'pembeli')
                    <form action="{{ route('penyewa.store_booking', $kos->id_kos) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary w-100 py-3 rounded-3 fw-bold mb-3 shadow">
                            Booking Sekarang
                        </button>
                    </form>
                    @else
                    <button class="btn btn-secondary w-100 py-3 rounded-3 fw-bold mb-3" disabled>
                        Gunakan Akun Penyewa
                    </button>
                    @endif
                    @else
                    <a href="{{ route('login') }}" class="btn btn-primary w-100 py-3 rounded-3 fw-bold mb-3">
                        Login untuk Booking
                    </a>
                    @endauth

                    <a href="https://wa.me/628123456789" target="_blank" class="btn btn-outline-success w-100 py-3 rounded-3 fw-bold">
                        <i class="bi bi-whatsapp me-2"></i> Tanya Pemilik
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection