<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengaduan extends Model
{
    protected $fillable = ['judul', 'isi', 'gambar', 'user_id', 'tanggal', 'lokasi', 'instansi', 'kategori', 'instansi_judicial'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tanggapan(): HasMany
    {
        return $this->hasMany(Tanggapan::class);
    }
}
