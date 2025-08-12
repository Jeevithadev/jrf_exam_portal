<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AddressDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'correspondence_address_line_1',
        'correspondence_address_line_2',
        'correspondence_city',
        'correspondence_state',
        'correspondence_pin_code',
        'correspondence_country',
        'same_as_correspondence',
        'permanent_address_line_1',
        'permanent_address_line_2',
        'permanent_city',
        'permanent_state',
        'permanent_pin_code',
        'permanent_country',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
}
