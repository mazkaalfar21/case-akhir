<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Agenda;
use Illuminate\Support\Facades\Auth;
use App\Exports\AgendaExport;
use Maatwebsite\Excel\Facades\Excel;

/**
 * AgendaController
 * 
 * Controller untuk mengelola CRUD (Create, Read, Update, Delete) agenda
 * Hanya admin yang bisa mengakses controller ini
 */
class AgendaController extends Controller
{
    /**
     * index()
     * 
     * Menampilkan daftar semua agenda yang sudah dibuat
     * 
     * Alur:
     * 1. Ambil semua data agenda dari database dengan relasi user (pembuat)
     * 2. Urutkan berdasarkan tanggal dibuat terbaru
     * 3. Kirim data ke view admin.agenda.index untuk ditampilkan dalam tabel
     * 
     * @return \Illuminate\View\View view dengan daftar semua agenda
     */
    public function index()
    {
        // Ambil semua agenda dengan relasi user dan urutkan terbaru
        $agenda = Agenda::with('user')
            ->latest()
            ->get();

        // Kirim data agenda ke view untuk ditampilkan
        return view('admin.agenda.index', compact('agenda'));
    }

    /**
     * create()
     * 
     * Menampilkan form untuk membuat agenda baru
     * 
     * Alur:
     * 1. Load view form kosong (admin.agenda.create)
     * 2. User mengisi form dan submit
     * 
     * @return \Illuminate\View\View view form buat agenda
     */
    public function create()
    {
        // Tampilkan form kosong untuk input agenda baru
        return view('admin.agenda.create');
    }

    /**
     * store()
     * 
     * Menyimpan data agenda baru ke database
     * 
     * Alur:
     * 1. Validasi input dari form (judul, deskripsi, tanggal, lokasi)
     * 2. Validasi tanggal_selesai harus lebih besar dari tanggal_mulai
     * 3. Buat record baru di tabel agenda dengan user_id dari session login
     * 4. Redirect ke halaman daftar agenda dengan pesan sukses
     * 
     * @param Request $request data dari form (judul, deskripsi, tanggal_mulai, tanggal_selesai, lokasi)
     * @return \Illuminate\Http\RedirectResponse redirect ke index dengan pesan sukses
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'judul' => 'required|max:255',           // Judul harus diisi, maksimal 255 karakter
            'deskripsi' => 'required',                // Deskripsi harus diisi
            'tanggal_mulai' => 'required|date',       // Tanggal mulai harus format date
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',  // Tanggal selesai harus setelah mulai
            'lokasi' => 'required'                    // Lokasi harus diisi
        ]);

        // Buat record agenda baru di database
        Agenda::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'lokasi' => $request->lokasi,
            'user_id' => Auth::id(),  // ID user yang login (pembuat agenda)
        ]);

        // Redirect ke daftar agenda dengan pesan sukses
        return redirect()->route('admin.agenda.index')
            ->with('success', 'Agenda berhasil dibuat!');
    }

    /**
     * show()
     * 
     * Menampilkan detail agenda yang dipilih
     * 
     * Alur:
     * 1. Ambil 1 agenda berdasarkan ID (auto inject oleh Laravel)
     * 2. Kirim data agenda ke view untuk ditampilkan lengkap
     * 
     * @param Agenda $agenda object agenda yang dipilih (parameter binding)
     * @return \Illuminate\View\View view detail agenda
     */
    public function show(Agenda $agenda)
    {
        // Tampilkan detail agenda yang dipilih
        return view('admin.agenda.show', compact('agenda'));
    }

    /**
     * edit()
     * 
     * Menampilkan form untuk mengedit agenda yang dipilih
     * 
     * Alur:
     * 1. Ambil 1 agenda berdasarkan ID (auto inject oleh Laravel)
     * 2. Load form edit dengan data agenda yang sudah terisi
     * 3. User ubah data dan submit
     * 
     * @param Agenda $agenda object agenda yang akan diedit (parameter binding)
     * @return \Illuminate\View\View view form edit agenda
     */
    public function edit(Agenda $agenda)
    {
        // Tampilkan form edit dengan data agenda yang sudah terisi
        return view('admin.agenda.edit', compact('agenda'));
    }

    /**
     * update()
     * 
     * Menyimpan perubahan data agenda ke database
     * 
     * Alur:
     * 1. Validasi input dari form (sama seperti store)
     * 2. Update record agenda dengan data baru
     * 3. Redirect ke halaman daftar agenda dengan pesan sukses
     * 
     * @param Request $request data yang diubah dari form
     * @param Agenda $agenda object agenda yang akan diupdate (parameter binding)
     * @return \Illuminate\Http\RedirectResponse redirect ke index dengan pesan sukses
     */
    public function update(Request $request, Agenda $agenda)
    {
        // Validasi input dari form
        $request->validate([
            'judul' => 'required|max:255',           // Judul harus diisi, maksimal 255 karakter
            'deskripsi' => 'required',                // Deskripsi harus diisi
            'tanggal_mulai' => 'required|date',       // Tanggal mulai harus format date
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',  // Tanggal selesai harus setelah mulai
            'lokasi' => 'required'                    // Lokasi harus diisi
        ]);

        // Update data agenda di database
        $agenda->update([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'lokasi' => $request->lokasi,
        ]);

        // Redirect ke daftar agenda dengan pesan sukses
        return redirect()->route('admin.agenda.index')
            ->with('success', 'Agenda berhasil diperbarui!');
    }

    /**
     * destroy()
     * 
     * Menghapus agenda dari database
     * 
     * Alur:
     * 1. Ambil 1 agenda berdasarkan ID (auto inject oleh Laravel)
     * 2. Hapus record agenda dari database
     * 3. Redirect ke halaman daftar agenda dengan pesan sukses
     * 
     * @param Agenda $agenda object agenda yang akan dihapus (parameter binding)
     * @return \Illuminate\Http\RedirectResponse redirect ke index dengan pesan sukses
     */
    public function destroy(Agenda $agenda)
    {
        // Hapus record agenda dari database
        $agenda->delete();

        // Redirect ke daftar agenda dengan pesan sukses
        return redirect()->route('admin.agenda.index')
            ->with('success', 'Agenda berhasil dihapus!');
    }

    public function export()
    {
        return Excel::download(new AgendaExport, 'agenda.xlsx');
    }

    public function trash()
    {
        $agenda = Agenda::onlyTrashed()->get();
        return view('admin.agenda.trash', compact('agenda'));
    }

    // Restore artikel dari trash
    public function restore($id)
    {
        $agenda = Agenda::onlyTrashed()->find($id);
        if ($agenda) {
            $agenda->restore();
            return redirect()->route('admin.agenda.index')->with('success', 'Data agenda berhasil dikembalikan!');
        }

        return redirect()->route('admin.agenda.index')->with('error', 'Agenda tidak ditemukan.');
    }

    // Hapus artikel secara permanen
    public function deletePermanent($id)
    {
        $agenda = Agenda::onlyTrashed()->find($id);
        if ($agenda) {
            $agenda->forceDelete();
            return redirect()->back()->with('success', 'Data agendal berhasil dihapus permanen!');
        }

        return redirect()->back()->with('error', 'Agenda tidak ditemukan.');
    }
}
