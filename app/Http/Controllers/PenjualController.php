<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\Kos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenjualController extends Controller
{
    public function dashboard()
    {
        // Gunakan Auth::id() untuk memastikan kita mengambil ID user yang sedang login
        // Pastikan kolom di tabel 'kos' namanya benar 'id_user'
        $total_kos = Kos::where('id_user', Auth::id())->count();

        return view('penjual.dashboard', compact('total_kos'));
    }

    public function create()
    {
        // Gunakan try-catch atau check jika tabel fasilitas ada isinya
        $fasilitas = Fasilitas::all();
        return view('penjual.tambah_kos', compact('fasilitas'));
    }

    public function data_kos()
    {
        $data_kos = Kos::where('id_user', Auth::id())->get();
        return view('penjual.data_kos', compact('data_kos'));
    }

    public function destroy($id)
    {
        // Gunakan id_kos sesuai primary key yang kita set di Model
        $kos = Kos::where('id_kos', $id)->where('id_user', Auth::id())->firstOrFail();

        if ($kos->foto && file_exists(public_path('uploads/kos/' . $kos->foto))) {
            unlink(public_path('uploads/kos/' . $kos->foto));
        }

        $kos->delete();

        return back()->with('success', 'Data kos berhasil dihapus!');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kos' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'alamat' => 'required',
            'tipe_sewa' => 'required', // Tambahkan validasi tipe sewa
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $nama_foto = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $nama_foto = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/kos'), $nama_foto);
        }

        // Simpan ke database
        $kos = Kos::create([
            'nama_kos' => $request->nama_kos,
            'alamat' => $request->alamat,
            'harga' => $request->harga,
            'tipe_sewa' => $request->tipe_sewa,
            'deskripsi' => $request->deskripsi,
            'foto' => $nama_foto,
            'id_user' => Auth::id(), // Pastikan kolom id_user ada di fillable Model Kos
        ]);



        // Simpan Fasilitas jika tabel pivot kos_fasilitas sudah ada
        if ($request->has('fasilitas') && method_exists($kos, 'fasilitas')) {
            $kos->fasilitas()->attach($request->fasilitas);
        }

        return redirect()->route('penjual.dashboard')->with('success', 'Kos berhasil dipublikasikan!');
    }

    public function pesanan()
    {
        // Mengambil semua booking yang masuk ke kos-kos milik penjual yang sedang login
        $pesanan = \App\Models\Booking::whereHas('kos', function ($query) {
            $query->where('id_user', auth::id());
        })->with(['kos', 'user'])->latest()->get();

        return view('penjual.pesanan', compact('pesanan'));
    }

    public function konfirmasiBooking($id, $status)
    {
        $booking = \App\Models\Booking::findOrFail($id);

        // Pastikan penjual hanya bisa mengonfirmasi booking untuk kos miliknya
        $booking->update(['status' => $status]);

        return redirect()->back()->with('success', 'Status booking berhasil diperbarui!');
    }
}
