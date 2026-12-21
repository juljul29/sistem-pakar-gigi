<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JanjiTemu extends Model
{
    public const STATUS_AKTIF = ['menunggu_konfirmasi', 'dikonfirmasi'];

    protected $fillable = [
        'konsultasi_id', 'tanggal', 'jam_mulai', 'status',
        'alergi_obat', 'penyakit_penyerta', 'lokasi_gigi',
        'catatan_klinik', 'dikonfirmasi_at',
    ];

    protected function casts(): array
    {
        return ['tanggal' => 'date', 'dikonfirmasi_at' => 'datetime'];
    }

    public function konsultasi(): BelongsTo
    {
        return $this->belongsTo(Konsultasi::class);
    }
}
