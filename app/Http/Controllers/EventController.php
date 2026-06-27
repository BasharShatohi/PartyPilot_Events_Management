<?php

namespace App\Http\Controllers;

use App\Models\Event_equipment;
use App\Models\Event_food;
use App\Models\Planner;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Event;
class EventController extends Controller
{
    //for the planner
//    public function showEventPlanner(){
//        $id=Auth::id();
//        // $type = Planner::where('id', $id)->get('id_type')->value();
//        $planner = Planner::where('id', $id)->first();
//        $type = $planner->id_type;
//        $events = Event::where('id_type', $type)->get();
//        return view('event.event', ['events' => $events]);
//        // $event=Event::all();
//        // return response()->json(['message'=>'the events is',$event]);
//
//    }



    public function showEvents1(){
        $id=Auth::id();
        // $type = Planner::where('id', $id)->get('id_type')->value();
        $planner = Planner::find($id);

        $type = $planner->id_type;
        $events = Event::Where('id_type', $type)->where('id_planner',$id)->get();

        return response()->json(['all events is '=>$events]);
        // $event=Event::all();
        // return response()->json(['message'=>'the events is',$event]);

    }

    public function showEvents(){
        $events = Event::all();
        return view('event.event', ['events' => $events]);

    }

    public function createEvent1(Request $request){
        $id_user=Auth::id();
        $validator = Validator::make($request->all(),[
            'id_type' => 'required',
            'num_of_people' => 'required',
            'id_location' => 'required',
            'time_date' => 'required',
            'detail'=>'',
            'type_detail'=> 'required'
        ]);
        if($validator->fails()){
            return response()->json(['error'=>$validator->messages()],401);
        }

        $event = Event::create([
            'id_user' => $id_user,
            'id_type' => $request->id_type,
            'id_planner' => NULL,
            'num_of_people' => $request->num_of_people,
            'budget' => 0,
            'id_location' => $request->id_location,
            'time_date' => $request->time_date,
            'detail' => $request->detail,
            'type_detail' => $request->type_detail,
            'reserved'=>"Not prepared yet",
            'time_check' => NULL,
            'date_change'=>NULL
        ]);

        $date_change = Carbon::parse($event->created_at)->addDay(2)->toDateString();
        $time_check = Carbon::parse($event->created_at);
        $event->update([
            'date_change'=>$date_change,
            'time_check'=>$time_check
        ]);

        if ($event->save()) {
            return response()->json([
                'id'=>$event->id
            ], 201);
        }
        return response()->json(['error' => 'Provide proper details'], 400);
    }





    public function addEvent(Request $request){
        $id_user=Auth::id();
        $validator = Validator::make($request->all(),[
            'id_type' => 'required',
            'num_of_people' => 'required',
            'budget' => 'required',
            'id_location' => 'required',
            'time_date' => 'required',
//            'date' => 'required',
            'detail'=>'',
            'type_detail'=> ''
        ]);
        if($validator->fails()){
            return response()->json(['error'=>$validator->messages()],401);
        }
        $user_pocket = User::find($id_user);
        $pocket = $user_pocket->pocket;
        $budget = $request->budget;

        if($budget > $pocket){
            return response()->json(['error' => 'you do not have enough money for this event'], 400);

        }

        $event = Event::create([
            'id_user' => $id_user,
            'id_type' => $request->id_type,
            'id_planner' => NULL,
            'num_of_people' => $request->num_of_people,
            'budget' => $request->budget,
            'id_location' => $request->id_location,
            'time_date' => $request->time_date,
//            'date' => $request->date,
            'detail' => $request->detail,
            'type_detail' => $request->type_detail,
            'reserved'=>"Not prepared yet",
            'time_check' => NULL,
            'date_change'=>NULL
            //this two columns are not nullable so we need a default values for it
        ]);

        $newPocket =  $pocket - $budget;
        $user_pocket->update([
            'pocket'=>$newPocket
        ]);

        $date_change = Carbon::parse($event->created_at)->addDay(2)->toDateString();
        $time_check = Carbon::parse($event->created_at);
        $event->update([
            'date_change'=>$date_change,
            'time_check'=>$time_check
        ]);

        if ($event->save()) {
            return response()->json([
                'id'=>$event->id
            ], 201);
        }
        return response()->json(['error' => 'Provide proper details'], 400);
    }

    // public function addDetailedEvent(Request $request){


    //     $validator = Validator::make($request->all(),[
    //         'id_user' => 'required|exists:users,id',
    //         'id_type' => 'required',
    //         'id_planner' => 'required|exists:planners,id',
    //         'num_of_people' => 'required',
    //         'budget' => 'required|numeric',
    //         'id_location' => 'required|exists:locations,id',
    //         'time' => 'required',
    //         'date' => 'required',
    //         'detail' => 'required',
    //         'foods' => 'required',
    //         'equipments' =>'required'
    //     ]);
    //     if($validator->fails()){
    //         return response()->json(['error'=>$validator->messages()],401);
    //     }
    //     $iduser=Auth::id();
    //     $user = User::find($iduser);
    //     $event = Event::create([
    //         'id_user' =>$user->id,
    //         'id_type' => $request->id_type,
    //         'id_planner' => $request->id_planner,
    //         'num_of_people' => $request->num_of_people,
    //         'budget' => $request->budget,
    //         'id_location' => $request->id_location,
    //         'time' => $request->time,
    //         'date' => $request->date,
    //         'detail' => $request->detail,
    //         'reserved'=>"no",
    //         'time_check' => "1111-11-11 11:11:11",
    //         'date_change'=>"1111-11-11 11:11:11"
    //         //this two columns are not nullable so we need a default values for it
    //     ]);
    //     $user_id = User::find($request->id_user);
    //     $pocket = $user_id->pocket;
    //     $budget = $request->budget;
    //     if($budget <= $pocket){
    //         $newPocket =  $pocket - $budget;
    //         $user_id->update([
    //             'pocket'=>$newPocket
    //         ]);
    //     }
    //     else{
    //         return response()->json(['error' => 'you do not have enough money for this event'], 400);
    //     }
    //     $date_change = Carbon::parse($event->created_at)->addDay(4)->toDateString();
    //     $time_check = Carbon::parse($event->created_at);
    //     $event->update([
    //         'date_change'=>$date_change,
    //         'time_check'=>$time_check
    //     ]);
    //     foreach ($request->foods as $foodData) {
    //         $foods = Event_food::create([
    //             'id_event' => $event->id,
    //             'id_restaurant_food' => $foodData['id_restaurant_food'],
    //             'check' => 'not prepared yet' ,
    //         ]);
    //     }
    //     foreach ($request->equipments as $equipmentData) {
    //         $equipments = Event_equipment::create([
    //             'id_event' => $event->id,
    //             'id_equipment' => $equipmentData['id_equipment'],
    //             'check' => 'not prepared yet' ,
    //         ]);
    //     }
    //     if ($event->save()&& $foods->save() && $equipments->save() ) {
    //         return response()->json([
    //             'id'=>$event->id
    //         ], 201);
    //     }
    //     return response()->json(['error' => 'Provide proper details'], 400);
    // }



//    public function addDetailedEvent(Request $request){
//        $id_user=Auth::id();
//        $validator = Validator::make($request->all(),[
//            'id_type' => 'required',
//            'num_of_people' => 'required',
//            'budget' => 'required',
//            'id_location' => 'required',
//            'time_date' => 'required',
////            'date' => 'required',
//           ]);
//           if($validator->fails()){
//            return response()->json(['error'=>$validator->messages()],401);
//           }
//           $user_pocket = User::find($id_user);
//           $pocket = $user_pocket->pocket;
//           $budget = $request->budget;
//
//           if($budget > $pocket){
//                return response()->json(['error' => 'you do not have enough money for this event'], 400);
//
//           }
//
//        $event = Event::create([
//          'id_user' => $id_user,
//            'id_type' => $request->id_type,
//            'id_planner' => NULL,
//            'num_of_people' => $request->num_of_people,
//            'budget' => $request->budget,
//            'id_location' => $request->id_location,
//            'time' => $request->time_date,
////            'date' => $request->date,
//            'detail' => NULL,
//            'reserved'=>"Not prepared yet",
//            'time_check' => NULL,
//            'date_change'=>NULL
//            //this two columns are not nullable so we need a default values for it
//        ]);
//
//        $newPocket =  $pocket - $budget;
//        $user_pocket->update([
//        'pocket'=>$newPocket
//         ]);
//
//    $date_change = Carbon::parse($event->created_at)->addDay(2)->toDateString();
//    $time_check = Carbon::parse($event->created_at);
//    $event->update([
//        'date_change'=>$date_change,
//        'time_check'=>$time_check
//     ]);
//
//    if ($event->save()) {
//        return response()->json([
//            'id'=>$event->id
//        ], 201);
//    }
//        return response()->json(['error' => 'Provide proper details'], 400);
//}



//public function addDetaileToDetailedEvent(Request $request){
//    $detailes=Event::find($request->id_event);
//    if (!$detailes) {
//        return response()->json(['message' => 'Event not found'], 404);
//    }
//    foreach ($request->foods as $foodData) {
//       $foods = Event_food::create([
//            'id_event' => $request->id_event,
//            'id_restaurant_food' => $foodData['id_restaurant_food'],
//            'check' => 'not prepared yet' ,
//        ]);
//    }
//    foreach ($request->equipments as $equipmentData) {
//        $equipments = Event_equipment::create([
//            'id_event' => $request->id_event,
//            'id_equipment' => $equipmentData['id_equipment'],
//            'check' => 'not prepared yet' ,
//        ]);
//    }
//    if ($foods->save() && $equipments->save() ) {
//        return response()->json(['message'=>'the update process has been done successfully'],200);
//    }
//        return response()->json(['error' => 'Provide proper details'], 400);
//}
public function addDetaileToDetailedEvent(Request $request){
    $id_user=Auth::id();
    $userEvent=Event::find($request->id_event);
    if (!$userEvent) {
        return response()->json(['message' => 'Event not found'], 404);
    }
    foreach ($request->foods as $foodData) {
        $foods = Event_food::create([
            'id_event' => $request->id_event,
            'id_food' => $foodData['id_food'],
            'check' => 0 ,
        ]);

    }
    foreach ($request->equipments as $equipmentData) {
        $equipments = Event_equipment::create([
            'id_event' => $request->id_event,
            'id_equipment' => $equipmentData['id_equipment'],
            'check' => 0 ,
        ]);
    }

    $user_pocket = User::find($id_user);
    $pocket = $user_pocket->pocket;
    $budget = $request->budget;

    if($budget > $pocket){
        return response()->json(['error' => 'you do not have enough money for this event'], 400);

    }
    $newPocket =  $pocket - $budget;
    $user_pocket->update([
        'pocket'=>$newPocket
    ]);

    $userEvent->update([
        'budget'=>$budget
    ]);


    if ($foods->save() && $equipments->save() ) {
        return response()->json(['message'=>'the update process has been done successfully'],200);
    }
    return response()->json(['error' => 'Provide proper details'], 400);
}


    public function addUndetailedEvent(Request $request){
        $id_user=Auth::id();
        $validator = Validator::make($request->all(),[
            'id_type' => 'required',
            'num_of_people' => 'required',
            'budget' => 'required',
            'id_location' => 'required',
            'time_date' => 'required',
//            'date' => 'required',
            'detail' => 'required',
        ]);
        if($validator->fails()){
            return response()->json(['error'=>$validator->messages()],401);
        }
        $event = Event::create([
            'id_user' => $id_user,
            'id_type' => $request->id_type,
            'id_planner' => NULL,
            'num_of_people' => $request->num_of_people,
            'budget' => $request->budget,
            'id_location' => $request->id_location,
            'time_date' => $request->time_date,
//            'date' => $request->date,
            'detail' => $request->detail,
            'reserved'=>"Not prepared yet",
            'time_check' => "1111-11-11 11:11:11",
            'date_change'=>"1111-11-11 11:11:11"
            //this two columns are not nullable so we need a default values for it
        ]);
        $user_pocket = User::find($id_user);
        $pocket = $user_pocket->pocket;
        $budget = $request->budget;
        if($budget <= $pocket){
            $newPocket =  $pocket - $budget;
            $user_pocket->update([
                'pocket'=>$newPocket
            ]);
        }
        else{
            return response()->json(['error' => 'you do not have enough money for this event'], 400);
        }
        $date_change = Carbon::parse($event->created_at)->addDay(4)->toDateString();
        $time_check = Carbon::parse($event->created_at);
        $event->update([
            'date_change'=>$date_change,
            'time_check'=>$time_check
        ]);
        if ($event->save()) {
            return response()->json([
                'id'=>$event->id
            ], 201);
        }
        return response()->json(['error' => 'Provide proper details'], 400);
    }




//can use this api after the ending of date change
    public function eventInProgress(Request $request){
        $id_planner=Auth::id();
        $check=Event::find($request->id);
        if (!$check) {
            return response()->json(['message' => 'Event not found'], 404);
        }
        if ($check->reserved == 'Rejected'||$check->reserved == 'canceled') {
            return response()->json(['message' => 'Cannot update or change information for this event'], 403);
        }
        $time_check = Carbon::now()->toDateTimeString();
        $check->update([
            'id_planner'=>$id_planner,
            'reserved'=>'in progress',
            'time_check'=>$time_check
        ]);
        return response()->json(['message'=>'the update process has been done successfully'],200);
    }



    public function eventReserved(Request $request){
        $check=Event::find($request->id);
        if (!$check) {
            return response()->json(['message' => 'Event not found'], 404);
        }
        if ($check->reserved == 'Rejected'||$check->reserved == 'canceled') {
            return response()->json(['message' => 'Cannot update or change information for this event'], 403);
        }
        $time_check = Carbon::now()->toDateTimeString();
        $check->update([
            'reserved'=>'reserved',
            'time_check'=>$time_check
        ]);
        return response()->json(['message'=>'the update process has been done successfully'],200);
    }



    public function eventRejected(Request $request){
        $check=Event::find($request->id);
        if (!$check) {
            return response()->json(['message' => 'Event not found'], 404);
        }
        if ($check->reserved == 'canceled') {
            return response()->json(['message' => 'Cannot update or change information for a canceled event'], 403);
        }
        $time_check = Carbon::now()->toDateTimeString();
        $check->update([
            'reserved'=>'Rejected',
            'time_check'=>$time_check
        ]);
        return response()->json(['message'=>'the update process has been done successfully'],200);
    }





    public function eventCanceled(Request $request){
        $check=Event::find($request->id);
        if (!$check) {
            return response()->json(['message' => 'Event not found'], 404);
        }
        if ($check->reserved == 'Rejected') {
            return response()->json(['message' => 'Cannot update or change information for a rejected event'], 403);
        }
        if($check->created_at>=$check->date_change){
            return response()->json(['message' => 'the change time has ended'], 403);
        }
        $time_check = Carbon::now()->toDateTimeString();
        $check->update([
            'reserved'=>'canceled',
            'time_check'=>$time_check
        ]);
        return response()->json(['message'=>'the update process has been done successfully'],200);
    }




//when they use this api will they send all the information (the updated and not updated)?
    public function eventUpdate(Request $request){
        $check=Event::find($request->id);
        if (!$check) {
            return response()->json(['message' => 'Event not found'], 404);
        }
        if ($check->reserved == 'Rejected') {
            return response()->json(['message' => 'Cannot update or change information for a rejected event'], 403);
        }

        $validator = Validator::make($request->all(),[
            'num_of_people' => 'required',
            'budget' => 'required',
            'id_location' => 'required',
            'time_date' => 'required',
//            'date' => 'required',
            'detail' => 'required',
        ]);
        $currentTime = now();
        if($validator->fails()){
            return response()->json(['error'=>$validator->messages()],401);
        }
        else{
            $event = Event::find($request->id);
            if($currentTime >= $event->date_change){
                return response()->json(['message' => 'you are not allowed to change this event'], 404);
            }
            if($event){
                $event->update([
                    'num_of_people' => $request->num_of_people,
                    'budget' => $request->budget,
                    'id_location' => $request->id_location,
                    'time_date' => $request->time_date,
//                    'date' => $request->date,
                    'detail' => $request->detail,
                    'reserved'=> 'Not prepared yet'
                ]);
                return response()->json(['message'=>'the update process has been done successfully'],200);
            }
            else{
                return response()->json(['message'=>'the update process has not been done'],404);
            }
        }
    }


    public function userEvent(Request $request){
        $id_user=Auth::id();
        $events=Event::where('id_user',$id_user)->get();
        if (!$events) {
            return response()->json(['message' => 'user has no events'], 404);
        }
        return $events;
    }

    public function userEventInProgress (Request $request){
        $id_user=Auth::id();
        $events=Event::where('id_user',$id_user)->where('reserved','in progress' )->get();
        if (!$events) {
            return response()->json(['message' => 'user has no events'], 404);
        }
        return $events;
    }

    public function userEventRejected (Request $request){
        $id_user=Auth::id();
        $events=Event::where('id_user',$id_user)->where('reserved','Rejected' )->get();
        if (!$events) {
            return response()->json(['message' => 'user has no events'], 404);
        }
        return $events;
    }

    public function userEventreserved (Request $request){
        $id_user=Auth::id();
        $events=Event::where('id_user',$id_user)->where('reserved','reserved' )->get();
        if (!$events) {
            return response()->json(['message' => 'user has no events'], 404);
        }
        return $events;
    }

    public function foodCheck(Request $request) {
        $updated = Event_food::where('id_event', $request->id_event)
            ->where('id_restaurant_food', $request->id_restaurant_food)
            ->update(['check' => 'prepared']);

        if (!$updated) {
            return response()->json(['message' => 'user has no food'], 404);
        }

        return response()->json(['message' => 'food is prepared'], 200);
    }



    public function equipmentCheck(Request $request) {
        $updated = Event_equipment::where('id_event', $request->id_event)
            ->where('id_equipment', $request->id_equipment)
            ->update(['check' => 'prepared']);

        if (!$updated) {
            return response()->json(['message' => 'user has no equipment'], 404);
        }

        return response()->json(['message' => 'equipment is prepared'], 200);
    }





    public function createEvent(Request $request)
    {
        $request->validate([
            'id_type' => 'required|exists:types,id',
            'id_planner' => 'required|exists:planners,id',
            'num_of_people' => 'required|string',
            'budget' => 'required|string',
            'id_location' => 'required|exists:locations,id',
            'time_date' => 'required|date_format:Y-m-d H:i',
//            'date' => 'required|date',
            'detail' => 'required|in:with_details,without_details',
        ]);

        $time_Check = Carbon::now();
        $date_Change = $time_Check->copy()->addDays(2);

        $event = Event::create([
            'id_user' => $request->id_user,
            'id_type' => $request->id_type,
            'id_planner' => $request->id_planner,
            'num_of_people' => $request->num_of_people,
            'budget' => $request->budget,
            'id_location' => $request->id_location,
            'time_date' => $request->time_date,
//            'date' => $request->date,
            'detail' => $request->detail,
            'reserved' => 'no',
            'time_check' => $time_Check,
            'date_change' => $date_Change,
        ]);

        return response()->json(['message' => 'Event created successfully', 'event' => $event], 201);
    }





//
//
//    public function updateEvent(Request $request)
//    {
//        $event = Event::find($request->id);
//
//        if (!$event) {
//            return response()->json(['message' => 'Event not found'], 404);
//        }
//
//        // Ensure the current user is the owner of the event
//        if ($event->id_user !== Auth::id()) {
//            return response()->json(['message' => 'Unauthorized'], 403);
//        }
//
//        // Check if the update is within the allowed period
//        $now = Carbon::now();
//        $dateChangeAllowed = Carbon::parse($event->date_change)->addDays(2);
//
//        if ($now->greaterThan($dateChangeAllowed)) {
//            return response()->json(['message' => 'Update period has expired'], 403);
//        }
//
//        $request->validate([
//            'id_type' => 'sometimes|exists:types,id',
//            'id_planner' => 'sometimes|exists:planners,id',
//            'num_of_people' => 'sometimes|string',
//            'budget' => 'sometimes|string',
//            'id_location' => 'sometimes|exists:locations,id',
//            'time' => 'sometimes|date_format:H:i',
//            'date' => 'sometimes|date',
//            'detail' => 'sometimes|in:with_details,without_details',
//        ]);
//
//        $event->update($request->all());
//
//        return response()->json(['message' => 'Event updated successfully', 'event' => $event], 200);
//    }
//
//







}
