<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helper\JWTToken;
use App\Mail\OTPMAIL;
use App\Models\User;
use App\Models\UserRolePermissionList;
use Exception; // ✅ Add this at the top if not already
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\QueryException;


class UserController extends Controller
{

    
  public function UserRegistration(Request $request)
{
    try {
        // ✅ Use Validator so we can catch errors cleanly
        $validator = Validator::make($request->all(), [
            'firstName' => 'required|string|max:50',
            'lastName'  => 'required|string|max:50',
            'email'     => 'required|email|unique:users,email',
            'mobile'    => 'required|string|max:20',
            'password'  => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'failed',
                'message' => 'Validation failed',
                'errors'  => $validator->errors(),
            ], 422);
        }

        User::create([
            'firstName' => $request->input('firstName'),
            'lastName'  => $request->input('lastName'),
            'email'     => $request->input('email'),
            'mobile'    => $request->input('mobile'),
            'is_admin'  => 0,
            'photo'  => null,
            'password'  => Hash::make($request->input('password')),
        ]);

        return response()->json([
            'status'  => "success",
            'message' => "User Registration Successfully",
        ], 201);

    } catch (QueryException $e) {
        // DB errors (like unique constraint) if any slip through
        return response()->json([
            'status'  => "failed",
            'message' => "Database error",
            'error'   => $e->getMessage()
        ], 500);

    } catch (Exception $e) {
        return response()->json([
            'status'  => "failed",
            'message' => "User Registration Failed",
            'error'   => $e->getMessage()
        ], 500);
    }
}




public function UserLogin(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    $email    = $request->email;
    $password = $request->password;

    // 1) Try main users table (superadmin / vendor)
    $user = User::where('email', $email)->first();

    if ($user && Hash::check($password, $user->password)) {

        // Block inactive
        if ((int)$user->is_admin === 0) {
            return response()->json([
                'status'  => 'failed',
                'message' => 'Your account is inactive. Please contact support.'
            ], 403);
        }

        // Super Admin
        if ((int)$user->is_admin === 1) {
            Auth::guard('web')->login($user);

            return response()->json([
                'status'    => 'success',
                'message'   => 'Super admin login successful',
                'user_type' => 'super_admin'
            ]);
        }

        // Vendor Admin
        if ((int)$user->is_admin === 2) {
            Auth::guard('web')->login($user);
            $token = \App\Helper\JWTToken::CreateToken($user->email, $user->id);

            return response()->json([
                'status'    => 'success',
                'message'   => 'Vendor admin login successful',
                'user_type' => 'vendor_admin'
            ])->cookie(
                'token',
                $token,
                60 * 24 * 30,
                '/',
                null,
                false,
                true,
                false,
                'Lax'
            );
        }

        // Other user types in users table
        Auth::guard('web')->login($user);
        return response()->json([
            'status'    => 'success',
            'message'   => 'Login successful',
            'user_type' => 'other'
        ]);
    }

    // 2) Try permission users table (employee / accountant / operator under a vendor)
    $permissionUser = UserRolePermissionList::where('email', $email)->first();

    if ($permissionUser && Hash::check($password, $permissionUser->password)) {

        Auth::guard('web')->login($permissionUser);

        return response()->json([
            'status'    => 'success',
            'message'   => 'Permission user login successful',
            'user_type' => 'permission_user',
            'role'      => $permissionUser->role
        ]);
    }

    // 3) Invalid credentials
    return response()->json([
        'status'  => 'failed',
        'message' => 'Invalid email or password'
    ], 401);
}



public function sendOTPCode(Request $request)
{
    $request->validate([
        'email' => 'required|email'
    ]);

    $email = $request->input('email');
    $otp = strval(rand(10000, 99999)); // Ensure string type
    
    $user = User::where('email', $email)->first();

    if (!$user) {
        return response()->json([
            'status' => 'failed',
            'message' => 'Email not registered'
        ], 404);
    }

    // Store as string
    $user->otp = $otp;
    $user->save();

    // Send email
    Mail::to($email)->send(new OTPMAIL($otp));

    return response()->json([
        'status' => "success",
        'message' => "5-digit OTP sent to your email",
        'otp' => $otp // Remove this in production - only for testing
    ]);
}


public function VerifyOTP(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'otp' => 'required|digits:5'
    ]);

    $email = $request->input('email');
    $otp = strval($request->input('otp')); // Ensure string type

    $user = User::where('email', $email)
              ->where('otp', strval($otp)) // Compare as strings
              ->first();

    if (!$user) {
        // Detailed error logging
        $exists = User::where('email', $email)->exists();
        Log::error('OTP Verification Failed', [
            'email' => $email,
            'input_otp' => $otp,
            'db_otp' => $exists ? User::where('email', $email)->value('otp') : null,
            'reason' => $exists ? 'OTP mismatch' : 'Email not found'
        ]);
        
        return response()->json([
            'status' => 'failed',
            'message' => 'Invalid OTP or email'
        ], 401);
    }

    // Check expiration (5 minutes)
    if ($user->updated_at->addMinutes(5)->isPast()) {
        return response()->json([
            'status' => 'failed',
            'message' => 'OTP has expired'
        ], 401);
    }

    // Reset OTP
    $user->otp = null;
    $user->save();

    // Generate token
    $token = JWTToken::CreateTokenForResetPassword($user->email);

    return response()->json([
        'status' => 'success',
        'message' => 'Verification successful',
        'token' => $token
    ]);
}






public function ResetPassword(Request $request)
{
    try {
        // Validate inputs
        $request->validate([
            'password' => 'required|min:8|confirmed',
        ]);

        // Get token from cookie
        $token = $request->cookie('token');
        
        if (!$token) {
            return response()->json([
                'status' => 'fail',
                'message' => 'Token not found. Please restart the password reset process.'
            ], 401);
        }

        // Decode the JWT token to get the email
        try {
            $key = env('JWT_KEY');
            $decoded = JWT::decode($token, new Key($key, 'HS256'));
            $email = $decoded->userEmail;
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'fail',
                'message' => 'Invalid or expired token. Please restart the password reset process.'
            ], 401);
        }

        $password = $request->input('password');

        // Hash the password before storing
        $hashedPassword = Hash::make($password);

        $updated = User::where('email', $email)
                     ->update(['password' => $hashedPassword]);

        if ($updated === 0) {
            return response()->json([
                'status' => 'fail',
                'message' => 'User not found or password unchanged'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Password reset successfully'
        ])->cookie(cookie()->forget('token')) // Clear the token cookie
         ->cookie(cookie()->forget('user_email')); // Clear the email cookie

    } catch (\Exception $exception) {
        return response()->json([
            'status' => 'error',
            'message' => 'Password reset failed: ' . $exception->getMessage()
        ], 500);
    }
}

public function UserLogOut(Request $request)
{
    // 1) Logout from all guards you use
    Auth::guard('web')->logout();
    // if you ever use permission guard separately:
    // Auth::guard('permission')->logout();

    // 2) Invalidate session
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    // 3) Remove JWT cookie (for vendor admin)
    $cookie = Cookie::forget('token');

    // 4) Redirect to login page
    return redirect()
        ->route('login.page')
        ->withCookie($cookie);
}


public function UserProfilePage(Request $request)
{
    // Must be logged in
    if (!Auth::check()) {
        return redirect()->route('login.page');
    }

    $authUser = Auth::user();
    

    /*
     * We will always pass a unified $users object to the view
     * with these properties:
     *   firstName, lastName, email, mobile, photo
     * so the blade does not need big changes.
     */

    // Case 1: Superadmin / Vendor from users table
    if ($authUser instanceof User) {
        $users = $authUser;

        // make sure these properties exist to avoid errors
        if (!isset($users->firstName))  $users->firstName  = $users->firstName ?? '';
        if (!isset($users->lastName))   $users->lastName   = $users->lastName ?? '';
        if (!isset($users->mobile))     $users->mobile     = $users->mobile ?? '';
        if (!isset($users->photo))      $users->photo      = $users->photo ?? null; // users table has no photo column, so this will be null
    }

    // Case 2: Role-permission user from user_role_permission_lists table
    elseif ($authUser instanceof UserRolePermissionList) {
        $users            = new \stdClass();
        $users->firstName = $authUser->name;   // map name → firstName
        $users->lastName  = '';                // you can split name later if you want
        $users->email     = $authUser->email;
        $users->mobile    = $authUser->mobile;
        $users->photo     = $authUser->photo;  // this column exists on user_role_permission_lists
    }

    // Fallback – should not happen, but just in case
    else {
        abort(403, 'Unknown user type');
    }

    return view('components.admin_body.user_profile', compact('users'));
}



public function UserProfileUpdate(Request $request)
{
    try {
        // 1) Must be logged in
        if (!Auth::check()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Authentication required',
            ], 401);
        }

        $authUser = Auth::user();

        // 2) Common validation for both user types
        $validator = Validator::make($request->all(), [
            'firstName'       => 'required|string|max:255',
            'lastName'        => 'nullable|string|max:255',
            'mobile'          => 'required|string|max:20',
            'password'        => 'nullable|string|min:6|confirmed',
            'profileImage'    => 'nullable|image|mimes:jpeg,png,jpg,gif',
        ], [
            'password.confirmed' => 'Password confirmation does not match.',
            'password.min'       => 'Password must be at least 6 characters.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validation failed',
                'errors'  => $validator->errors(),
            ], 422);
        }

        // 3) Handle profile image upload (same folder for both types)
        $photoPath = null;
        if ($request->hasFile('profileImage')) {
            $image      = $request->file('profileImage');
            $imageName  = time() . '_' . $authUser->id . '.' . $image->getClientOriginalExtension();
            $uploadPath = public_path('backend/asset/img/profile');

            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $image->move($uploadPath, $imageName);
            $photoPath = '/backend/asset/img/profile/' . $imageName;

            // delete old photo if exists
            if (!empty($authUser->photo) && file_exists(public_path($authUser->photo))) {
                @unlink(public_path($authUser->photo));
            }
        }

        // 4) Update according to user type
        if ($authUser instanceof User) {
            // Superadmin / Vendor
            $authUser->firstName = $request->input('firstName');
            $authUser->lastName  = $request->input('lastName');
            $authUser->mobile    = $request->input('mobile');

            if ($photoPath) {
                $authUser->photo = $photoPath;   // make sure `photo` column exists in `users` table
            }

            if ($request->filled('password')) {
                $authUser->password = Hash::make($request->input('password'));
            }

            $authUser->save();
        }
        elseif ($authUser instanceof UserRolePermissionList) {
            // Role-permission user
            // You mapped in profile page: firstName = name, lastName = ''
            // Here we can store "first last" back into name
            $fullName = trim($request->input('firstName') . ' ' . ($request->input('lastName') ?? ''));

            $authUser->name   = $fullName ?: $authUser->name;
            $authUser->mobile = $request->input('mobile');

            if ($photoPath) {
                $authUser->photo = $photoPath;
            }

            if ($request->filled('password')) {
                $authUser->password = Hash::make($request->input('password'));
            }

            $authUser->save();
        } else {
            return response()->json([
                'status'  => 'error',
                'message' => 'Unknown user type',
            ], 403);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'User Profile Updated Successfully',
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status'  => 'error',
            'message' => 'An error occurred: ' . $e->getMessage(),
        ], 500);
    }
}
// Page show section

public function UserLoginPage(){
    
    return view('components.auth.login-form');
}

public function RegistrationPage(){

    return view('components.auth.registration-form');
}

public function PasswordResetPage(){

    return view('components.auth.reset-pass-form');
}

public function OtpSendPage(){

    return view('components.auth.send-otp-form');
}

public function OtpVerifyPage(){

    return view('components.auth.verify-otp-form');
}



}
