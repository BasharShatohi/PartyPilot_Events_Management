<?php

use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\PlannerController;
use App\Http\Controllers\PlannerManagerController;
use App\Http\Controllers\RestaurantController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


//Route::get('/', function () {
//    return view('welcome');
//});

Route::get('/',[ManagerController::class,'home']);

Route::get('home',[ManagerController::class,'home']);


Route::post('registerPlanner',[PlannerManagerController::class,'registerPlanner'])->name('registerPlanner');
Route::get('showPlanner',[PlannerManagerController::class,'showPlanner'])->name('showPlanner');
Route::delete('deletePlanner/{id}',[PlannerManagerController::class,'deletePlanner'])->name('deletePlanner');
Route::post('updatePlanner',[PlannerController::class,'updatePlanner'])->name('updatePlanner');
Route::get('showEvents',[EventController::class,'showEvents'])->name('showEvents');
Route::get('showUser',[UserController::class,'showUser'])->name('showUser');
Route::post('blockUser',[UserController::class,'blockUser'])->name('blockUser');
Route::post('unblockUser',[UserController::class,'unblockUser'])->name('unblockUser');
Route::post('addPocket',[ManagerController::class,'addPocket'])->name('addPocket');


Route::get('showFood',[FoodController::class,'showFood'])->name('showFood');
Route::get('showAllEquipments',[EquipmentController::class,'showAllEquipments'])->name('showAllEquipments');
Route::post('addFood',[FoodController::class,'addFood'])->name('addFood');
Route::post('updateFood',[FoodController::class,'updateFood'])->name('updateFood');
Route::Post('addEquipment',[EquipmentController::class,'addEquipment'])->name('addEquipment');
Route::Post('updateEquipment',[EquipmentController::class,'updateEquipment'])->name('updateEquipment');


Route::post('addRestaurant',[RestaurantController::class,'addRestaurant'])->name('addRestaurant');
Route::get('showAllRestaurant',[RestaurantController::class,'showAllRestaurant'])->name('showAllRestaurant');
Route::post('updateRestaurant',[RestaurantController::class,'updateRestaurant'])->name('updateRestaurant');
Route::delete('deleteRestaurant/{id}',[RestaurantController::class,'deleteRestaurant'])->name('deleteRestaurant');


Route::post('addLocation',[LocationController::class,'addLocation'])->name('addLocation');
Route::post('updateLocation',[LocationController::class,'updateLocation'])->name('updateLocation');
Route::get('showAllLocation',[LocationController::class,'showAllLocation'])->name('showAllLocation');


