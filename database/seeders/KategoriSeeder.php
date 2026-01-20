<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    public function run()
    {
        Kategori::where('nama_kategori', 'Berita Sosial')->delete();
        Kategori::where('nama_kategori', 'Program Bantuan')->delete();
        Kategori::where('nama_kategori', 'Kegiatan Masyarakat')->delete();

        Kategori::create([
            'nama_kategori' => 'Berita Sosial',
            'deskripsi' => 'Berita tentang kegiatan sosial masyarakat',
            'slug' => 'berita-sosial'
        ]);

        Kategori::create([
            'nama_kategori' => 'Program Bantuan', 
            'deskripsi' => 'Informasi program bantuan sosial pemerintah',
            'slug' => 'program-bantuan'
        ]);

        Kategori::create([
            'nama_kategori' => 'Kegiatan Masyarakat',
            'deskripsi' => 'Kegiatan dan event masyarakat',
            'slug' => 'kegiatan-masyarakat'
        ]);

        Kategori::create([
            'nama_kategori' => 'Pengumuman',
            'deskripsi' => 'Pengumuman penting untuk masyarakat',
            'slug' => 'pengumuman'
        ]);

        $this->command->info('✅ Kategori sample berhasil dibuat!');
    }
}