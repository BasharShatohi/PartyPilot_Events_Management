<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Models\Type;
use App\Models\Type_food;
use Illuminate\Http\Request;
use App\Models\Restaurant;
use Illuminate\Support\Facades\Validator;
class FoodController extends Controller
{

    public function addFood(Request $request){
        $request->validate([
            'id_type_food'=>'required',
            'id_type_party_food'=>'required|exists:types,id',
            'name'=>'required',
            'price'=>'required|integer'
        ]);
        $food = Food::create([
            'id_type_food' => $request->id_type_food,
            'id_type_party_food'=> $request->id_type_party_food,
            'name' => $request->name,
            'price'=> $request->price
        ]);
        return response()->json(['message'=>'added food successfully' , $food]);
    }


    public function updateFood(Request $request)
    {
        $request->validate([
            'id_type_food' => 'required',
            'id_type_party_food'=>'required',
            'name' => 'required',
            'price'=>'required|integer'
        ]);
        $food = Food::find($request->id);
        if ($food) {
            $food->update([
                'id_type_food' => $request->id_type_food,
                'id_type_party_food'=> $request->id_type_party_food,
                'name' => $request->name,
                'price'=> $request->price
            ]);
            return response()->json(['message'=>'the food has been updated successfully', $food]);
        }
        else{
            return response()->json(['message'=>'the food has not been updated'],404);
        }
    }


    public function showFood(){
        $foods = Food::get(['id','id_type_food','id_type_party_food','name', 'price']);
        $typeFoods = Type_food::all(); // Assuming TypeFood is the model for 'type of food'
        $typePartyFoods = Type::all();
//        return response()->json(['message'=>'all food is',$foods]);
        return view('food.addfood', [
            'foods' => $foods,
            'typeFoods' => $typeFoods,
            'typePartyFoods' => $typePartyFoods
        ]);
    }

    public function showFood1()
    {
        $foods = Food::get(['id', 'id_type_food', 'id_type_party_food', 'name', 'price']);

        return response()->json(['message' => 'all food is', $foods]);
    }



//    public function showtypeoffood(){
//        $foods = Food::
//            join('type_foods', 'food.id_type_food', '=', 'type_foods.id')
//            ->select('food.name as food_name', 'food.price', 'type_foods.name as type_name')
//            ->get();
//
//        return response()->json($foods);
//    }



}
