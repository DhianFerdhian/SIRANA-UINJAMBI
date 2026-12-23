<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    use HasFactory;

    protected $table = 'chat';

    protected $fillable = [
        'sender_id',
        'receiver_id',
        'admin_id',
        'pesan',
        'file',
        'file_type',
        'is_read',
        'dihapus',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'dihapus' => 'boolean',
    ];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}