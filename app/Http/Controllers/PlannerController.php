<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Planner;

class PlannerController extends Controller
{
    public function loginPlanner(Request $request){
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);
        $planner = Planner::where('email', $request->email)->first();
        if (!$planner || !Hash::check($request->password, $planner->password)) {
            return response()->json(
                ['error' => 'unauthenticated'],
                400
            );
        }
        $token = $planner->createToken('Personal Access Token')->plainTextToken;
        return response()->json([
            'accessToken' => $token,
        ]);
    }



    public function logoutPlanner(Request $request){
        $request->planner()->tokens()->delete();
        return response()->json([
            'message' => 'Successfully logged out'
        ]);
    }







    public function updatePlanner(Request $request){
        $validator = Validator::make($request->all(),[
            'name' => 'required|string',
            'email' => 'required|string',
            'phone' => 'required|digits:10|regex:/^09/|unique:planners',
            'password' => 'required|string|min:8',
            'id_type' => 'required|string'
        ]);
        if($validator->fails()){
            return response()->json(['error'=>$validator->messages()],401);
        }
        else{
            $planner=Planner::find($request->id);
            if( $planner){
                $planner->update([
                    'name'  => $request->name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'password' => Hash::make($request->password),
                    'id_type' => $request->id_type
                ]);
                return response()->json(['message'=>'the update process has been done successfully'],200);
                }
            else{
                return response()->json(['message'=>'the update process has not been done'],404);
            }
        }
    }




}
