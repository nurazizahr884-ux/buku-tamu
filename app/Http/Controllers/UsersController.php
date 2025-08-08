<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsersController extends Controller
{
    public function index()
    {
         $users = User::latest()->paginate(10);
        return [
            "status" => 1,
            "data" => $users
        ];
    }

    public function store(Request $request)
    {
         $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        $users = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return [
            "status" => 1,
            "data" => $users
        ];
    }

    public function show(User $user)
    {
         return [
            "status" => 1,
            "data" => $user
        ];
    }

    public function update(Request $request, $id)
    {
        $users = User::find($id); 

        if (!$users) {
            return [
                "status" => 0,
                "msg" => "User not found"
            ];
        }

        // Update data
        $users->name = $request->name;
        $users->email = $request->email;
        $users->save(); 

        return [
            "status" => 1,
            "data" => $users,
            "msg" => "User updated successfully"
        ];
    }

    public function destroy($id)
    {
        $users = User::find($id);

        if (!$users) {
            return [
                "status" => 0,
                "msg" => "User not found"
            ];
        }

        $users->delete(); 

        return [
            "status" => 1,
            "data" => [],
            "msg" => "User deleted successfully"
        ];

    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        $users = User::where('email', $request->email)->first();

        if ($users && Hash::check($request->password, $users->password)) {
            $token = $users->createToken('auth_token')->plainTextToken;

            return response()->json([
                'status' => 1,
                'message' => 'Login successful',
                'access_token' => $token,
                'token_type' => 'Bearer'
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Invalid email or password'
            ], 401);
        }
    }

    public function logout(Request $request)
    {
         $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => 1,
            'message' => 'Logout successful'
        ], 200);
    }

    public function me(Request $request)
    {
        return response()->json($request->user());
    }

}
