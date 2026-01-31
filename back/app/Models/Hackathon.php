<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Hackathon extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_id','organizer_id','title','slug','description',
        'type','need_sponsor','sponsor_visibility','sponsor_listing_expiry',
        'team_deadline','submission_deadline','judging_deadline','status','max_team_size',
    ];

    protected $casts = [
        'need_sponsor' => 'boolean',
        'sponsor_listing_expiry' => 'datetime',
        'team_deadline' => 'datetime',
        'submission_deadline' => 'datetime',
        'judging_deadline' => 'datetime',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function organizer()
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function categories()
    {
        return $this->hasMany(Category::class);
    }

    public function teams()
    {
        return $this->hasMany(Team::class);
    }

    public function mentors()
    {
        return $this->belongsToMany(User::class, 'hackathon_mentor');
    }

    public function judges()
    {
        return $this->belongsToMany(User::class, 'hackathon_judge');
    }
}
