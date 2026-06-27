<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Manager;

class ManagerController extends Controller
{

    public function registerManager(Request $request){
        $validator = Validator::make($request->all(),[
            'name' => 'required|string',
            'email' => 'required|string|unique:managers',
            'phone' => 'required|digits:10|regex:/^09/',
            'password' => 'required|string|min:8',
            'password_confirmation' => 'required|same:password'
        ]);
        if($validator->fails()){
            return response()->json(['error'=>$validator->messages()],401);
           }
        $manager = Manager::create([
            'name'  => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password)
        ]);
        if ($manager->save()) {
            $token = $manager->createToken('Personal Access Token')->plainTextToken;
            return response()->json([
                'message' => 'Successfully created user!',
                'id'=>$manager->id,
                'accessToken' => $token,
            ], 201);
        }
            return response()->json(['error' => 'Provide proper details'], 400);
    }


    public function loginManager(Request $request){
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',

        ]);
        $manager = Manager::where('email', $request->email)->first();
        if (!$manager || !Hash::check($request->password, $manager->password)) {
            return response()->json(
                ['error' => 'unauthenticated'],
                400
            );
        }
        $token = $manager->createToken('Personal Access Token')->plainTextToken;
        return response()->json([
            'accessToken' => $token,
        ]);
    }


    public function logoutManager(Request $request){
        $request->manager()->tokens()->delete();
        return response()->json([
            'message' => 'Successfully logged out'
        ]);
    }


    public function updateManager(Request $request){
        $validator = Validator::make($request->all(),[
            'name' => 'required|string',
            'phone' => 'required|digits:10|regex:/^09/',
            'password' => 'required|string|min:8'
        ]);
        if($validator->fails()){
            return response()->json(['error'=>$validator->messages()],401);
        }
        else{
            $manager=Manager::find($request->id);
            if($manager){
                $manager->update([
                    'name'  => $request->name,
                    'phone' => $request->phone,
                    'password' => Hash::make($request->password)
                ]);
                return response()->json(['message'=>'the update process has been done successfully'],200);
                }
            else{
                return response()->json(['message'=>'the update process has not been done'],404);
            }
        }
    }


    public function showManagerProfile()
    {
        $id=Auth::id();
        $manager = Manager::find($id);
        if (!$manager) {
            return response()->json(['message' => 'manager not found'], 404);
        }
        $managerData = [
            'id'=> $manager->id,
            'name' => $manager->name,
            'email' => $manager->email,
            'phone' => $manager->phone,
        ];
        return response()->json(['manager' => $managerData], 200);
    }



    public function addPocket(Request $request){
//        $id=Auth::id();
//        $manager = Manager::find($id);
//        if (!$manager) {
//            return response()->json(['message' => 'Unauthorized. Only admins can add pocket money.'], 404);
//        }

        $request->validate([
            'id_user' => 'required|integer|exists:users,id',
            'pocket' => 'required|numeric|min:0',
        ]);

        $user = User::find($request->id_user);
        if($user) {
            $user->pocket += $request->pocket;
            $user->save();

            return response()->json(['message' => 'Pocket updated successfully.', 'pocket' => $user->pocket], 200);
        }
        else{
            return response()->json(['message'=>'user not found to put pocket'],404);
        }

    }


    public function home()
    {
        return view('home.home-b');
    }

}
