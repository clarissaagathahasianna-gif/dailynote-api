<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Catatan extends Model
{
    // Nama tabel di Supabase adalah "catatan" (bukan bentuk jamak "catatans")
    protected $table = 'catatan';

    protected $fillable = ['judul', 'isi', 'tanggal', 'kategori'];

    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
