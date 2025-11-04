<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Hero extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'stats', 'tags'];

    protected $casts = [
        'stats' => 'array',
        'tags' => 'array',
    ];

    public function roles() {
        return $this->belongsToMany(Role::class, 'hero_role');
    }

    public function players() {
        return $this->belongsToMany(Player::class, 'hero_player');
    }
}
