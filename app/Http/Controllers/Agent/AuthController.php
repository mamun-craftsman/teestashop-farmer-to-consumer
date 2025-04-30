<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Helpers\ImageProcessor;
use App\Models\Agent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function showRegisterForm()
    {
        return view('Auths.agent-register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone' => 'required|regex:/^01[3-9]\d{8}$/|unique:users,phone',
            'image' => 'nullable|image|max:2048',
            'division' => 'required|integer',
            'district' => 'required|integer',
            'upazila' => 'required|integer',
            'union' => 'required|integer',
            'village' => 'required|string|max:255',
            'start_time' => 'required',
            'end_time' => 'required',
            'agreement' => 'accepted',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            $imagePath = null;

            if ($request->hasFile('image')) {
                $processed = ImageProcessor::resizeToFixed($request->file('image'), 300, 300);
                $path = 'agents/' . uniqid().'.jpg';
                $imagePath = ImageProcessor::save($processed, $path);

                if ($imagePath == null) {
                    $fallbackPath = 'agents/' . uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
                    $request->file('image')->storeAs('public', $fallbackPath);
                    $imagePath = $fallbackPath;
                }
            }

            $user = User::create([
                'name' => $request->name,
                'phone' => $request->phone,
                'image' => $imagePath,
                'role' => 'agent',
                'status' => 'pending',
                'password' => Hash::make('agent123'),
            ]);

            Agent::create([
                'user_id' => $user->id,
                'division_id' => $request->division,
                'district_id' => $request->district,
                'upazila_id' => $request->upazila,
                'union_id' => $request->union,
                'village' => $request->village,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Agent registered successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Registration failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function showLoginForm()
    {
        return view('Auths.login');
    }
}
