<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event_food extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_event',
        'id_food',
        'check',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
    public function food()
    {
        return $this->belongsTo(Food::class);
    }
}
