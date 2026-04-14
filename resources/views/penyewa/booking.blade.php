@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('penyewa.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Booking Saya</li>
                </ol>
            </nav>
            <h3 class="fw-bold">Riwayat Booking</h3>
            <p class="text-muted">Pantau status pengajuan kos Anda secara real-time.</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3">Properti</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Durasi</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $b)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    {{-- Ambil foto dari folder upload kos --}}
                                    <img src="{{ asset('uploads/kos/' . $b->kos->foto) }}"
                                        class="rounded-3 me-3"
                                        alt="kos"
                                        style="width: 60px; height: 60px; object-fit: cover;">
                                    <div>
                                        {{-- Nama Kos Dinamis --}}
                                        <div class="fw-bold">{{ $b->kos->nama_kos }}</div>
                                        {{-- Alamat Dinamis --}}
                                        <small class="text-muted">{{ Str::limit($b->kos->alamat, 30) }}</small>
                                    </div>
                                </div>
                            </td>
                            {{-- Tanggal Pengajuan dari created_at --}}
                            <td>{{ $b->created_at->format('d M Y') }}</td>
                            {{-- Tipe Sewa (Durasi) --}}
                            <td class="text-capitalize">{{ $b->kos->tipe_sewa }}</td>
                            <td>
                                {{-- Status Dinamis dengan Warna Badge --}}
                                @if($b->status == 'pending')
                                <span class="badge rounded-pill bg-warning text-dark px-3">Menunggu Konfirmasi</span>
                                @elseif($b->status == 'disetujui')
                                <span class="badge rounded-pill bg-success px-3">Disetujui</span>
                                @else
                                <span class="badge rounded-pill bg-danger px-3">Ditolak</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('kos.detail', $b->id_kos) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">Detail Kos</a>
                            </td>
                        </tr>
                        @empty
                        {{-- Bagian ini sudah benar, tetap biarkan seperti ini --}}
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="py-4">
                                    <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
                                    <p class="mt-3 text-muted">Belum ada riwayat booking ditemukan.</p>
                                    <a href="{{ url('/') }}" class="btn btn-primary btn-sm rounded-pill px-4">Cari Kos Sekarang</a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection