<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Api\SocietyController;
use App\Http\Controllers\Api\CompanyController;
use App\Http\Controllers\Api\Available_PositionController;
use App\Http\Controllers\Api\Position_AppliedController;
use App\Http\Controllers\Api\PortofolioController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;

// Public routes (tidak perlu login)
Route::post('/login', [LoginController::class, 'login']);
Route::post('/register', [UserController::class, 'registerUser']);

// Routes yang memerlukan authentication
Route::middleware('auth:sanctum')->group(function () {
    
    // Logout untuk semua role
    Route::post('/logout', [LogoutController::class, 'logout']);
    
    // Get profile user yang sedang login
    Route::get('/profile', function (Request $request) {
        return response()->json([
            'success' => true,
            'user' => $request->user()
        ]);
    });

    // ================== ADMIN/ALL ROLES ==================
    // Hanya untuk melihat data, semua role bisa akses
    Route::get('/users', [UserController::class, 'getAllUsers']);
    Route::get('/user', [UserController::class, 'getUser']);

    // ================== HRD ONLY ROUTES ==================
    Route::middleware('role:HRD')->group(function () {
        
        // Company Management (HRD mengelola perusahaan)
        Route::post('/company', [CompanyController::class, 'registerCompany']);
        Route::put('/company/{id}', [CompanyController::class, 'update']);
        Route::delete('/company/{id}', [CompanyController::class, 'destroy']);
        Route::get('/my-company', [CompanyController::class, 'index']); // Company milik HRD sendiri
        Route::get('/company/{id}', [CompanyController::class, 'show']);
        
        // Available Position Management (HRD posting lowongan)
        Route::post('/available-position', [Available_PositionController::class, 'store']);
        Route::put('/available-position/{id}', [Available_PositionController::class, 'update']);
        Route::delete('/available-position/{id}', [Available_PositionController::class, 'destroy']);
        
        // HRD melihat semua aplikasi yang masuk
        Route::get('/positions-applied', [Position_AppliedController::class, 'index']);
        Route::get('/position-applied/{id}', [Position_AppliedController::class, 'show']);
        
        // HRD update status aplikasi (PENDING, ACCEPTED, REJECTED)
        Route::put('/position-applied/{id}', [Position_AppliedController::class, 'update']);
    }); 

    // ================== SOCIETY ONLY ROUTES ==================
    Route::middleware('role:Society')->group(function () {
        
        // Society Profile Management
        Route::post('/registerSociety', [SocietyController::class, 'registerSociety']);
        Route::put('/updateSociety', [SocietyController::class, 'updateSociety']);
        Route::get('/society/{id}', [SocietyController::class, 'getSociety']);
        Route::delete('/deleteSociety', [SocietyController::class, 'deleteSociety']);
        
        // Portofolio Management (Society buat portofolio)
        Route::get('/portofolios', [PortofolioController::class, 'index']);
        Route::get('/portofolio/{id}', [PortofolioController::class, 'show']);
        Route::post('/portofolio', [PortofolioController::class, 'store']);
        Route::put('/portofolio', [PortofolioController::class, 'update']);
        Route::delete('/portofolio', [PortofolioController::class, 'destroy']);
        
        // Society apply untuk posisi
        Route::post('/position-applied', [Position_AppliedController::class, 'store']);
        
        // Society melihat aplikasi yang dia submit
        Route::get('/my-applications', [Position_AppliedController::class, 'index']);
    });

    // ================== SHARED ROUTES (Semua Role) ==================
    // Routes yang bisa diakses oleh semua role yang sudah login
    Route::get('/companies', [CompanyController::class, 'getAllCompanies']); // Semua company dari semua user
    Route::get('/company/{id}', [CompanyController::class, 'show']);
    
    // Melihat daftar lowongan (kedua role bisa lihat)
    Route::get('/available-positions', [Available_PositionController::class, 'index']);
    Route::get('/available-position/{id}', [Available_PositionController::class, 'show']);
    
    // Melihat semua society (untuk HRD review, Society networking)
    Route::get('/societies', [SocietyController::class, 'getAllSocieties']);
    
    // Update user sendiri
    Route::put('/updateUser', [UserController::class, 'updateUser']);
    Route::delete('/deleteUser', [UserController::class, 'deleteUser']);
});