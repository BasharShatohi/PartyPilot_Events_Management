<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use http\Env\Response;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function orderTasks(Request $request){

        $request->validate([
            'id_event' => 'required|exists:events,id',
            'tasks' => 'required|array',
            'tasks.*.task'=>'required|string|max:255',
            'tasks.*.task_time' =>'required'
        ]);
        $schedule = [];
        foreach ($request->tasks as $taskdata){
            $schedule[] = Schedule::create([
                'id_event' => $request->id_event,
                'task' => $taskdata['task'],
                'task_time' => $taskdata['task_time'],
            ]);
        }

        return response()->json($schedule,201);


//        $request->validate([
//            'id_event' => 'required|exists:events,id',
//            'tasks' => 'required|array',
//            'tasks.*' => 'required|string|regex:/\(.+\,.+\)/',
//        ]);
//
//        $schedules = [];
//
//        foreach ($request->tasks as $taskString) {
//            preg_match('/\((.+),(.+)\)/', $taskString, $matches);
//            $task = $matches[1];
//            $task_time = date('Y-m-d H:i:s', strtotime($matches[2]));
//
//            $schedules[] = Schedule::create([
//                'id_event' => $request->id_event,
//                'task' => $task,
//                'task_time' => $task_time,
//            ]);
//        }
//
//        return response()->json($schedules, 201);

    }





    public function showSchedule(){
        $schedule = Schedule::orderBy('task_time')->get()->groupBy('id_event')->map(function($tasks, $eventId) {
                return [
                    'id_event' => $eventId,
                    'tasks' => $tasks->map(function($task) {
                        return [
                            'task' => $task->task,
                            'task_time' => $task->task_time,
                        ];
                    })
                ];
            });
//        $schedule = Schedule::orderBy('task_time')->get(['id_event','task','task_time']);
        return response()->json($schedule);
    }




    public function showEventSchedule(Request $request){
        $request->validate([
            'id_event' => 'required|exists:events,id',
        ]);
        $schedule = Schedule::where('id_event' ,$request->id_event);

        if(!$schedule){
            return response()->json(['message'=>'schedule event not found',404]);
        }

        $schedules = $schedule->orderBy('task_time')->get()->groupBy('id_event')->map(function($tasks, $eventId) {
            return [
                'id_event' => $eventId,
                'tasks' => $tasks->map(function($task) {
                    return [
                        'task' => $task->task,
                        'task_time' => $task->task_time,
                    ];
                })
            ];
        });

        return response()->json($schedules,200);
    }


    public function showEventSchedule2($id_event)
    {
        $schedules = Schedule::where('id_event', $id_event)
            ->orderBy('task_time')
            ->get()
            ->map(function($task) {
                return [
                    'task' => $task->task,
                    'task_time' => $task->task_time,
                ];
            });

        if ($schedules->isEmpty()) {
            return response()->json(['message' => 'No tasks found for this event.'], 404);
        }

        return response()->json([
            'id_event' => $id_event,
            'tasks' => $schedules
        ]);
    }




}

