<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = ['team_id','hackathon_id','title','description','github_url','video_url','file_path'];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function hackathon()
    {
        return $this->belongsTo(Hackathon::class);
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }
}
