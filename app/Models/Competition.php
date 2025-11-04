<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Competition extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'region_id', 'start_date', 'end_date'];

    public function region() {
        return $this->belongsTo(Region::class);
    }

    public function matches() {
        return $this->hasMany(GameMatch::class);
    }
}
