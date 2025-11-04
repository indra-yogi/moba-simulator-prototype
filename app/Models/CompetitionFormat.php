<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CompetitionFormat extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'structure'];
    protected $casts = ['structure' => 'array'];

    public function competitions() {
        return $this->hasMany(Competition::class);
    }
}
