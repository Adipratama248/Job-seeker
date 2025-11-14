<?php

namespace App\Http\Controllers\Admin;
use App\Models\user;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController
{
    
    public function registerUser(Request $request)
    { 

        // only accept roles that exist in the DB enum: HRD, Society
    $validator = Validator::make($request->all(), [
        'name'      => 'required|string|max:255',
        'email'     => 'required|email|unique:users,email',
        'password'  => 'required|min:8',
        'role'      => 'required|in:HRD,Society',
    ], [
        'email.unique' => 'Email sudah terdaftar. Silakan gunakan email lain.',
        'role.in' => 'Role harus HRD atau Society.',
    ]);

        if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validasi gagal',
            'errors'  => $validator->errors(),
        ], 422); // HTTP 422 = Unprocessable Entity
    }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password'  => bcrypt($request->password),
            'role' => $request->role,
        ]);

                // //return response JSON user is created
                // if($user) {
                //     return redirect()->
                //     route('login')->
                //     with('success', 'Registrasi berhasil! Silakan login.');
                // }

        return response()->json([
            'success' => true,
            'message' => 'Registrasi berhasil! Silakan login.',
            'user'    => $user,
        ], 201);
    }


    public function updateUser(Request $request)
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'name'      => 'sometimes|required',
            'email'     => 'sometimes|required|email|unique:users,email,' . $user->id,
            'password'  => 'sometimes|nullable|min:8',
            'role'      => 'sometimes|required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }
        
        $data = $request->only([
            'name',
            'email',
            'password',
            'role'    
        ]);

        // Hash password jika ada yang dikirim
        if (!empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);
        
        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diupdate',
            'user'    => $user,
        ], 200);
    }

    public function getUser(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data user berhasil diambil',
            'user' => $user
        ], 200);
    }

    public function getAllUsers()
    {
        $users = User::all();

        return response()->json([
            'success' => true,
            'message' => 'Data semua user berhasil diambil',
            'users' => $users
        ], 200);
    }

    public function deleteUser(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User berhasil dihapus'
        ], 200);
    }

}
