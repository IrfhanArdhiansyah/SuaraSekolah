<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'user_id',
    'kategori_id',
    'judul',
    'lokasi',
    'isi_aspirasi',
    'foto',
    'tanggal',
    'status',
    'tanggapan',
])]
class Aspirasi extends Model
{
    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    public function penilaian(): HasOne
    {
        return $this->hasOne(PenilaianAspirasi::class);
    }

    public function penugasan(): HasOne
    {
        return $this->hasOne(PenugasanAspirasi::class, 'aspirasi_id')->latestOfMany('id');
    }
}
