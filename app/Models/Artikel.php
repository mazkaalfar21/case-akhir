<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; 

class Artikel extends Model
{
    use HasFactory, SoftDeletes;

    protected $primaryKey = 'artikel_id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $table = 'artikel';

    protected $fillable = [
        'judul',
        'konten',
        'tanggal_posting',
        'status',
        'lampiran',
        'user_id',
        'kategori_id'
    ];

    protected $casts = [
        'tanggal_posting' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
}
