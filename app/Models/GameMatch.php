<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class GameMatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'competition_id',
        'team_a_id',
        'team_b_id',
        'winner',
        'score',
        'mvp',
        'phase',
        'patch_version',
        'simulation_seed',
        'bracket_id',
        'bracket_round_id',
        'team_a_kills',
        'team_b_kills',
        'team_a_draft',
        'team_b_draft',
        'team_a_networth',
        'team_b_networth',
        'gold_difference',
        'objectives',
        'duration_minutes',
        'duration_seconds',
    ];

    protected $casts = [
        'simulation_seed' => 'array',
        'team_a_draft' => 'array',
        'team_b_draft' => 'array',
        'objectives' => 'array',
    ];

    public function competition()
    {
        return $this->belongsTo(Competition::class);
    }

    public function teamA()
    {
        return $this->belongsTo(Team::class, 'team_a_id');
    }

    public function teamB()
    {
        return $this->belongsTo(Team::class, 'team_b_id');
    }

    public function bracket()
    {
        return $this->belongsTo(Bracket::class);
    }

    public function bracketRound()
    {
        return $this->belongsTo(BracketRound::class);
    }

    public function getFormattedDurationAttribute()
    {
        return sprintf('%02d:%02d', $this->duration_minutes, $this->duration_seconds);
    }

    public function playerStats() {
        return $this->hasMany(GameMatchPlayerStat::class);
    }
}
