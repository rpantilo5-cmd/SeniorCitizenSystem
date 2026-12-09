<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'role',
        'password',
        'senior_id',
        'senior_link_status',
        'senior_link_requested_at',
        'senior_linked_at',
        'requested_osca_id',
        'requested_first_name',
        'requested_last_name',
        'requested_birthdate',
        'requested_contact_number',
        'requested_barangay',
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

    public function senior()
    {
        return $this->belongsTo(Senior::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'senior_link_requested_at' => 'datetime',
            'senior_linked_at' => 'datetime',
            'requested_birthdate' => 'date',
            'password' => 'hashed',
        ];
    }
}
