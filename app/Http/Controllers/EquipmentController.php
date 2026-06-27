<?php

namespace App\Http\Controllers;

use App\Models\Type;
use App\Models\TypeEquipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Equipment;
class EquipmentController extends Controller
{
    public function addEquipment(Request $request){
        $validator = Validator::make($request->all(),[
            'id_type_equipment'=> 'required|exists:type_equipment,id',
            'id_type_party_equipment'=>'required|exists:types,id',
            'name'=>'required|string',
            'price'=>'required|integer'
        ]);
        if($validator->fails()){
            return response()->json(['error'=>$validator->messages()],401);
           }
        $equipment = Equipment::create([
            'id_type_equipment'=>$request->id_type_equipment,
            'id_type_party_equipment'=>$request->id_type_party_equipment,
            'name'  => $request->name,
            'price' => $request->price
        ]);
        if ($equipment->save()) {
            return response()->json([
                'id'=>$equipment->id
            ], 201);
        }
            return response()->json(['error' => 'Provide proper details'], 400);
    }



    public function updateEquipment(Request $request){
        $validator = Validator::make($request->all(),[
            'id_type_equipment'=> 'required|exists:type_equipment,id',
            'id_type_party_equipment'=>'required|exists:types,id',
            'name' => 'required|string',
            'price'=>'required|integer'
        ]);
        if($validator->fails()){
            return response()->json(['error'=>$validator->messages()],401);
        }
        else{
            $equipment=Equipment::find($request->id);
            if($equipment){
                $equipment->update([
                    'id_type_equipment'=>$request->id_type_equipment,
                    'id_type_party_equipment'=>$request->id_type_party_equipment,
                    'name'  => $request->name,
                    'price' => $request->price
                ]);
                return response()->json(['message'=>'the update process has been done successfully'],200);
                }
            else{
                return response()->json(['message'=>'the update process has not been done'],404);
            }
        }
    }

    public function showAllEquipments(){
        $equipment = Equipment::get(['id','id_type_equipment','id_type_party_equipment','name', 'price']);
        $typeEquipments = TypeEquipment::all(['id', 'name']);  // Assuming you have a TypeEquipment model
        $typePartyEquipments = Type::all(['id', 'name']);
//        return response()->json(['message'=>'all equipment we have ','equipments'=>$equipment]);
        //return $restaurant;
        return view('tools.tools', [
            'equipment' => $equipment,
            'typeEquipments' => $typeEquipments,
            'typePartyEquipments' => $typePartyEquipments
        ]);
    }



    public function showAllEquipments1(){
        $equipment = Equipment::get(['id','id_type_equipment','id_type_party_equipment','name', 'price']);
        return response()->json(['message'=>'all equipment we have ','equipments'=>$equipment]);
        //return $restaurant;
    }



}
