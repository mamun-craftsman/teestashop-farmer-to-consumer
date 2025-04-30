<?php

namespace App\Http\Controllers\Consumer;

use App\Http\Controllers\Controller;
use App\Models\Consumer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function showRegisterForm()
    {
        return view('Auths.consumer-register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone' => 'nullable|regex:/^01[3-9]\d{8}$/|unique:users,phone',
            'email' => 'nullable|email|unique:users,email',
            'division' => 'required|integer',
            'district' => 'required|integer',
            'upazila' => 'required|integer',
            'union' => 'required|integer'
        ]);

        if (!$request->phone && !$request->email) {
            return response()->json([
                'success' => false,
                'message' => 'At least one of Phone or Email is required.'
            ], 422);
        }

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            $user = User::create([
                'name' => $request->name,
                'phone' => $request->phone,
                'email' => $request->email,
                'role' => 'consumer',
                'password' => Hash::make('consumer123')
            ]);

            Consumer::create([
                'user_id' => $user->id,
                'division_id' => $request->division,
                'district_id' => $request->district,
                'upazila_id' => $request->upazila,
                'union_id' => $request->union,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Consumer registered successfully.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Registration failed.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
