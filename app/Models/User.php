<?php

namespace App\Models;

/* @chisel-email-verification */
// use Illuminate\Contracts\Auth\MustVerifyEmail;
/* @end-chisel-email-verification */
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
/* @chisel-2fa */
use Laravel\Fortify\TwoFactorAuthenticatable;
/* @end-chisel-2fa */
/* @chisel-profile-photos */
use Laravel\Jetstream\HasProfilePhoto;
/* @end-chisel-profile-photos */
/* @chisel-teams */
use Laravel\Jetstream\HasTeams;
/* @end-chisel-teams */
/* @chisel-api */
use Laravel\Sanctum\HasApiTokens;

/* @end-chisel-api */

class User extends Authenticatable
{
    /* @chisel-api */
    use HasApiTokens;
    /* @end-chisel-api */

    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;

    /* @chisel-profile-photos */
    use HasProfilePhoto;
    /* @end-chisel-profile-photos */
    /* @chisel-teams */
    use HasTeams;
    /* @end-chisel-teams */
    use Notifiable;
    /* @chisel-2fa */
    use TwoFactorAuthenticatable;
    /* @end-chisel-2fa */

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        /* @chisel-2fa */
        'two_factor_recovery_codes',
        'two_factor_secret',
        /* @end-chisel-2fa */
    ];

    /* @chisel-profile-photos */
    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];
    /* @end-chisel-profile-photos */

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
}
