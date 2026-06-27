<?php

use App\Http\Controllers\EventEquipmentController;
use App\Http\Controllers\EventFoodController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\TypeEquipmentController;
use App\Http\Controllers\TypeFoodController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RestaurantController;
use App\Http\Controllers\PlannerController;
use App\Http\Controllers\PlannerManagerController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\TypeController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
//dsaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa


//web.php

//    Route::post('registerPlanner',[PlannerManagerController::class,'registerPlanner']);
//    Route::get('showPlanner',[PlannerManagerController::class,'showPlanner']);
//    Route::get('deletePlanner',[PlannerManagerController::class,'deletePlanner']);
//    Route::post('updatePlanner',[PlannerController::class,'updatePlanner']);
//    Route::get('showEvents',[EventController::class,'showEvents']);
//    Route::get('showUser',[UserController::class,'showUser']);
//    Route::post('blockUser',[UserController::class,'blockUser']);
//    Route::post('unblockUser',[UserController::class,'unblockUser']);
//    Route::post('addPocket',[ManagerController::class,'addPocket']);


//    Route::get('showFood',[FoodController::class,'showFood']);
//    Route::Post('showAllEquipments',[EquipmentController::class,'showAllEquipments']);
//    Route::post('addFood',[FoodController::class,'addFood']);
//    Route::post('updateFood',[FoodController::class,'updateFood']);
//    Route::Post('addEquipment',[EquipmentController::class,'addEquipment']);

//    Route::post('addRestaurant',[RestaurantController::class,'addRestaurant']);
//    Route::get('showAllRestaurant',[RestaurantController::class,'showAllRestaurant']);
//    Route::post('updateRestaurant',[RestaurantController::class,'updateRestaurant']);
//    Route::get('deleteRestaurant',[RestaurantController::class,'deleteRestaurant']);


//    Route::post('addLocation',[LocationController::class,'addLocation']);
//    Route::post('updateLocation',[LocationController::class,'updateLocation']);
//    Route::get('showAllLocation',[LocationController::class,'showAllLocation']);
//    Route::Post('updateEquipment',[EquipmentController::class,'updateEquipment']);









//api.php


//True
//Route::get('showUserProfile2',[UserController::class,'showUserProfile2']);
//Route::get('showUserProfile/{id}',[UserController::class,'showUserProfile']);
//
//

//
//



//Route::post('createEvent',[EventController::class,'createEvent']);
//Route::post('updateEvent',[EventController::class,'updateEvent']);


// true
Route::post('chooseEquipment',[EventEquipmentController::class,'chooseEquipment']);
Route::post('chooseFood',[EventFoodController::class,'chooseFood']);


//Route::get('showtypeoffood',[FoodController::class,'showtypeoffood']);




//Route::get('showEventPlanner',[EventController::class,'showEvents']);






Route::middleware('auth:sanctum')->get('/user', function (Request $request) {});

    Route::post('registerUser',[UserController::class,'registerUser']);
    Route::post('loginUser',[UserController::class,'loginUser']);

    Route::post('registerPlanner',[PlannerManagerController::class,'registerPlanner']);
    Route::post('loginPlanner',[PlannerController::class,'loginPlanner']);


    Route::post('registerManager',[ManagerController::class,'registerManager']);
    Route::post('loginManager',[ManagerController::class,'loginManager']);


Route::group(['middleware' => 'auth:sanctum'], function() {



    Route::get('showManagerProfile',[ManagerController::class,'showManagerProfile']);
    Route::get('showPlannerProfile',[PlannerManagerController::class,'showPlannerProfile']);




    Route::get('logoutUser',[UserController::class,'logoutUser']);
    Route::post('updateUser',[UserController::class,'updateUser']);
    Route::get('showUser1',[UserController::class,'showUser1']);
    Route::get('showUserProfile',[UserController::class,'showUserProfile']);



    Route::post('orderTasks',[ScheduleController::class,'orderTasks']);
    Route::get('showSchedule',[ScheduleController::class,'showSchedule']);
    Route::get('showEventSchedule',[ScheduleController::class,'showEventSchedule']);


    Route::Post('addType',[TypeController::class,'addType']);
    Route::Post('addEquipment',[EquipmentController::class,'addEquipment']);




    Route::get('checkState',[UserController::class,'checkState']);
    Route::post('blockUser',[UserController::class,'blockUser']);
    Route::post('unblockUser',[UserController::class,'unblockUser']);

    Route::post('addRestaurant',[RestaurantController::class,'addRestaurant']);
    Route::post('updateRestaurant',[RestaurantController::class,'updateRestaurant']);
    Route::get('deleteRestaurant1',[RestaurantController::class,'deleteRestaurant1']);
    Route::get('showAllRestaurant1',[RestaurantController::class,'showAllRestaurant1']);

    Route::post('addLocation',[LocationController::class,'addLocation']);
    Route::post('updateLocation',[LocationController::class,'updateLocation']);
    Route::get('showAllLocation1',[LocationController::class,'showAllLocation1']);

    Route::post('addFood',[FoodController::class,'addFood']);
    Route::post('updateFood',[FoodController::class,'updateFood']);
    Route::get('showFood1',[FoodController::class,'showFood1']);


    Route::post('addTypeFood',[TypeFoodController::class,'addTypeFood']);
    Route::post('updateTypeFood',[TypeFoodController::class,'updateTypeFood']);
    Route::get('showTypeFood',[TypeFoodController::class,'showTypeFood']);

//    Route::get('showtypeoffood',[FoodController::class,'showtypeoffood']);


    Route::Post('addEquipment',[EquipmentController::class,'addEquipment']);
    Route::Post('updateEquipment',[EquipmentController::class,'updateEquipment']);


    Route::post('addTypeEquipment',[TypeEquipmentController::class,'addTypeEquipment']);
    Route::post('updateTypeEquipment',[TypeEquipmentController::class,'updateTypeEquipment']);
    Route::get('showTypeEquipment',[TypeEquipmentController::class,'showTypeEquipment']);



    Route::get('logoutPlanner',[PlannerController::class,'logoutPlanner']);
    Route::post('updatePlanner',[PlannerController::class,'updatePlanner']);
    Route::get('deletePlanner1',[PlannerManagerController::class,'deletePlanner1']);
    Route::get('showPlanner1',[PlannerManagerController::class,'showPlanner1']);


    Route::post('logoutManager',[ManagerController::class,'logoutManager']);

    Route::Post('updateEquipment',[EquipmentController::class,'updateEquipment']);
    Route::get('showAllEquipments1',[EquipmentController::class,'showAllEquipments1']);

    Route::get('showEvents1',[EventController::class,'showEvents1']);


    Route::get('userEventInProgress',[EventController::class,'userEventInProgress']);
    Route::get('userEventRejected',[EventController::class,'userEventRejected']);
    Route::get('userEventreserved',[EventController::class,'userEventreserved']);
    Route::post('createEvent1',[EventController::class,'createEvent1']);
    Route::post('addDetaileToDetailedEvent',[EventController::class,'addDetaileToDetailedEvent']);
    Route::post('addUndetailedEvent',[EventController::class,'addUndetailedEvent']);
    Route::post('addEvent',[EventController::class,'addEvent']);
    Route::post('eventInProgress',[EventController::class,'eventInProgress']);
    Route::post('eventReserved',[EventController::class,'eventReserved']);
    Route::post('eventRejected',[EventController::class,'eventRejected']);
    Route::post('eventCanceled',[EventController::class,'eventCanceled']);
    Route::post('eventUpdate',[EventController::class,'eventUpdate']);
    Route::get('userEvent',[EventController::class,'userEvent']);
    Route::get('foodCheck',[EventController::class,'foodCheck']);
    Route::get('equipmentCheck',[EventController::class,'equipmentCheck']);

    Route::post('addPocket',[ManagerController::class,'addPocket']);
    Route::get('getPocket/{id}',[UserController::class,'getPocket']);
    Route::get('getPocket2',[UserController::class,'getPocket2']);


});
