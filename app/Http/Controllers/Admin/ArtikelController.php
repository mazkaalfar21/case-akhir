<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Artikel;
use App\Models\Kategori;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Exports\ArtikelExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ArtikelController extends Controller
{
    // Tampilkan daftar artikel
    public function index()
    {
        $artikel = Artikel::with(['user', 'kategori'])->latest()->get();
        return view('admin.artikel.index', compact('artikel'));
    }

    // Form tambah artikel
    public function create()
    {
        $kategori = Kategori::all();
        return view('admin.artikel.create', compact('kategori'));
    }

    // Simpan artikel baru
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'konten' => 'required',
            'kategori_id' => 'required|exists:kategori,kategori_id',
            'status' => 'required|in:draft,published',
            'lampiran' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        $data = [
            'judul' => $request->judul,
            'konten' => $request->konten,
            'tanggal_posting' => now(),
            'status' => $request->status,
            'user_id' => Auth::id(),
            'kategori_id' => $request->kategori_id,
        ];

        if ($request->hasFile('lampiran')) {
            $path = $request->file('lampiran')->store('lampiran', 'public');
            $data['lampiran'] = $path;
        }

        Artikel::create($data);

        return redirect()->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil dibuat!');
    }

    // Tampilkan detail artikel
    public function show(Artikel $artikel)
    {
        return view('admin.artikel.show', compact('artikel'));
    }

    // Form edit artikel
    public function edit(Artikel $artikel)
    {
        $kategori = Kategori::all();
        return view('admin.artikel.edit', compact('artikel', 'kategori'));
    }

    // Update artikel
    public function update(Request $request, Artikel $artikel)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'konten' => 'required',
            'kategori_id' => 'required|exists:kategori,kategori_id',
            'status' => 'required|in:draft,published',
            'lampiran' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        $artikel->update([
            'judul' => $request->judul,
            'konten' => $request->konten,
            'status' => $request->status,
            'kategori_id' => $request->kategori_id,
        ]);

        if ($request->hasFile('lampiran')) {
            if ($artikel->lampiran && Storage::disk('public')->exists($artikel->lampiran)) {
                Storage::disk('public')->delete($artikel->lampiran);
            }
            $path = $request->file('lampiran')->store('lampiran', 'public');
            $artikel->update(['lampiran' => $path]);
        }

        return redirect()->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil diperbarui!');
    }

    // Hapus artikel
    public function destroy(Artikel $artikel)
    {
        if ($artikel->lampiran && Storage::disk('public')->exists($artikel->lampiran)) {
            Storage::disk('public')->delete($artikel->lampiran);
        }

        $artikel->delete();

        return redirect()->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil dihapus!');
    }

    // Export Excel
    public function export()
    {
        return Excel::download(new ArtikelExport, 'artikel.xlsx');
    }

    public function exportPdf()
    {
        $artikel = Artikel::with(['user', 'kategori'])->latest()->get(); // ambil semua artikel
        $pdf = Pdf::loadView('admin.artikel.export-pdf', compact('artikel')) // buat view khusus PDF
            ->setPaper('a4')
            ->setOption('isHtml5ParserEnabled', true);

        return $pdf->download('artikel-' . date('Y-m-d') . '.pdf');
    }


    public function trash()
    {
        $artikel = Artikel::onlyTrashed()->get();
        return view('admin.artikel.trash', compact('artikel'));
    }

    // Restore artikel dari trash
    public function restore($id)
    {
        $artikel = Artikel::onlyTrashed()->find($id);
        if ($artikel) {
            $artikel->restore();
            return redirect()->route('admin.artikel.index')->with('success', 'Data artikel berhasil dikembalikan!');
        }

        return redirect()->route('admin.artikel.index')->with('error', 'Artikel tidak ditemukan.');
    }

    // Hapus artikel secara permanen
    public function deletePermanent($id)
    {   
        $artikel = Artikel::onlyTrashed()->find($id);
        if ($artikel) {
            $artikel->forceDelete();
            return redirect()->back()->with('success', 'Data artikel berhasil dihapus permanen!');
        }

        return redirect()->back()->with('error', 'Artikel tidak ditemukan.');
    }
}
