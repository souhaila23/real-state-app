<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\VisitController;

Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login',    [AuthController::class, 'login']);

Route::get('/properties/search', [PropertyController::class, 'search']);

Route::get('/properties', [PropertyController::class, 'index']); // liste
Route::get('/properties/{id}', [PropertyController::class, 'show']); // détail


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me',     [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Annonces
    Route::post('/properties',       [PropertyController::class, 'store'])->middleware('role:agent');
    Route::put('/properties/{id}',   [PropertyController::class, 'update'])->middleware('role:agent');
    Route::delete('/properties/{id}', [PropertyController::class, 'destroy'])->middleware('role:agent');

    // Visites
    // Client
    Route::post('/visits/request', [VisitController::class, 'requestVisit']);
    Route::get('/visits/my', [VisitController::class, 'myVisits']);
    Route::patch('/visits/{id}/reschedule', [VisitController::class, 'reschedule']); // client
    Route::delete('/visits/{id}/cancel', [VisitController::class, 'cancel']); // client

    // Agent
    Route::middleware('role:agent')->group(function () {
    Route::get('/visits/all', [VisitController::class, 'allVisits']);
    Route::patch('/visits/{visit}/status', [VisitController::class, 'updateStatus']);
    });

    //categories

});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/messages/send', [MessageController::class, 'sendMessage']);
    Route::get('/messages/{conversationId}', [MessageController::class, 'getMessages']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [ProfileController::class, 'getProfile']);
    Route::post('/profile', [ProfileController::class, 'updateProfile']);
     Route::post('/profile/change-password', [ProfileController::class, 'changePassword']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/chat', [ChatController::class, 'send']);
});