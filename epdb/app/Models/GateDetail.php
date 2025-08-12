<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GateDetail extends Model
{
    use HasFactory;

    protected $fillable = [
    'user_id',
    'has_gate_score',
    'gate_marks',
    'gate_year',
    'gate_subject',
    'type',
    'has_ugc_score',
    'ugc_fellowship',
    'ugc_marks',
    'ugc_year',
    'has_jest_score',
    'jest_marks',
    'jest_year',
];
public function user()
    {
        return $this->belongsTo(User::class);
    }

}