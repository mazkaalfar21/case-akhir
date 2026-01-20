<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Pengaduan extends Model
{
    use HasFactory, SoftDeletes;

    protected $primaryKey = 'pengaduan_id';

    protected $table = 'pengaduan';

    protected $fillable = [
        'user_id',
        'judul',
        'isi',
        'lampiran',
        'status',
        'tanggal_pengaduan',
        'tindak_lanjut',
        'kode_tracking',
        'catatan_tindak_lanjut'
    ];

    protected $casts = [
        'tanggal_pengaduan' => 'datetime',
        'tindak_lanjut' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function getDetailUrl()
    {
        return route('pengaduan.detail', $this->kode_tracking);
    }

    /**
     * Check if complaint has follow-up notes
     */
    public function hasCatatanTindakLanjut()
    {
        return !empty($this->catatan_tindak_lanjut);
    }

    /**
     * Get formatted creation date
     */
    public function getTanggalDibuat()
    {
        return $this->tanggal_pengaduan->format('d M Y');
    }

    public static function generateKodeTracking()
    {
        do {
            $kode = 'PGD-' . date('Ymd') . '-' . strtoupper(Str::random(6));
        } while (self::where('kode_tracking', $kode)->exists());

        return $kode;
    }

    public function getStatusColor()
    {
        return match ($this->status) {
            'menunggu' => 'secondary',
            'diproses' => 'warning',
            'selesai' => 'success',
            default => 'secondary'
        };
    }

    public function getStatusIcon()
    {
        return match ($this->status) {
            'menunggu' => '⏳',
            'diproses' => '🔄',
            'selesai' => '✅',
            default => '📝'
        };
    }
}
