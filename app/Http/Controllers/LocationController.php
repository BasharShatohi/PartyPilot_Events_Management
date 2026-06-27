<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LocationController extends Controller
{
    public function addLocation(Request $request){
        $request->validate([
            'name'=>'required',
            'location'=>'required',
            'phone'=>'required',
            'price'=>'required'
        ]);
        $location = Location::create([
           'name' =>$request->name,
           'location'=>$request->location,
           'phone'=>$request->phone,
           'price'=>$request->price
        ]);
        return response()->json(['message'=>'location added successfully',$location],200);
    }

    public function updateLocation(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'location' => 'required',
            'phone'=>'required',
            'price'=>'required'
        ]);
        $location = Location::find($request->id);
        if ($location) {
            $location->update([
                'name' => $request->name,
                'location'=>$request->location,
                'phone'=>$request->phone,
                'price'=>$request->price
            ]);
            return response()->json(['message'=>'the location has been updated successfully', $location],200);
        }
        else{
            return response()->json(['message'=>'the location has not been updated'],404);
        }
    }


    public function showAllLocation(){
        $locations = Location::get(['id','name','location','phone','price']);
//        return response()->json(['all location we have = '=>$locations],200);
        return view('event.addevent' ,['locations'=>$locations]);
    }

    public function showAllLocation1(){
        $location = Location::get(['id','name','location','price']);
        return response()->json(['all location we have = '=>$location],200);

    }


}
