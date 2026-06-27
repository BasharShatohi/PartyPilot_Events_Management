<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Planner;
use App\Models\Type;

class PlannerManagerController extends Controller
{
    public function deletePlanner($id){
        $planner=Planner::find($id);
        if($planner){
            $planner->delete();
            return response()->json(['message'=>'the delete process has been done '],200);
        }
        else{
            return response()->json(['message'=>'the delete process has not been done because there is no planner with this id'],404);
        }
   }

    public function deletePlanner1(Request $request){
        $planner=planner::find($request->id);
        if($planner){
            $planner->delete();
            return response()->json(['message'=>'the delete process has been done '],200);
        }
        else{
            return response()->json(['message'=>'the delete process has not been done because there is no drug with this id'],404);
        }
    }



   public function registerPlanner(Request $request){
    $validator = Validator::make($request->all(),[
        'name' => 'required|string',
        'email' => 'required|string',
        'phone' => 'required|digits:10|regex:/^09/|unique:planners',
        'password' => 'required|string|min:8',
        'password_confirmation' => 'required|same:password',
        'id_type' => 'required|string'
    ]);
    if($validator->fails()){
        return response()->json(['error'=>$validator->messages()],401);
       }
       $typeString = $request->id_type;
       $typeRecord = Type::firstWhere('id', $typeString);

        if ($typeRecord) {
            $typeId = $typeRecord->id;
        } else {
            return response()->json(['error' => 'Provide proper details'], 400);
        }
    $planner = Planner::create([
        'name'  => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'password' => Hash::make($request->password),
        'id_type' => $typeId
    ]);
    if ($planner->save()) {
        $token = $planner->createToken('Personal Access Token')->plainTextToken;
        return response()->json([
            'message' => 'Successfully created planner!',
            'id'=>$planner->id,
            'accessToken' => $token,
        ], 201);
    }
        return response()->json(['error' => 'Provide proper details'], 400);
    }


    public function showPlanner1(){
        $planner=Planner::all();
        return $planner;
    }



    public function showPlanner(){
        $planner=Planner::all();
        return view('planner.home-p', ['planner' => $planner]);
    }






    public function showPlannerProfile()
    {
        $id=Auth::id();
        $planner = Planner::find($id);
        if (!$planner) {
            return response()->json(['message' => 'planner not found'], 404);
        }
        $plannerData = [
            'id'=> $planner->id,
            'name' => $planner->name,
            'email' => $planner->email,
            'phone' => $planner->phone,

        ];
        return response()->json(['planner' => $plannerData], 200);
    }




}
