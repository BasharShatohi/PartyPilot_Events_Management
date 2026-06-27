<?php

namespace App\Http\Controllers;

use App\Models\Event_equipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class EventEquipmentController extends Controller
{



    public function chooseEquipment(Request $request){
        $request->validate([
            'id_event' => 'required|exists:events,id',
            'equipments' => 'required|array',
            'equipments.*' => 'exists:equipment,id'
        ]);
        $id_event = $request->id_event;
        $equipments = $request->equipments;
        $addedEquipments = [];
        foreach ($equipments as $id_equipment) {
            $eventEquipment = Event_equipment::create([
                'id_event' => $id_event,
                'id_equipment' => $id_equipment,
                'check' => true,
            ]);
            $addedEquipments[] = [
                'id_event' => $eventEquipment->id_event,
                'id_equipment' => $eventEquipment->id_equipment,
                'check' => $eventEquipment->check
            ];
        }
        return response()->json($addedEquipments, 201);
    }
}
