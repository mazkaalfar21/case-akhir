<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\Agenda;
use App\Models\Artikel;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'pengaduan_menunggu' => Pengaduan::where('status', 'menunggu')->count(),
            'pengaduan_diproses' => Pengaduan::where('status', 'diproses')->count(),
            'pengaduan_selesai' => Pengaduan::where('status', 'selesai')->count(),
            'total_pengaduan' => Pengaduan::count(),
            'agenda_aktif' => Agenda::where('tanggal_selesai', '>=', now())->count(),
            'artikel_published' => Artikel::where('status', 'published')->count(),
        ];

        $pengaduan_terbaru = Pengaduan::with('user')
            ->latest()
            ->take(5)
            ->get();

        $agenda_terbaru = Agenda::where('tanggal_selesai', '>=', now())
            ->orderBy('tanggal_mulai', 'asc')
            ->take(5)
            ->get();

        return view('petugas.dashboard', compact('stats', 'pengaduan_terbaru', 'agenda_terbaru'));
    }
}
