<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = [];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function courses(){
        return $this->hasMany(Course::class, 'teacher');
    }

    public function comments(){
        return $this->hasMany(Comments::class);
    }
    protected function profile(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => [
                'orginal' => $value,
                'path' => env('Web_Learning_FILES_URL') . '/images/profile/' . $value
            ]
        );
    }
    public function notfications(){
        return $this->hasMany(userEvents::class);
    }
}