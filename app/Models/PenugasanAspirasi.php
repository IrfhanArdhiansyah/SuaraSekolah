<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['aspirasi_id', 'unit_id', 'ditugaskan_pada'])]
class PenugasanAspirasi extends Model
{
    protected function casts(): array
    {
        return [
            'ditugaskan_pada' => 'datetime',
        ];
    }

    public function aspirasi(): BelongsTo
    {
        return $this->belongsTo(Aspirasi::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(UnitPenanganan::class, 'unit_id');
    }
}
