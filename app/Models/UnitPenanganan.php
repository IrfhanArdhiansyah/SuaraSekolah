<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_unit', 'deskripsi'])]
class UnitPenanganan extends Model
{
    public function penugasanAspirasis(): HasMany
    {
        return $this->hasMany(PenugasanAspirasi::class, 'unit_id');
    }
}
