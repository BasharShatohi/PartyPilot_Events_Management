<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_type_equipment',
        'id_type_party_equipment',
        'name',
        'price',
    ];

    public function event_equipment()
    {
        return $this->hasMany(Event_equipment::class);
    }
    public function type_equipment()
    {
        return $this->belongsTo(TypeEquipment::class);
    }
    public function type_party_equipment()
    {
        return $this->belongsTo(Type::class);
    }






}
