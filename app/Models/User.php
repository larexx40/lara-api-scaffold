<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',

        // Wallet
        'wallet_balance',
        'cashback_balance',

        // Security & Verification
        'user_pin',
        'bvn_verified',
        'phone_verified',

        // Personal details
        'dob',
        'sex',
        'address',
        'city',
        'country',
        'phone_number',
        'profile_picture',

        // OTP
        'otp',
        'otp_expires_at',
        'otp_reason',

        // PIN tries
        'invalid_pin_tries',
        'invalid_pin_tries_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'user_pin',
        'otp',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at'   => 'datetime',
        'dob'                 => 'date',
        'otp_expires_at'      => 'datetime',
        'invalid_pin_tries_at' => 'datetime',
        'wallet_balance'      => 'decimal:2',
        'cashback_balance'    => 'decimal:2',
        'bvn_verified'        => 'boolean',
        'phone_verified'      => 'boolean',
    ];

    /**
     * JWT methods
     */
    public function getJWTIdentifier()
    {
        return $this->getKey(); 
    }

    public function getJWTCustomClaims()
    {
        return [
            'id'        => $this->id,
            'email'     => $this->email,
            'user_type' => $this->user_type,
            'role'      => $this->role,
        ];
    }

    /**
     * Example relationships
     */
    // public function transactions()
    // {
    //     return $this->hasMany(Transaction::class);
    // }

    // public function orders()
    // {
    //     return $this->hasMany(Order::class);
    // }
}
