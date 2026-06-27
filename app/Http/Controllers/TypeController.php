<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Type;
class TypeController extends Controller
{
    public function addType(Request $request){
        $validator = Validator::make($request->all(),[
            'name'=>'required|string',
        ]);
        if($validator->fails()){
            return response()->json(['error'=>$validator->messages()],401);
           } 
        $type = Type::create([
            'name'  => $request->name,
        ]);
        if ($type->save()) {
            return response()->json([
                'id'=>$type->id
            ], 201);
        }  
            return response()->json(['error' => 'Provide proper details'], 400);
    }
}
