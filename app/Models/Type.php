<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Type extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
    ];
    public function planner()
    {
        return $this->hasMany(Planner::class);
    }

    public function event()
    {
        return $this->hasMany(Event::class);
    }

    public function equipment()
    {
        return $this->hasMany(Equipment::class);
    }

    public function food()
    {
        return $this->hasMany(Food::class);
    }

}
