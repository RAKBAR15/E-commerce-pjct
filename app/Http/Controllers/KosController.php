<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kos;

class KosController extends Controller
{
    public function index(Request $request)
    {
        // Query dasar: Kos yang belum dibooking (pending/disetujui)
        $query = \App\Models\Kos::whereDoesntHave('bookings', function ($q) {
            $q->whereIn('status', ['pending', 'disetujui']);
        });

        // Filter berdasarkan Tipe Sewa (Harian/Bulanan)
        if ($request->has('tipe') && $request->tipe != '') {
            $query->where('tipe_sewa', $request->tipe);
        }

        // Filter berdasarkan Nama Kos atau Alamat
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_kos', 'like', "%$search%")
                    ->orWhere('alamat', 'like', "%$search%");
            });
        }

        $semua_kos = $query->latest()->get();

        return view('home', compact('semua_kos'));
    }

    public function show($id)
    {
        $kos = Kos::with('fasilitas')->findOrFail($id);
        return view('kos_detail', compact('kos'));
    }
}
