<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ScheduleController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/buses', [App\Http\Controllers\BusController::class, 'index']);
Route::get('/schedules/{schedule}/seats', [ScheduleController::class, 'seats']);
Route::post('/payment-update', [BookingController::class, 'paymentUpdate'])->middleware('auth:sanctum');
Route::post('/lock-seats', [BookingController::class, 'lockSeats'])->middleware('auth:sanctum');
Route::get('/booking-details/{id}', [BookingController::class, 'showBooking']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/create-payment-intent', [PaymentController::class, 'createPaymentIntent']);







Route::apiResource('posts', PostController::class);

