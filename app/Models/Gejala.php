<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gejala extends Model
{
    protected $fillable = ['kode_gejala', 'nama_gejala', 'is_red_flag', 'is_active'];

    protected function casts(): array
    {
        return ['is_red_flag' => 'boolean', 'is_active' => 'boolean'];
    }

    public function ruleKondisis(): HasMany
    {
        return $this->hasMany(RuleKondisi::class);
    }

    public function konsultasis(): BelongsToMany
    {
        return $this->belongsToMany(Konsultasi::class, 'konsultasi_gejala');
    }
}
