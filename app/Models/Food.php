<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Food extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_type_food',
        'id_type_party_food',
        'name',
        'price'
    ];

    public function event_food()
    {
        return $this->hasMany(Event_food::class);
    }


    public function type_food()
    {
        return $this->belongsTo(Type_food::class);
    }
    public function type_party_food()
    {
        return $this->belongsTo(Type::class);
    }

}
