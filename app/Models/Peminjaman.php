<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    protected $fillable = [
        'user_id',
        'ruangan_id',
        'barang_id',
        'jumlah_barang',
        'tanggal',
        'tanggal_selesai',
        'jam_mulai',
        'jam_selesai',
        'keperluan',
        'organisasi',
        'surat',
        'status',
        'status_pengembalian',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class, 'ruangan_id');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    /**
     * URL publik untuk file surat (disk: public).
     * Menggunakan asset() agar tidak tergantung facade Storage
     * dan terbaca oleh Intelephense.
     */
    public function getSuratUrlAttribute(): ?string
    {
        if (!$this->surat) {
            return null;
        }
        return asset('storage/' . ltrim($this->surat, '/'));
    }

    /**
     * Apakah surat berupa PDF?
     */
    public function getSuratIsPdfAttribute(): bool
    {
        return $this->surat && str_ends_with(strtolower($this->surat), '.pdf');
    }

    /**
     * Apakah surat berupa gambar?
     */
    public function getSuratIsImageAttribute(): bool
    {
        return $this->surat && (bool) preg_match('/\.(jpg|jpeg|png)$/i', $this->surat);
    }
}