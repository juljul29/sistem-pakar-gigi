<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rule extends Model
{
    protected $fillable = [
        'kode_rule', 'tipe_hasil', 'kode_fakta_hasil', 'keputusan',
        'prioritas', 'penjelasan', 'is_active',
    ];

    protected function casts(): array
    {
        return ['prioritas' => 'integer', 'is_active' => 'boolean'];
    }

    public function kondisis(): HasMany
    {
        return $this->hasMany(RuleKondisi::class);
    }

    public function konsultasis(): BelongsToMany
    {
        return $this->belongsToMany(Konsultasi::class, 'konsultasi_rules')
            ->withPivot('urutan_terpicu');
    }
}
