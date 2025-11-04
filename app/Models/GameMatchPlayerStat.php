<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GameMatchPlayerStat extends Model
{
    use HasFactory;

    protected $fillable = [
        'game_match_id',
        'player_id',
        'kills',
        'deaths',
        'assists',
        'networth',
        'hero_id',
    ];

    public function match() {
        return $this->belongsTo(GameMatch::class, 'game_match_id');
    }

    public function player() {
        return $this->belongsTo(Player::class);
    }

    public function hero() {
        return $this->belongsTo(Hero::class);
    }
}
