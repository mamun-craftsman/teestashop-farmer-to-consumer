<?php

namespace App\Http\Controllers\SmallBusiness;
use App\Http\Controllers\Controller;
use App\Helpers\ImageProcessor;
use App\Models\SmallBusiness;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function showRegisterForm()
    {
        return view('Auths.small-business-register');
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
            'address' => 'required|string|max:255',
            'nid' => 'required|string|max:20|unique:small_businesses,nid',
            'subcategories' => 'nullable|array',
            'agreement' => 'accepted'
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
                $path = 'small-business/' . uniqid().'.jpg';
                $imagePath = ImageProcessor::save($processed, $path);

                if (!$imagePath) {
                    $fallbackPath = 'small-business/' . uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
                    $request->file('image')->storeAs('public', $fallbackPath);
                    $imagePath = $fallbackPath;
                }
            }

            $user = User::create([
                'name' => $request->name,
                'phone' => $request->phone,
                'image' => $imagePath,
                'role' => 'small_business',
                'password' => Hash::make('smallbiz123')
            ]);

            SmallBusiness::create([
                'user_id' => $user->id,
                'division_id' => $request->division,
                'district_id' => $request->district,
                'upazila_id' => $request->upazila,
                'union_id' => $request->union,
                'address' => $request->address,
                'nid' => $request->nid,
                'desired_products' => json_encode($request->subcategories ?? [])
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Small business registered successfully.'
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
