<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{

        public function index()
        {
                $users = User::all();
                return response()->json($users);
        }

        public function show(User $user)
        {
                return response()->json($user);
        }

        public function register(Request $request)
        {
                $validator = Validator::make($request->all(), [
                        'name' => 'required|string|max:255',
                        'email' => 'required|string|email|unique:users',
                        'password' => 'required|string|min:8|confirmed',
                ], [
                        'name.required' => 'Name filed can not be empty',
                        'email.unique' => 'This email is already registered.',
                        'password.confirmed' => 'Passwords do not match.',
                ]);


                if ($validator->fails()) {
                        return response()->json([
                                'status' => 'error',
                                'errors' => $validator->errors()
                        ], 422);
                }


                $user = User::create([
                        'name' => $request->name,
                        'email' => $request->email,
                        'password' => Hash::make($request->password),
                ]);

                return response()->json(['message' => 'User created!'], 201);
        }

        public function login(Request $request)
        {
                $user = User::where('email', $request->email)->first();
                if (!$user || !Hash::check($request->password, $user->password)) {
                        return response(['success' => false, 'message' => 'Invalid credentials'], 401);
                }

                $token = $user->createToken('myapptoken')->plainTextToken;
                return response()->json(['user' => $user, 'token' => $token], 201);
        }

        public function logout(Request $request)
        {

                $request->user()->currentAccessToken()->delete();

                return response()->json([
                        'message' => 'Successfully logged out'
                ], 200);
        }


        public function update(Request $request)
        {
                $user = $request->user();
                $fields = $request->validate(
                        [
                                'name' => 'sometimes|string',
                                'email' => 'sometimes|email|string|unique:users,email,' . $user->id,
                        ],
                        [
                                'email.unique' => 'This email is already registered.',
                        ]
                );

                $user->update($fields);
                return response()->json([
                        'user' => $user,
                        'message' => 'Profile updated!'
                ], 201);
        }

        public function destroy(Request $request)
        {
                $user = $request->user();
                $user->tokens()->delete();
                $user->delete();

                return response()->json([
                        'message' => 'Account deleted successfully',
                        'Success' => true,
                ], 200);
        }

        public function deleteUser(User $user)
        {
                $user->tokens()->delete();
                $user->delete();

                return response()->json([
                        'message' => 'Account deleted successfully',
                        'Success' => true,
                ], 200);
        }
}
