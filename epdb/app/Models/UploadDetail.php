<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UploadDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'photo',
        'signature',
        'sslc_certificate',
        'hsc_certificate',
        'degree_certificate',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
