<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// // Simple register view route
// Route::get('/register', function () {
//     return view('register');
// })->name('register');

// // Basic login routes (GET shows form, POST attempts simple validation)
// Route::get('/login', function () {
//     return view('login');
// })->name('login');

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

// Route::post('/login', function (Request $request) {
//     $data = $request->validate([
//         'email' => 'required|email',
//         'password' => 'required',
//     ]);

//     $user = User::where('email', $data['email'])->first();
//     if (! $user || ! Hash::check($data['password'], $user->password)) {
//         return back()->with('error', 'Credentials not match')->withInput();
//     }

//     // Simple login: set session user id (not using auth guard here)
//     $request->session()->put('user_id', $user->id);
//     return redirect('/');
// })->name('login.attempt');

// // POST route to register a user via Admin\UserController
// Route::post('/register', [\App\Http\Controllers\Admin\UserController::class, 'registerUser'])
//     ->name('register.store');