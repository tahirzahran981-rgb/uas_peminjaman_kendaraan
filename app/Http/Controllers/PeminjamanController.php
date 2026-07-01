<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function index()
    {
        // Menampilkan data peminjaman beserta relasi user dan kendaraannya
        $peminjamans = Peminjaman::with(['user', 'kendaraan'])->get();
        return view('peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        // Hanya mengambil kendaraan yang statusnya 'Tersedia'
        $kendaraans = Kendaraan::where('status', 'Tersedia')->get();
        return view('peminjaman.create', compact('kendaraans'));
    }

    public function store(Request $request)
    {
        // Validasi Input Form
        $request->validate([
            'kendaraan_id' => 'required|exists:kendaraans,id',
            'tanggal_pinjam' => 'required|date',
        ]);

        // Buat data peminjaman baru berdasarkan user yang login (Session & Auth)
        Peminjaman::create([
            'user_id' => Auth::id(),
            'kendaraan_id' => $request->kendaraan_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'status_kembali' => 'Dipinjam',
        ]);

        // Ubah status kendaraan menjadi Dipinjam
        Kendaraan::where('id', $request->kendaraan_id)->update(['status' => 'Dipinjam']);

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dicatat.');
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        // Fitur pengembalian kendaraan
        $peminjaman->update(['status_kembali' => 'Kembali']);
        
        // Kembalikan status kendaraan menjadi Tersedia
        Kendaraan::where('id', $peminjaman->kendaraan_id)->update(['status' => 'Tersedia']);

        return redirect()->route('peminjaman.index')->with('success', 'Kendaraan telah dikembalikan.');
    }
}