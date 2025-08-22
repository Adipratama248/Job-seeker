<?php

namespace App\Http\Controllers;
use App\Models\user;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController
{
    public function registerUser(Request $request)
    { 

        $validator = Validator::make($request->all(),[
            'name'  => 'required',
            'email'     => 'required|email|unique:users',
            'password'  => 'required|min:8|',
            'role'      => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password'  => bcrypt($request->password),
            'role' => $request->role,
        ]);

                //return response JSON user is created
                if($user) {
                    return response()->json([
                        'success' => true,
                        'user'    => $user,  
                    ], 201);
                    // return redirect()->route('register')->with('success', 'Registrasi berhasil! Silakan login.');
                }

                return response()->json([
                    'success' => false,
                ], 409);
    }

    public function updateUser(Request $request,$id)
    {
        $validator = Validator::make($request->all(), [
            'name'      => 'sometimes|required',
            'email'     => 'sometimes|required|email|unique:users,email,' . $request->id,
            'password'  => 'sometimes|nullable|min:8',
            'role'      => 'sometimes|required',
        ]);

                if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        $user = User::find($id);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'user not found'
            ], 404);
        }
        
        $user->update($request->only([
            'name',
            'email',
            'password',
            'role'    
        ]));
        
        return response()->json([
            'success' => true,
            'user'    => $user,
        ], 200);
    }

    public function getUser($id)
    {

        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'user' => $user
        ], 200);
    }

    public function getAllUsers()
    {
        $users = User::all();

        return response()->json([
            'success' => true,
            'users' => $users
        ], 200);
    }

    public function deleteUser(Request $request)
    {
        $id = $request->id;

        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully'
        ], 200);
    }

}
