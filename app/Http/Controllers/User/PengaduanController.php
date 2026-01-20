<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use Illuminate\Support\Str;

class PengaduanController extends Controller
{
    public function index()
    {
        $pengaduan = Pengaduan::latest()->get();
        return view('pengaduan.index', compact('pengaduan'));
    }

    public function create()
    {
        return view('pengaduan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'isi_laporan' => 'required',
        ]);

        $kodeTracking = 'TRK-' . strtoupper(Str::random(8));

        Pengaduan::create([
            'isi_laporan'      => $request->isi_laporan,
            'status'           => 'menunggu',
            'kode_tracking'    => $kodeTracking,
        ]);

        return redirect()->route('pengaduan.index')
            ->with('success', "Pengaduan berhasil ditambahkan! Kode Tracking: $kodeTracking");
    }

    public function tracking(Request $request)
    {
        $tracking = Pengaduan::where('kode_tracking', $request->kode_tracking)->first();

        return view('pengaduan.tracking', compact('tracking'));
    }
}
