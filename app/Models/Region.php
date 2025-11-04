<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Region extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function teams() {
        return $this->hasMany(Team::class);
    }

    public function competitions() {
        return $this->hasMany(Competition::class);
    }
}
