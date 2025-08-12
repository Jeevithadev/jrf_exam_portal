<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EducationDetail extends Model
{
    use HasFactory;

    protected $fillable = [
    'user_id',
    'degree',
    'discipline',
    'ancillary_subject',
    'institute',
    'board_university',
    'passing_month_year',
    'aggregate',
];
public function user()
    {
        return $this->belongsTo(User::class);
    }

}
