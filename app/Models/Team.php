<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Team extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'region_id', 'coach_id', 'synergy', 'strategy', 'coach_bonus'];

    public function region() {
        return $this->belongsTo(Region::class);
    }

    public function coach() {
        return $this->belongsTo(Coach::class);
    }

    public function players() {
        return $this->hasMany(Player::class);
    }

    public function matchesAsTeamA() {
        return $this->hasMany(GameMatch::class, 'team_a_id');
    }

    public function matchesAsTeamB() {
        return $this->hasMany(GameMatch::class, 'team_b_id');
    }
}
