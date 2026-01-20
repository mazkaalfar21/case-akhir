<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;


class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $primaryKey = 'user_id';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'role'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // =====================
    // Relations
    // =====================
    public function artikel()
    {
        return $this->hasMany(Artikel::class, 'user_id');
    }

    public function agenda()
    {
        return $this->hasMany(Agenda::class, 'user_id');
    }

    public function pengaduan()
    {
        return $this->hasMany(Pengaduan::class, 'user_id');
    }

    // =====================
    // Role Helpers
    // =====================
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isPetugas()
    {
        return $this->role === 'petugas';
    }

    public function getRoleBadge()
    {
        return match ($this->role) {
            'admin' => '<span class="badge bg-danger">Admin</span>',
            'petugas' => '<span class="badge bg-warning">Petugas</span>',
            default => '<span class="badge bg-secondary">User</span>'
        };
    }

    public function getCreatedDate()
    {
        return $this->created_at->format('d M Y');
    }

    // =====================
    // Count Helpers (FIX)
    // =====================
    public function getArtikelCount()
    {
        return $this->artikel()->count();
    }

    public function getAgendaCount()
    {
        return $this->agenda()->count();
    }

    public function getPengaduanCount()
    {
        return $this->pengaduan()->count();
    }
}
