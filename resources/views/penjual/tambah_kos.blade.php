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
                        <a href="{{ route('penjual.tambah_kos') }}" class="list-group-item list-group-item-action border-0 active rounded-3 mb-2">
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
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0">Tambah Properti Kos Baru</h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('penjual.store_kos') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Nama Kos</label>
                                <input type="text" name="nama_kos" class="form-control" placeholder="Contoh: Kos Melati Indah" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Harga Sewa (Rp)</label>
                                <input type="number" name="harga" class="form-control" placeholder="1500000" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="2" placeholder="Jl. Raya No. 123..." required></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Tipe Sewa</label>
                                <select name="tipe_sewa" class="form-select">
                                    <option value="harian">Harian</option>
                                    <option value="bulanan" selected>Bulanan</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Foto Kos</label>
                                <input type="file" name="foto" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3" placeholder="Ceritakan keunggulan kos Anda..."></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold d-block mb-2">Fasilitas Tersedia:</label>
                            <div class="row">
                                @foreach($fasilitas as $f)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="fasilitas[]" value="{{ $f->id_fasilitas }}" id="f{{ $f->id_fasilitas }}">
                                    <label class="form-check-label" for="f{{ $f->id_fasilitas }}">{{ $f->nama_fasilitas }}</label>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('penjual.dashboard') }}" class="text-decoration-none text-muted small">Kembali ke Dashboard</a>
                            <button type="submit" class="btn btn-primary px-5 rounded-pill fw-bold">Simpan Properti</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection