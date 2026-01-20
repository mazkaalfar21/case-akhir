<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengaduan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class PengaduanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pengaduan = Pengaduan::with('user')
            ->latest()
            ->get();

        return view('petugas.pengaduan.index', compact('pengaduan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('petugas.pengaduan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'isi' => 'required',
            'lampiran' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        // Simpan lampiran jika ada
        $lampiranPath = null;

        if ($request->hasFile('lampiran')) {
            $lampiranPath = $request->file('lampiran')->store(
                'lampiran',
                'public'
            );
        }

        // Simpan pengaduan
        Pengaduan::create([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'user_id' => Auth::id(),
            'tanggal_pengaduan' => now(),
            'status' => 'menunggu',
            'lampiran' => $lampiranPath, // <── simpan path lampiran di database
        ]);

        return redirect()->route('petugas.pengaduan.index')
            ->with('success', 'Pengaduan berhasil dibuat!');
    }


    /**
     * Display the specified resource.
     */
    public function show(Pengaduan $pengaduan)
    {
        return view('petugas.pengaduan.show', compact('pengaduan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pengaduan $pengaduan)
    {
        return view('petugas.pengaduan.edit', compact('pengaduan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pengaduan $pengaduan)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'isi' => 'required',
            'status' => 'required|in:menunggu,diproses,selesai',
            'catatan_tindak_lanjut' => 'nullable|string',
            'lampiran' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        $updateData = [
            'judul' => $request->judul,
            'isi' => $request->isi,
            'status' => $request->status,
            'catatan_tindak_lanjut' => $request->catatan_tindak_lanjut,
        ];

        // Jika status selesai, set tanggal tindak lanjut
        if ($request->status == 'selesai' && $pengaduan->status != 'selesai') {
            $updateData['tindak_lanjut'] = now();
        }

        $pengaduan->update($updateData);

        if ($request->hasFile('lampiran')) {
            if ($pengaduan->lampiran) {
                Storage::disk('public')->delete($pengaduan->lampiran);
            }

            $path = $request->file('lampiran')->store('lampiran', 'public');
            $pengaduan->update(['lampiran' => $path]);
        }

        return redirect()->route('petugas.pengaduan.index')
            ->with('success', 'Pengaduan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        // Cari pengaduan berdasarkan ID
        $pengaduan = \App\Models\Pengaduan::findOrFail($id);

        // Hapus pengaduan
        $pengaduan->delete();

        // Redirect kembali ke index dengan pesan sukses
        return redirect()->route('petugas.pengaduan.index')
            ->with('success', 'Pengaduan berhasil dihapus.');
    }
}
