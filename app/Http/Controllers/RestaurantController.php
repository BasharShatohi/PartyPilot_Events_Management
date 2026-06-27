<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Restaurant;
class RestaurantController extends Controller
{
    public function addRestaurant(Request $request){
        $validator = Validator::make($request->all(),[
            'name'=>'required|string',
            'location' => 'required|string',
            'phone' => 'required|digits:7|unique:restaurants',
            'time_close' => 'required'
        ]);
        if($validator->fails()){
            return response()->json(['error'=>$validator->messages()],401);
           }
        $restaurants = Restaurant::create([
            'name'  => $request->name,
            'location' => $request->location,
            'phone' => $request->phone,
            'time_close' => $request->time_close
        ]);
        if ($restaurants->save()) {
            return response()->json([
                'id'=>$restaurants->id
            ], 201);
        }
            return response()->json(['error' => 'Provide proper details'], 400);
    }



    public function updateRestaurant(Request $request){
        $validator = Validator::make($request->all(),[
            'name'=>'required|string',
            'location' => 'required|string',
            'phone' => 'required|digits:7|unique:restaurants',
            'time_close' => 'required'
        ]);
        if($validator->fails()){
            return response()->json(['error'=>$validator->messages()],401);
        }
        else{
            $restaurant=Restaurant::find($request->id);
            if($restaurant){
                $restaurant->update([
                    'name'  => $request->name,
                    'location' => $request->location,
                    'phone' => $request->phone,
                    'time_close' => $request->time_close
                ]);
                return response()->json(['message'=>'the update process has been done successfully'],200);
                }
            else{
                return response()->json(['message'=>'the update process has not been done'],404);
            }
        }
    }



    public function deleteRestaurant($id){
        $restaurant=Restaurant::find($id);
        if($restaurant){
            $restaurant->delete();
            return response()->json(['message'=>'the delete process has been done '],200);
        }
        else{
            return response()->json(['message'=>'the delete process has not been done because it is not found'],404);
        }
   }


    public function showAllRestaurant(){
        $restaurants = Restaurant::get(['id','name','location','phone','time_close']);
//        return response()->json(['message'=>'all restaurants we have ',$restaurant]);
        //return $restaurant;
        return view('shops.shops' ,['restaurants'=>$restaurants]);
    }


    public function deleteRestaurant1(Request $request){
        $restaurant=Restaurant::find($request->id);
        if($restaurant){
            $restaurant->delete();
            return response()->json(['message'=>'the delete process has been done '],200);
        }
        else{
            return response()->json(['message'=>'the delete process has not been done because it is not found'],404);
        }
    }



    public function showAllRestaurant1(){
        $restaurant = Restaurant::get(['id','name','location','phone','time_close']);
        return response()->json(['message'=>'all restaurants we have ',$restaurant]);
        //return $restaurant;
    }



}
