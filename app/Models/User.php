<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

/**
 * @property string $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $user_type
 * @property string|null $role
 * @property string $password
 * @property numeric $wallet_balance
 * @property numeric $cashback_balance
 * @property string|null $user_pin
 * @property bool $bvn_verified
 * @property bool $phone_verified
 * @property \Illuminate\Support\Carbon|null $dob
 * @property string|null $sex
 * @property string|null $otp
 * @property \Illuminate\Support\Carbon|null $otp_expires_at
 * @property string|null $otp_reason
 * @property int $invalid_pin_tries
 * @property \Illuminate\Support\Carbon|null $invalid_pin_tries_at
 * @property int $status
 * @property int $email_verified
 * @property string|null $gender
 * @property string|null $birthday
 * @property string|null $address
 * @property string|null $city
 * @property string|null $country
 * @property string|null $phone_number
 * @property string|null $profile_picture
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereBirthday($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereBvnVerified($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCashbackBalance($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCountry($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereDob($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerified($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereGender($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereInvalidPinTries($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereInvalidPinTriesAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereOtp($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereOtpExpiresAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereOtpReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePhoneNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePhoneVerified($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereProfilePicture($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereSex($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUserPin($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUserType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereWalletBalance($value)
 * @mixin \Eloquent
 */
class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable, HasUlids;


    protected $keyType = 'string';
    public $incrementing = false;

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
