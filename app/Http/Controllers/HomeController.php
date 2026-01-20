<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artikel;
use App\Models\Agenda;
use App\Models\Kategori;
use App\Models\Pengaduan;
// use App\Models\User;
// use Illuminate\Support\Str;
// use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $artikel = Artikel::where('status', 'published')
            ->with(['user', 'kategori'])
            ->orderBy('tanggal_posting', 'desc')
            ->take(6)
            ->get();

        $agenda = Agenda::where('tanggal_mulai', '>=', now())
            ->orderBy('tanggal_mulai', 'asc')
            ->take(4)
            ->get();

        $kategori = Kategori::withCount(['artikel' => function ($query) {
            $query->where('status', 'published');
        }])->get();

        return view('home', compact('artikel', 'agenda', 'kategori'));
    }

    public function artikel()
    {
        $artikel = Artikel::where('status', 'published')
            ->with(['user', 'kategori'])
            ->orderBy('tanggal_posting', 'desc')
            ->paginate(9);

        $kategori = Kategori::withCount(['artikel' => function ($query) {
            $query->where('status', 'published');
        }])->get();

        return view('frontend.artikel.index', compact('artikel', 'kategori'));
    }

    public function showArtikel($id)
    {
        $artikel = Artikel::where('status', 'published')
            ->with(['user', 'kategori'])
            ->findOrFail($id);

        $sessionKey = 'artikel_' . $artikel->artikel_id;
        if (!session()->has($sessionKey)) {
            $artikel->increment('views');
            session([$sessionKey => true]);
        }

        $related = Artikel::where('status', 'published')
            ->where('kategori_id', $artikel->kategori_id)
            ->where('artikel_id', '!=', $id)
            ->with(['user', 'kategori'])
            ->orderBy('tanggal_posting', 'desc')
            ->take(3)
            ->get();

        return view('frontend.artikel.show', compact('artikel', 'related'));
    }

    public function agenda()
    {
        $agenda = Agenda::where('tanggal_selesai', '>=', now())
            ->orderBy('tanggal_mulai', 'asc')
            ->paginate(10);

        $agenda_berlalu = Agenda::where('tanggal_selesai', '<', now())
            ->orderBy('tanggal_mulai', 'desc')
            ->paginate(10);

        return view('frontend.agenda.index', compact('agenda', 'agenda_berlalu'));
    }

    public function showAgenda($id)
    {
        $agenda = Agenda::with('user')->findOrFail($id);
        return view('frontend.agenda.show', compact('agenda'));
    }

    public function pengaduan()
    {
        return view('frontend.pengaduan.create');
    }

    public function storePengaduan(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'isi' => 'required',
            'lampiran' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        $user = Auth::user(); // USER SUDAH LOGIN

        $kodeTracking = Pengaduan::generateKodeTracking();

        $pengaduan = Pengaduan::create([
            'user_id' => $user->user_id,
            'judul' => $request->judul,
            'isi' => $request->isi,
            'lampiran' => $request->file('lampiran')
                ? $request->file('lampiran')->store('lampiran')
                : null,
            'kode_tracking' => $kodeTracking,
            'status' => 'menunggu',
            'tanggal_pengaduan' => now()
        ]);

        return redirect()->route('pengaduan.sukses', $kodeTracking);
    }


    public function terimakasihPengaduan()
    {
        return view('frontend.pengaduan.terimakasih');
    }

    public function artikelByKategori($slug)
    {
        $kategori = Kategori::where('slug', $slug)->firstOrFail();

        $artikel = Artikel::where('status', 'published')
            ->where('kategori_id', $kategori->kategori_id)
            ->with(['user', 'kategori'])
            ->orderBy('tanggal_posting', 'desc')
            ->paginate(9);

        $allKategori = Kategori::withCount(['artikel' => function ($query) {
            $query->where('status', 'published');
        }])->get();

        return view('frontend.artikel.kategori', compact('artikel', 'kategori', 'allKategori'));
    }

    // public function lacakPengaduan()
    // {
    //     return view('frontend.pengaduan.lacak');
    // }

    // public function prosesLacakPengaduan(Request $request)
    // {
    //     $request->validate([
    //         'kode_tracking' => 'required|exists:pengaduan,kode_tracking'
    //     ]);

    //     return redirect()->route('pengaduan.detail', $request->kode_tracking);
    // }

    // // FIXED: route detail /pengaduan/{kode_tracking}
    // public function detailPengaduan($kode_tracking)
    // {
    //     $pengaduan = Pengaduan::where('kode_tracking', $kode_tracking)
    //         ->with('user')
    //         ->firstOrFail();

    //     return view('frontend.pengaduan.detail', compact('pengaduan'));
    // }

    // public function searchArtikel(Request $request)
    // {
    //     $query = $request->get('q');

    //     $artikel = Artikel::where('status', 'published')
    //         ->where(function ($q2) use ($query) {
    //             $q2->where('judul', 'like', '%' . $query . '%')
    //                 ->orWhere('konten', 'like', '%' . $query . '%');
    //         })
    //         ->with(['user', 'kategori'])
    //         ->orderBy('tanggal_posting', 'desc')
    //         ->paginate(9);

    //     $kategori = Kategori::withCount(['artikel' => function ($query) {
    //         $query->where('status', 'published');
    //     }])->get();

    //     return view('frontend.artikel.search', compact('artikel', 'kategori', 'query'));
    // }

    // public function tentang()
    // {
    //     return view('frontend.tentang');
    // }
    // public function kontak()
    // {
    //     return view('frontend.kontak');
    // }
    // public function privacy()
    // {
    //     return view('frontend.privacy');
    // }
    // public function terms()
    // {
    //     return view('frontend.terms');
    // }
}
