<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Field extends Model
{
    protected $fillable = [
        'name',
        'description',
        'image',
        'status',
    ];


public function schedules()
{
    return $this->hasMany(Schedule::class);
}
}