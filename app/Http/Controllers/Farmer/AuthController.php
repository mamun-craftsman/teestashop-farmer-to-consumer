<?php

namespace App\Http\Controllers\Farmer;

use App\Helpers\ImageProcessor;
use App\Http\Controllers\Controller;
use App\Models\Farmer;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // 👇 Registration
    public function showRegisterForm()
    {
        return view('Auths.farmer-register');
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
            'nid' => 'required|string|max:20|unique:farmers,nid',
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
            $imagePath = null;

            if ($request->hasFile('image')) {
                try {
                    $processed = ImageProcessor::resizeToFixed($request->file('image'), 300, 300);
                    $path = 'farmers/' . uniqid() . '.jpg';
                    $imagePath = ImageProcessor::save($processed, $path);

                    if ($imagePath == null) {
                        $fallbackPath = 'farmers/' . uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
                        $request->file('image')->storeAs('public', $fallbackPath);
                        $imagePath = $fallbackPath;
                    }
                } catch (\Exception $imageException) {
                    Log::warning('Image processing failed during farmer registration', [
                        'phone' => $request->phone,
                        'error' => $imageException->getMessage()
                    ]);
                    $imagePath = null;
                }
            }

            $user = User::create([
                'name' => $request->name,
                'phone' => $request->phone,
                'image' => $imagePath,
                'role' => 'farmer',
                'password' => Hash::make('farmer123'),
                'status' => 'pending',
            ]);

            Farmer::create([
                'user_id' => $user->id,
                'division_id' => $request->division,
                'district_id' => $request->district,
                'upazila_id' => $request->upazila,
                'union_id' => $request->union,
                'village' => $request->village,
                'nid' => $request->nid,
                'subcategories' => json_encode($request->subcategories ?? []),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Farmer registered successfully'
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();

            if ($e->getCode() == 23000 || strpos($e->getMessage(), 'Duplicate entry') !== false) {
                $field = 'phone';
                if (strpos($e->getMessage(), 'nid') !== false) {
                    $field = 'nid';
                }

                return response()->json([
                    'success' => false,
                    'errors' => [$field => ["The {$field} has already been taken."]]
                ], 422);
            }

            Log::error('Farmer registration failed', [
                'phone' => $request->phone,
                'error' => $e->getMessage(),
                'code' => $e->getCode()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Registration failed. Please try again.'
            ], 500);
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Unexpected error during farmer registration', [
                'phone' => $request->phone,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Registration failed. Please try again.'
            ], 500);
        }
    }



    // 👇 Login
    public function showLoginForm()
    {
        return view('Auths.login');
    }

    public function login(Request $request)
    {

        // ✅ Validate input
        $request->validate([
            'identifier' => 'required|string',
            'password' => 'required|string',
        ]);

        // ✅ Determine if identifier is phone or email
        $fieldType = filter_var($request->identifier, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        // ✅ Find user
        $user = User::where($fieldType, $request->identifier)->first();

        if (!$user) {
            return back()->with('error', 'No account found with this ' . $fieldType);
        }


        switch ($user->status) {
            case 'pending':
                return back()->with('info', 'Your account is pending.Please, wait for Approval and try again');
            case 'inactive':
                return back()->with('error', 'Your account is not active.');
            case 'suspended':
                return back()->with('error', 'Your account is suspended due to rule violations');
        }

        // ✅ Attempt to login
        $credentials = [
            $fieldType => $request->identifier,
            'password' => $request->password,
        ];

        $remember = $request->has('remember');

        if (!Auth::attempt($credentials, $remember)) {
            return back()->with('error', 'Incorrect password.');
        }

        $request->session()->regenerate();
        // ✅ Redirect based on role (example roles: admin, farmer, agent, etc.)
        switch ($user->role) {
            case 'admin':
                return redirect()->route('admin.dashboard')->with('success', 'Welcome, Admin!');
            case 'farmer':
                return redirect()->route('farmer.dashboard')->with('success', 'Welcome, Farmer!');
            case 'agent':
                return redirect()->route('agent.dashboard')->with('success', 'Welcome, Agent!');
            case 'store_manager':
                return redirect()->route('storemanager.dashboard')->with('success', 'Welcome, Manager!');
            case 'consumer':
                return redirect()->route('userDashboard', ['userName' => $user->username]);
            case 'small_business':
                return redirect()->route('userDashboard', ['userName' => $user->username]);
            case 'medium_business':
                return redirect()->route('userDashboard', ['userName' => $user->username]);
            default:
                return redirect()->route('home')->with('success', 'Logged in successfully!');
        }
    }

    // 👇 Forgot Password via NID
    public function showForgotForm()
    {
        // return NID input view
    }

    public function verifyNid(Request $request)
    {
        // find farmer by NID, then redirect to reset form
    }

    public function showResetForm(User $user)
    {
        // return reset password view
    }

    public function reset(Request $request, User $user)
    {
        // validate and save new password
    }
}
