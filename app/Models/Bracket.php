<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Bracket extends Model
{
    use HasFactory;

    protected $fillable = ['competition_id', 'name'];

    public function competition() {
        return $this->belongsTo(Competition::class);
    }

    public function rounds() {
        return $this->hasMany(BracketRound::class);
    }

    public function matches() {
        return $this->hasMany(GameMatch::class);
    }
}
