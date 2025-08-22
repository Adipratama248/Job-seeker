<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UserController;
Route::post('/register', [UserController::class, 'registerUser']);
Route::put('/updateUser/{id}', [UserController::class, 'updateUser']);
Route::get('/user/{id}', [UserController::class, 'getUser']);
Route::get('/user', [UserController::class, 'getAllUsers']);
Route::delete('/deleteUser/{id}', [UserController::class, 'deleteUser']);

use App\Http\Controllers\SocietyController;
Route::post('/registerSociety', [SocietyController::class, 'registerSociety']);
Route::put('/updateSociety/{id}', [SocietyController::class, 'updateSociety']);
Route::get('/society/{id}', [SocietyController::class, 'getSociety']);
Route::get('/societies', [SocietyController::class, 'getAllSocieties']);
Route::delete('/deleteSociety/{id}', [SocietyController::class, 'deleteSociety']);

use App\Http\Controllers\CompanyController;
Route::get('/companies', [CompanyController::class, 'index']);
Route::get('/company/{id}', [CompanyController::class, 'show']);
Route::post('/company', [CompanyController::class, 'store']);
Route::put('/company/{id}', [CompanyController::class, 'update']);

use App\Http\Controllers\Available_PositionController;
Route::get('/available-positions', [Available_PositionController::class, 'index']);
Route::get('/available-position/{id}', [Available_PositionController::class, 'show']);
Route::post('/available-position', [Available_PositionController::class, 'store']);
Route::put('/available-position/{id}', [Available_PositionController::class, 'update']);

use App\Http\Controllers\Position_AppliedController;
Route::get('/positions-applied', [Position_AppliedController::class, 'index']);
Route::get('/position-applied/{id}', [Position_AppliedController::class, 'show']);
Route::post('/position-applied', [Position_AppliedController::class, 'store']);
Route::put('/position-applied/{id}', [Position_AppliedController::class, 'update']);

use App\Http\Controllers\PortofolioController;
Route::get('/portofolios', [PortofolioController::class, 'index']);
Route::get('/portofolio/{id}', [PortofolioController::class, 'show']);
Route::post('/portofolio', [PortofolioController::class, 'store']);
Route::put('/portofolio/{id}', [PortofolioController::class, 'update']);
Route::delete('/portofolio/{id}', [PortofolioController::class, 'destroy']); 