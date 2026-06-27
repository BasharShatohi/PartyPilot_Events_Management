<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_event',
        'task',
        'task_time',
    ];




    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
