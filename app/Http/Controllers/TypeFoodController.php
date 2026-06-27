<?php

namespace App\Http\Controllers;

use App\Models\Type_food;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TypeFoodController extends Controller
{
    public function addTypeFood(Request $request){
        $request->validate([
            'name'=>'required'
        ]);
        $typefood = Type_food::create([
            'name' => $request->name
        ]);
        return response()->json(['message'=>'added type of food successfully' , $typefood]);
    }

    public function updateTypeFood(Request $request)
    {
        $request->validate([
            'name'=>'required'
        ]);
        $typefood = Type_food::find($request->id);
        if ($typefood) {
            $typefood->update([
                'name' => $request->name
            ]);
            return response()->json(['message'=>'the food has been updated successfully', $typefood]);
        }
        else{
            return response()->json(['message'=>'the food has not been updated'],404);
        }
    }





    public function showTypeFood(){
        $request = Type_food::all();
        return response()->json(['message'=>'all type of food',$request]);
    }
}
