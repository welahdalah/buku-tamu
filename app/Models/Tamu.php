<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tamu extends Model
{
    
    protected $table = 'tamus';

    protected $fillable = [
        'nama',
        'foto',
        'instansi',
        'alamat',
        'no_hp',
        'tujuan',
        'tgl_berkunjung',
        'ket',
        'gender',
        'rating_text', 
        'rating_pelayanan',
        'rating_fasilitas',
        'rating_kebersihan',
        'rating_average',
        'email',
        'check_out'
    ];

    protected $casts = [
        'tgl_berkunjung' => 'date',
        'check_out' => 'datetime',
    ];
}
