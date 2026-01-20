<?php

namespace App\Exports;

use App\Models\Agenda;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AgendaExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Agenda::with('user')
            ->select('agenda_id', 'judul', 'deskripsi', 'tanggal_mulai', 'tanggal_selesai', 'lokasi', 'user_id')
            ->get()
            ->map(function ($a) {
                return [
                    'ID' => $a->agenda_id,
                    'Judul' => $a->judul,
                    'Deskripsi' => $a->deskripsi,
                    'Tanggal Mulai' => $a->tanggal_mulai?->format('Y-m-d'),
                    'Tanggal Selesai' => $a->tanggal_selesai?->format('Y-m-d'),
                    'Lokasi' => $a->lokasi,
                    'Penanggung Jawab' => $a->user?->nama ?? '-',
                ];
            });
    }

    public function headings(): array
    {
        return [
            'ID Agenda',
            'Judul',
            'Deskripsi',
            'Tanggal Mulai',
            'Tanggal Selesai',
            'Lokasi',
            'Penanggung Jawab',
        ];
    }
}
