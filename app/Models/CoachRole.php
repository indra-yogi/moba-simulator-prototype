<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class CoachRole extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function coaches() {
        return $this->belongsToMany(Coach::class, 'coach_role_assignments');
    }
}
