<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pekerja extends Model
{
    protected $fillable = ['nama', 'jabatan_id', 'gaji_harian', 'aktif'];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class);
    }

    public function rekapItems(): HasMany
    {
        return $this->hasMany(RekapItem::class);
    }
}