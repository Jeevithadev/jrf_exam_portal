<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExperienceDetail extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'has_exp',
        'employer_name',
        'organization_type',
        'post_held',
        'total_experience',
        'nature_of_duties',
    ];
}
