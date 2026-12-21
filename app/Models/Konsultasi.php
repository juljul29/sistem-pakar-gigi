<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Konsultasi extends Model
{
    protected $fillable = [
        'kode_registrasi', 'nama', 'no_hp', 'alamat', 'hasil', 'tingkat_urgensi',
    ];

    public function gejalas(): BelongsToMany
    {
        return $this->belongsToMany(Gejala::class, 'konsultasi_gejala');
    }

    public function rulesTerpicu(): BelongsToMany
    {
        return $this->belongsToMany(Rule::class, 'konsultasi_rules')
            ->withPivot('urutan_terpicu')
            ->orderByPivot('urutan_terpicu');
    }

    public function janjiTemus(): HasMany
    {
        return $this->hasMany(JanjiTemu::class);
    }
}
