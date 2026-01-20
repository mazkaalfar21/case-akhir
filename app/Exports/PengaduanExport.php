<?php

namespace App\Exports;

use App\Models\Pengaduan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PengaduanExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Pengaduan::with('user')
            ->select(
                'pengaduan_id',
                'user_id',
                'judul',
                'isi',
                'lampiran',
                'status',
                'tanggal_pengaduan',
                'tindak_lanjut',
                'kode_tracking',
                'catatan_tindak_lanjut'
            )
            ->get()
            ->map(function ($p) {
                return [
                    'ID' => $p->pengaduan_id,
                    'Judul' => $p->judul,
                    'Isi Pengaduan' => $p->isi,
                    'Lampiran' => $p->lampiran ?? '-',
                    'Status' => $p->status,
                    'Tanggal Pengaduan' => $p->tanggal_pengaduan?->format('Y-m-d H:i'),
                    'Tanggal Tindak Lanjut' => $p->tindak_lanjut?->format('Y-m-d H:i') ?? '-',
                    'Kode Tracking' => $p->kode_tracking,
                    'Catatan Tindak Lanjut' => $p->catatan_tindak_lanjut ?? '-',
                    'Pelapor' => $p->user?->nama ?? '-',
                ];
            });
    }

    public function headings(): array
    {
        return [
            'ID Pengaduan',
            'Judul',
            'Isi Pengaduan',
            'Lampiran',
            'Status',
            'Tanggal Pengaduan',
            'Tanggal Tindak Lanjut',
            'Kode Tracking',
            'Catatan Tindak Lanjut',
            'Pelapor',
        ];
    }
}
