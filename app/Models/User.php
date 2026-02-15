<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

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
        'email',
        'password',
        'phone',
        'address',
        'designation',
        'role',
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

    // public function attendances()
    // {
    //     return $this->hasMany(UserAttendance::class);
    // }


    public function attendances()
{
    return $this->hasMany(\App\Models\UserAttendance::class, 'user_id');
}

    public function leads()
    {
        return $this->belongsToMany(Leads::class, 'leads_assigns', 'user_id', 'lead_id');
    }


    // Team leader ke under jitne employees
    public function employees()
    {
        return $this->hasMany(User::class, 'team_leader_id');
    }

    // Employee ka team leader
    public function teamLeader()
    {
        return $this->belongsTo(User::class, 'team_leader_id');
    }
}
