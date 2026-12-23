<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatStiker extends Model
{
    use HasFactory;

    protected $table = 'chat_stiker';

    protected $fillable = [
        'user_id',
        'nama_file',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}