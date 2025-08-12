<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonalDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'applied_for_category',
        'qualification',
        'fellowship',
        'father_name',
        'mother_name',
        'marital_status',
        'religion',
        'mother_tongue',
        'nationality',
        'exam_center_1',
        'declaration',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
