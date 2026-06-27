<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class UserController extends Controller
{

    public function registerUser(Request $request){
        $validator = Validator::make($request->all(),[
            'name' => 'required|string',
            'email' => 'required|string',
            'phone' => 'required|digits:10|regex:/^09/|unique:users',
            'password' => 'required|string|min:8',
            'password_confirmation' => 'required|same:password',
            'pocket' ,
            'state'=> 'string'
        ]);
        if($validator->fails()){
            return response()->json(['error'=>$validator->messages()],401);
           }
        $user = User::create([
            'name'  => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'pocket' => 0,
            'state' => 'allowed'

        ]);
        if ($user->save()) {
            $token = $user->createToken('Personal Access Token')->plainTextToken;
            return response()->json([
                'message' => 'Successfully created user!',
                'id'=>$user->id,
                'accessToken' => $token,
                'name'=>$request->name,
            ], 201);
        }
            return response()->json(['error' => 'Provide proper details'], 400);
    }



    public function loginUser(Request $request){
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',

        ]);
        $user = User::where('email', $request->email)->first();

        if (!$user || $user->state != 'allowed' || !Hash::check($request->password, $user->password)) {
            return response()->json(
                ['error' => 'unauthenticated'],
                400
            );
        }
        $token = $user->createToken('Personal Access Token')->plainTextToken;
        $name = $user->name;
        return response()->json([
            'accessToken' => $token,
            'message'=>'success',
            'name'=>$name
        ],200);
    }


//    public function getPocket($id){
//
//        $pocket = User::find($id);
//
//
//
//        if ($pocket){
//
//
//
//        }else{
//            return response()->json([ "Not found user"],404);
//        }
//
//    }




    public function getPocket2(){

        $id=Auth::id();
        $pocket=User::find($id);
        if ($pocket){
            return response()->json(["pocket"=>$pocket->pocket],200);


        }else{
            return response()->json([ "Not found user"],404);
        }

    }








    public function logoutUser(Request $request){
        $request->user()->tokens()->delete();
        return response()->json([
            'message' => 'Successfully logged out'
        ]);
    }


    public function updateUser(Request $request){
        $validator = Validator::make($request->all(),[
            'name' => 'string',
            'email' => 'string',
            'password' => 'string|min:8',
            'phone' => 'digits:10|regex:/^09/|unique:users'
        ]);
        if($validator->fails()){
            return response()->json(['error'=>$validator->messages()],401);
        }
        else{
            $id=Auth::id();
            $user=User::find($id);
            if( $user){
                $user->update([
                    'name'  => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'phone' => $request->phone,
                ]);
                return response()->json(['message'=>'the update process has been done successfully'],200);
                }
            else{
                return response()->json(['message'=>'the update process has not been done'],404);
            }
        }
    }

    /*
     unique هاد بيعمل تعديل إذا عطاه معلومة أو اكتربس ما بعدل الرقم و الإيميل لأن فيه

     public function updateUser(Request $request){
        $rules = [
            'name' => 'sometimes|required|string',
            'email' => 'sometimes|required|string|unique:users,',
            'phone' => 'sometimes|required|digits:10|regex:/^09/|unique:users,',
            'password' => 'sometimes|required|string|min:8'
        ];

        $validator = Validator::make($request->only(
            'name' ,
            'email',
            'phone' ,
            'password'
      ),$rules);
        if($validator->fails()){
            return response()->json(['error'=>$validator->messages()],401);
        }
        else{
            $user=User::find($request->id);
            if($user){
                $user->fill($request->only('name','email','phone','password'))->save();

                return response()->json(['message'=>'the update process has been done successfully'],200);
                }
            else{
                return response()->json(['message'=>'the update process has not been done'],404);
            }
        }
    }

*/
    public function showUser(){
        $users = User::all(['id','name', 'email', 'phone', 'pocket', 'state']);
        return view('customer.home-c', ['users' => $users]);
//        return $user;
    }

    public function showUser1(){
        $user=User::all(['id','name', 'email', 'phone', 'pocket', 'state']);
        return $user;
    }



//    public function showUserProfile2(Request $request)
//    {
//        $request->validate([
//            'id' => 'required|exists:users,id',
//        ]);
//
//        $user = User::find($request->id);
//
//        if (!$user) {
//            return response()->json(['message' => 'User not found'], 404);
//        }
//
//        $userData = [
//            'id'=> $user->id,
//            'name' => $user->name,
//            'email' => $user->email,
//            'phone' => $user->phone,
//            'pocket'=> $user->pocket,
//            'state'=> $user->state
//        ];
//
//        return response()->json(['user' => $userData], 200);
//    }


    public function showUserProfile()
    {

        $id=Auth::id();
        $user = User::find($id);
        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $userData = [
            'id'=> $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'pocket'=> $user->pocket,
            'state'=> $user->state
        ];

        return response()->json(['user' => $userData], 200);
    }





    public function checkState(Request $request){
        $check=User::where('id',$request->id)->value('state');
        if($check=='allowed'){
            return 1;
        }
        else{
            return 0;
        }
    }


    public function blockUser(Request $request){
        $user=User::find($request->id);
        $user->update(['state'=>'not allowed']);
        return response()->json(['message'=>'the update process has been done successfully'],200);

    }


    public function unblockUser(Request $request){
        $user=User::find($request->id);
        $user->update(['state'=>'allowed']);
        return response()->json(['message'=>'the update process has been done successfully'],200);

    }


}

