<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RuleKondisi extends Model
{
    protected $table = 'rule_kondisis';

    protected $fillable = ['rule_id', 'tipe', 'gejala_id', 'kode_fakta'];

    public function rule(): BelongsTo
    {
        return $this->belongsTo(Rule::class);
    }

    public function gejala(): BelongsTo
    {
        return $this->belongsTo(Gejala::class);
    }
}
