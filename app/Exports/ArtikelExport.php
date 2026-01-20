<?php

namespace App\Exports;

use App\Models\Artikel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ArtikelExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Artikel::with(['user', 'kategori'])
            ->select('artikel_id', 'judul', 'konten', 'tanggal_posting', 'status', 'user_id', 'kategori_id')
            ->get()
            ->map(function ($a) {
                return [
                    'ID' => $a->artikel_id,
                    'Judul' => $a->judul,
                    'Konten' => $a->konten,
                    'Tanggal Posting' => $a->tanggal_posting?->format('Y-m-d'),
                    'Status' => $a->status,
                    'Penulis' => $a->user?->name ?? '-',
                    'Kategori' => $a->kategori?->nama_kategori ?? '-'
                ];
            });
    }

    public function headings(): array
    {
        return [
            'ID Artikel',
            'Judul',
            'Konten',
            'Tanggal Posting',
            'Status',
            'Penulis',
            'Kategori',
        ];
    }
}
