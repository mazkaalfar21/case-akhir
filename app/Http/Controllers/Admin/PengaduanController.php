<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengaduan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Exports\PengaduanExport;
use Maatwebsite\Excel\Facades\Excel;

class PengaduanController extends Controller
{
    /**
     * Menampilkan semua pengaduan
     */
    public function index()
    {
        $pengaduan = Pengaduan::with('user')->latest()->get();
        return view('admin.pengaduan.index', compact('pengaduan'));
    }

    /**
     * Form buat pengaduan
     */
    public function create()
    {
        return view('admin.pengaduan.create');
    }

    /**
     * Simpan pengaduan baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'isi' => 'required',
            'lampiran' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        $path = null;

        // Simpan lampiran jika ada
        if ($request->hasFile('lampiran')) {
            $path = $request->file('lampiran')->store('lampiran', 'public');
        }

        Pengaduan::create([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'user_id' => Auth::id(),
            'tanggal_pengaduan' => now(),
            'status' => 'menunggu',
            'lampiran' => $path
        ]);

        return redirect()->route('admin.pengaduan.index')
            ->with('success', 'Pengaduan berhasil dikirim!');
    }

    /**
     * Detail pengaduan
     */
    public function show(Pengaduan $pengaduan)
    {
        return view('admin.pengaduan.show', compact('pengaduan'));
    }

    /**
     * Form edit pengaduan
     */
    public function edit(Pengaduan $pengaduan)
    {
        return view('admin.pengaduan.edit', compact('pengaduan'));
    }

    /**
     * Update pengaduan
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

        // Set tanggal tindak lanjut hanya sekali
        if ($request->status === 'selesai' && $pengaduan->status !== 'selesai') {
            $updateData['tindak_lanjut'] = now();
        }

        // Update data utama
        $pengaduan->update($updateData);

        // Update file lampiran jika ada file baru
        if ($request->hasFile('lampiran')) {

            // Hapus lampiran lama
            if ($pengaduan->lampiran && Storage::disk('public')->exists($pengaduan->lampiran)) {
                Storage::disk('public')->delete($pengaduan->lampiran);
            }

            // Simpan lampiran baru
            $path = $request->file('lampiran')->store('lampiran', 'public');

            $pengaduan->update(['lampiran' => $path]);
        }

        return redirect()->route('admin.pengaduan.index')
            ->with('success', 'Pengaduan berhasil diperbarui!');
    }

    /**
     * Hapus pengaduan
     */
    public function destroy(Pengaduan $pengaduan)
    {
        // Hapus file dari storage
        if ($pengaduan->lampiran && Storage::disk('public')->exists($pengaduan->lampiran)) {
            Storage::disk('public')->delete($pengaduan->lampiran);
        }

        $pengaduan->delete();

        return redirect()->route('admin.pengaduan.index')
            ->with('success', 'Pengaduan berhasil dihapus!');
    }

    /**
     * Update status cepat
     */
    public function updateStatus(Request $request, Pengaduan $pengaduan)
    {
        $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai'
        ]);

        $updateData = [
            'status' => $request->status
        ];

        if ($request->status === 'selesai') {
            $updateData['tindak_lanjut'] = now();
        }

        $pengaduan->update($updateData);

        return redirect()->back()->with('success', 'Status pengaduan berhasil diperbarui!');
    }

    /**
     * Export Excel
     */
    public function export()
    {
        return Excel::download(new PengaduanExport, 'pengaduan.xlsx');
    }

    public function trash()
    {
        $pengaduan = pengaduan::onlyTrashed()->get();
        return view('admin.pengaduan.trash', compact('pengaduan'));
    }

    // Restore pengaduan dari trash
    public function restore($id)
    {
        $pengaduan = pengaduan::onlyTrashed()->find($id);
        if ($pengaduan) {
            $pengaduan->restore();
            return redirect()->route('admin.pengaduan.index')->with('success', 'Data pengaduan berhasil dikembalikan!');
        }

        return redirect()->route('admin.pengaduan.index')->with('error', 'pengaduan tidak ditemukan.');
    }

    // Hapus pengaduan secara permanen
    public function deletePermanent($id)
    {
        $pengaduan = pengaduan::onlyTrashed()->find($id);
        if ($pengaduan) {
            $pengaduan->forceDelete();
            return redirect()->back()->with('success', 'Data pengaduan berhasil dihapus permanen!');
        }

        return redirect()->back()->with('error', 'pengaduan tidak ditemukan.');
    }
}
