<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

use Illuminate\Notifications\DatabaseNotification;

class User extends Authenticatable
{
    use HasApiTokens;

    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',

        'email_notifications',
        'push_notifications',
        'newsletter',
        'public_profile',
        'email_search_allowed',
        'preferred_language',
        'preferred_timezone',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * the attributes that should be casts
     *
     * @var array<boolean>
     */

    protected $casts = [
        'email_notifications'   => 'boolean',
        'push_notifications'    => 'boolean',
        'newsletter'            => 'boolean',
        'public_profile'        => 'boolean',
        'email_search_allowed'  => 'boolean',
    ];


    public function candidat() {
        return $this->hasOne(\App\Models\Candidat::class);
    }

    public function entreprise() {
        return $this->hasOne(\App\Models\Entreprise::class);
    }

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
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


    /**
     * @property-read \Illuminate\Database\Eloquent\Collection|DatabaseNotification[] $notifications
     */
}
