<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ujian extends Model
{
    protected $table = 'ujians';

    protected $fillable = [
        'guru_id',
        'kelas_id',
        'mata_pelajaran_id',
        'judul',
        'deskripsi',
        'tanggal_mulai',
        'durasi',
        'status',
        'require_exambro',
        'max_toleransi_keluar',
    ];

    protected $casts = [
        'tanggal_mulai' => 'datetime',
        'require_exambro' => 'boolean',
    ];

    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function mapel(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    public function soals(): HasMany
    {
        return $this->hasMany(UjianSoal::class, 'ujian_id');
    }

    public function ujianSiswas(): HasMany
    {
        return $this->hasMany(UjianSiswa::class, 'ujian_id');
    }
}
