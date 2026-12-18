<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jabatan extends Model
{
    protected $fillable = ['nama'];

    public function pekerjas(): HasMany
    {
        return $this->hasMany(Pekerja::class);
    }
}