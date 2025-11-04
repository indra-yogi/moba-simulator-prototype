<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Coach extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'alias', 'country', 'age', 'stats'];

    protected $casts = [
        'stats' => 'array',
    ];

    public function team() {
        return $this->hasOne(Team::class);
    }

    public function roles() {
        return $this->belongsToMany(CoachRole::class, 'coach_role_assignments');
    }
}
