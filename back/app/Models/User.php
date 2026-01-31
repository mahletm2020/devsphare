<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles, HasApiTokens;

    protected $fillable = [
        'name','email','password','bio','avatar_path','profile_data'
    ];

    protected $hidden = ['password','remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function organizingHackathons()
    {
        return $this->hasMany(Hackathon::class, 'organizer_id');
    }

    public function judgingHackathons()
    {
        return $this->belongsToMany(Hackathon::class, 'hackathon_judge');
    }

    public function mentoringHackathons()
    {
        return $this->belongsToMany(Hackathon::class, 'hackathon_mentor');
    }

    public function teams()
    {
        return $this->belongsToMany(Team::class, 'team_user');
    }
}
