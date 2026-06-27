<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Planner_manager extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_manager',
        'id_planner',
    ];


    public function manager()
    {
        return $this->belongsTo(Manager::class);
    }

    public function planner()
    {
        return $this->belongsTo(Planner::class);
    }
}
