<?php

namespace App\Models;

//use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Notifications\CustomResetPassword;

//class User extends Authenticatable implements MustVerifyEmail
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'gender',
        'date_of_birth',
        'category',
        'pwd',
        'mobile',
        'email',
        'password',
        'is_verified',
        'application_no',
         
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function personalDetail()
    {
        return $this->hasOne(PersonalDetail::class);
    }

    public function educationDetail()
    {
        return $this->hasMany(EducationDetail::class);
    }

    
    public function addressDetail()
    {
        return $this->hasOne(AddressDetail::class);
    }

    public function uploadDetail()
    {
        return $this->hasOne(UploadDetail::class);
    }
    public function experienceDetail()
    {
        return $this->hasMany(ExperienceDetail::class);
    }
    public function gateDetail()
    {
        return $this->hasOne(GateDetail::class);
    }

    //custom password reset notification
    public function sendPasswordResetNotification($token)
{
    $this->notify(new CustomResetPassword($token, $this->email));
}


}
