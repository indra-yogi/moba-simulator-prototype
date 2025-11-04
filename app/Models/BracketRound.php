<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BracketRound extends Model
{
    use HasFactory;

    protected $fillable = ['bracket_id', 'round_number', 'label'];

    public function bracket() {
        return $this->belongsTo(Bracket::class);
    }

    public function matches() {
        return $this->hasMany(GameMatch::class);
    }
}
