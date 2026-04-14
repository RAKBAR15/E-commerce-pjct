@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">
                    <div class="list-group list-group-flush">
                        <a href="{{ route('penjual.dashboard') }}" class="list-group-item list-group-item-action border-0 rounded-3 mb-2">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </a>
                        <a href="{{ route('penjual.tambah_kos') }}" class="list-group-item list-group-item-action border-0 rounded-3 mb-2">
                            <i class="bi bi-plus-circle me-2"></i> Tambah Kos
                        </a>
                        <a href="{{ route('penjual.data_kos') }}" class="list-group-item list-group-item-action border-0 active rounded-3 mb-2">
                            <i class="bi bi-house-door me-2"></i> Data Kos Saya
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Daftar Properti Saya</h5>
                    <a href="{{ route('penjual.tambah_kos') }}" class="btn btn-primary btn-sm rounded-pill">
                        <i class="bi bi-plus-lg"></i> Tambah Baru
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Foto</th>
                                    <th>Nama Kos</th>
                                    <th>Harga</th>
                                    <th>Tipe</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data_kos as $kos)
                                <tr>
                                    <td class="ps-4">
                                        <img src="{{ asset('uploads/kos/' . $kos->foto) }}" class="rounded" style="width: 80px; height: 60px; object-fit: cover;">
                                    </td>
                                    <td>
                                        <div class="fw-bold">{{ $kos->nama_kos }}</div>
                                        <small class="text-muted"><i class="bi bi-geo-alt"></i> {{ Str::limit($kos->alamat, 30) }}</small>
                                    </td>
                                    <td><span class="text-success fw-bold">Rp {{ number_format($kos->harga, 0, ',', '.') }}</span></td>
                                    <td><span class="badge bg-info text-dark uppercase">{{ $kos->tipe_sewa }}</span></td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a href="#" class="btn btn-outline-warning btn-sm">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('penjual.hapus_kos', $kos->id_kos) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kos ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        Belum ada data kos.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection