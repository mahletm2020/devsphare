<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Team extends Model
{
    use HasFactory;

    protected $fillable = ['hackathon_id','category_id','name','leader_id','bio','is_locked'];

    protected $casts = ['is_locked' => 'boolean'];

    public function hackathon()
    {
        return $this->belongsTo(Hackathon::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function leader()
    {
        return $this->belongsTo(User::class,'leader_id');
    }

    public function members()
    {
        return $this->belongsToMany(User::class,'team_user');
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }
}
