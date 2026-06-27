<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Planner extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'id_type',
        'name',
        'email',
        'password',
        'phone',
    ];




    public function planner_manager()
    {
        return $this->hasMany(Planner_manager::class);
    }


    public function type()
    {
        return $this->belongsTo(Type::class);
    }


}
