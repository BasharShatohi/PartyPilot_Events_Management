<?php

namespace App\Http\Controllers;

use App\Models\Event_food;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class EventFoodController extends Controller
{
    public function chooseFood(Request $request){
        $request->validate([
            'id_event' => 'required|exists:events,id',
            'food' => 'required|array',
            'food.*' => 'exists:foods,id'
        ]);
        $id_event = $request->id_event;
        $foods = $request->food;
        $addedFoods = [];
        foreach ($foods as $id_food) {
            $eventFood = Event_food::create([
                'id_event' => $id_event,
                'id_food' => $id_food,
                'check' => true,
            ]);
            $addedFoods[] = [
                'id_event' => $eventFood->id_event,
                'id_food' => $eventFood->id_food,
                'check' => $eventFood->check
            ];
        }
        return response()->json($addedFoods, 201);
    }
}
