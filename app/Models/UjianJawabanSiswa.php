<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UjianJawabanSiswa extends Model
{
    protected $table = 'ujian_jawaban_siswas';

    protected $fillable = [
        'ujian_siswa_id',
        'ujian_soal_id',
        'jawaban',
    ];

    public function ujianSiswa(): BelongsTo
    {
        return $this->belongsTo(UjianSiswa::class, 'ujian_siswa_id');
    }

    public function soal(): BelongsTo
    {
        return $this->belongsTo(UjianSoal::class, 'ujian_soal_id');
    }
}
