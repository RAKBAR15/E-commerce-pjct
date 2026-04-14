@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h3 class="fw-bold mb-4">Daftar Pesanan Masuk</h3>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Penyewa</th>
                        <th>Kos</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pesanan as $p)
                    <tr>
                        <td>{{ $p->user->nama }}</td>
                        <td>{{ $p->kos->nama_kos }}</td>
                        <td>{{ $p->created_at->format('d M Y') }}</td>
                        <td>
                            <span class="badge rounded-pill {{ $p->status == 'pending' ? 'bg-warning text-dark' : ($p->status == 'disetujui' ? 'bg-success' : 'bg-danger') }}">
                                {{ ucfirst($p->status) }}
                            </span>
                        </td>
                        <td>
                            @if($p->status == 'pending')
                            <form action="{{ route('penjual.konfirmasi_booking', [$p->id, 'disetujui']) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-success btn-sm">Setujui</button>
                            </form>
                            <form action="{{ route('penjual.konfirmasi_booking', [$p->id, 'ditolak']) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-danger btn-sm">Tolak</button>
                            </form>
                            @else
                            <span class="text-muted small">Selesai</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection