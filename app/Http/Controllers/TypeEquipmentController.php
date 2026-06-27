<?php

namespace App\Http\Controllers;

use App\Models\TypeEquipment;
use Illuminate\Http\Request;

class TypeEquipmentController extends Controller
{
    public function addTypeEquipment(Request $request){
        $request->validate([
            'name'=>'required'
        ]);
        $typeequipment = TypeEquipment::create([
            'name' => $request->name
        ]);
        return response()->json(['message'=>'added type of equipment successfully' , $typeequipment]);
    }

    public function updateTypeEquipment(Request $request)
    {
        $request->validate([
            'name'=>'required'
        ]);
        $typeequipment = TypeEquipment::find($request->id);
        if ($typeequipment) {
            $typeequipment->update([
                'name' => $request->name
            ]);
            return response()->json(['message'=>'the equipment has been updated successfully', $typeequipment]);
        }
        else{
            return response()->json(['message'=>'the equipment has not been updated'],404);
        }
    }





    public function showTypeEquipment(){
        $request = TypeEquipment::all();
        return response()->json(['message'=>'all type of equipment',$request]);
    }
}
