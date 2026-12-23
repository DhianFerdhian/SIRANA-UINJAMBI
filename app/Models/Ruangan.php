<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ruangan extends Model
{
    use HasFactory;

    protected $table = 'ruangan';

    protected $fillable = [
        'nama_ruangan',
        'kapasitas',
        'lokasi',
        'status',
        'foto',
        'khusus_pejabat',
        'urutan',
    ];

    protected $casts = [
        'khusus_pejabat' => 'boolean',
        'kapasitas' => 'integer',
        'urutan' => 'integer',
    ];

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'ruangan_id');
    }
}