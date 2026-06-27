<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event_equipment extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_event',
        'id_equipment',
        'check',
    ];

    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }
    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
