<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_user',
        'id_type',
        'id_planner',
        'num_of_people',
        'budget',
        'id_location',
        'time_date',
//        'date',
        'detail',
        'type_detail',
        'reserved',
        'time_check',
        'date_change',
    ];


    public function event_equipment()
    {
        return $this->hasMany(Event_equipment::class);
    }

    public function schedule()
    {
        return $this->hasMany(Schedule::class);
    }



    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function type()
    {
        return $this->belongsTo(Type::class);
    }
    public function planner()
    {
        return $this->belongsTo(Planner::class);
    }
    public function location()
    {
        return $this->belongsTo(Location::class);
    }

}
