<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Player extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'alias', 'country', 'age', 'title', 'player_status',
        'skill', 'preferred_roles', 'hero_proficiency', 'stats', 'team_id'
    ];

    protected $casts = [
        'preferred_roles' => 'array',
        'hero_proficiency' => 'array',
        'stats' => 'array',
    ];

    public function team() {
        return $this->belongsTo(Team::class);
    }

    public function heroes() {
        return $this->belongsToMany(Hero::class, 'hero_player');
    }

    public function matchStats() {
        return $this->hasMany(GameMatchPlayerStat::class);
    }

}
