<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['hackathon_id','name','slug','description'];

    public function hackathon()
    {
        return $this->belongsTo(Hackathon::class);
    }

    public function teams()
    {
        return $this->hasMany(Team::class);
    }
}
