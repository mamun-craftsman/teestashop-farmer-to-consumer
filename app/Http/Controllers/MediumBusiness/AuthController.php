<?php

namespace App\Http\Controllers\MediumBusiness;

use App\Http\Controllers\Controller;
use App\Helpers\ImageProcessor;
use App\Models\MediumBusiness;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function showRegisterForm()
    {
        return view('Auths.medium-business-register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone' => 'required|regex:/^01[3-9]\d{8}$/|unique:users,phone',
            'image' => 'required|image|max:2048',
            'trade_certificate' => 'required|file|mimes:jpg,jpeg,png,pdf|max:4096',
            'division' => 'required|integer',
            'district' => 'required|integer',
            'upazila' => 'required|integer',
            'union' => 'required|integer',
            'address' => 'required|string|max:255',
            'nid' => 'required|string|max:20|unique:medium_businesses,nid',
            'subcategories' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            // Process image
            $imagePath = null;
            if ($request->hasFile('image')) {
                $processed = ImageProcessor::resizeToFixed($request->file('image'), 300, 300);
                $path = 'medium_businesses/' . uniqid().'.jpg';
                $imagePath = ImageProcessor::save($processed, $path);

                if (!$imagePath) {
                    $fallbackPath = 'medium_businesses/' . uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
                    $request->file('image')->storeAs('public', $fallbackPath);
                    $imagePath = $fallbackPath;
                }
            }

            // Process certificate
            $certificatePath = null;
            if ($request->hasFile('trade_certificate')) {
                $certificatePath = $request->file('trade_certificate')->store('trade_certificates', 'public');
            }

            $user = User::create([
                'name' => $request->name,
                'phone' => $request->phone,
                'image' => $imagePath,
                'role' => 'medium_business',
                'password' => Hash::make('medium123')
            ]);

            MediumBusiness::create([
                'user_id' => $user->id,
                'division_id' => $request->division,
                'district_id' => $request->district,
                'upazila_id' => $request->upazila,
                'union_id' => $request->union,
                'address' => $request->address,
                'nid' => $request->nid,
                'desired_products' => json_encode($request->subcategories ?? []),
                'trade_certificate' => $certificatePath,
            ]);

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Medium Business registered successfully!'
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
}
