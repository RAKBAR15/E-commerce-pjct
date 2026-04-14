<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;

class PenyewaController extends Controller
{
    public function dashboard()
    {
        // Hitung booking yang masih pending (Booking Aktif)
        $bookingAktif = \App\Models\Booking::where('id_user', auth::id())
            ->where('status', 'pending')
            ->count();

        // Hitung booking yang sudah disetujui (Total Riwayat)
        $totalRiwayat = \App\Models\Booking::where('id_user', auth::id())
            ->where('status', 'disetujui')
            ->count();

        return view('penyewa.dashboard', compact('bookingAktif', 'totalRiwayat'));
    }

    public function booking()
    {
        $bookings = Booking::with('kos')
            ->where('id_user', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('penyewa.booking', compact('bookings'));
    }

    public function storeBooking($id_kos)
    {
        // Simpan data booking baru
        Booking::create([
            'id_user' => Auth::id(),
            'id_kos' => $id_kos,
            'status' => 'pending'
        ]);

        return redirect()->route('penyewa.booking')->with('success', 'Booking berhasil diajukan! Menunggu konfirmasi pemilik.');
    }
}
