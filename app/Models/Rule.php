<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rule extends Model
{
    protected $fillable = ['kode_rule', 'gejala_id', 'hasil_keputusan'];
}
