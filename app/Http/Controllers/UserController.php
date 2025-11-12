<?php

namespace App\Http\Controllers;

use App\Helper\JWTToken;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    //  public function LoginPage(){
    //     return view('pages.auth.login-page');
    // }
    // public function RegistrationPage(){
    //     return view('pages.auth.registration-page');
    // }
    // public function SendOtpPage(){
    //     return view('pages.auth.send-otp-page');
    // }
    // public function verifyOTPPage(){
    //     return view('pages.auth.verify-otp-page');
    // }
    // public function ResetPasswordPage(){
    //     return view('pages.auth.reset-pass-page');
    // }
    // public function dashboardPage(){
    //     return view('pages.dashboard.dashboard-page');
    // }
    // public function profilePage(){
    //     return view('pages.dashboard.profile-page');
    // }

    // User Management

     public function userRegistration(Request $request){
            $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required',
            'role' => 'required|in:admin,teacher,student',
            'status' => 'required|in:active,inactive',
            ]);
       try{
        User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
            'role' => $request->input('role'),
            'profile_img' => $request->input('profile_img'),
            'status' => $request->input('status')
        ]);
        return response()->json([
            'status' => 'success',
            'message' => 'user registration successfully',
        ]);
    }
       catch(Exception $e){
        return response()->json([
            'status' => 'Failed',
            'message' => "User Registration Failed",
        ]);
       }

    }

public function UserLogin(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    try {
        $user = User::where('email', '=', $request->input('email'))->first();

        if (!$user || !Hash::check($request->input('password'), $user->password)) {
            return response()->json([
                'status' => 'failed',
                'message' => "Invalid email Or Password",
            ]);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'user login successfully',
            'token' => $token
        ]);

    } catch (Exception $e) {
        return response()->json([
            'status' => 'failed',
            'message' => "Something went wrong"
        ]);
    }
}


//     public function SendOtpCode(Request $request){

//         $email = $request->input('email');
//         $otp = rand(1000,9999);
//         $count = User::where('email','=',$email)->count();

//         if($count == 1){
//             //otp email address
//             Mail::to($email)->send(new OTPMail($otp));
//             //update otp
//             User::where('email','=',$email)->update(['otp' => $otp]);

//             return response()->json([
//                 'status' => 'success',
//                 'message' => '4 digit otp code has been send to your email',
//             ]);
//         }
//         else{
//             return response()->json([
//                 'status' => '',
//                 'message' => 'unauthorized',
//             ]);
//         }
//     }
// public function verifyOTP(Request $request){
//     $email = $request->input('email');
//     $otp = $request->input('otp');
//     $count = User::where('email','=',$email)
//     ->where('otp','=',$otp)->count();

//     if($count == 1){
//         //update otp
//         User::where('email','=',$email)->update(['otp' => '0']);

//         //create token
//         $token = JWTToken::CreateTokenForOTPVerify($request->input('email'));
//         return response()->json([
//             'status' => 'success',
//             'message' => 'otp verification successfully'
//         ])->cookie('token',$token,60*24*30);


//     }
//     else{
//         return response()->json([
//             'status' => 'failed',
//             'message' => 'unauthorized',
//         ]);
//     }
// }
// public function resetPassword(Request $request){
//     try{
//        $email = $request->header('email');
//        $password = $request->input('password');
//        User::where('email','=',$email)->update(['password' => $password]);

//        return response()->json([
//         'status' => 'success',
//         'message' => 'password reset successfully',

//         ]);
//     }
//     catch(Exception $e){
//         return response()->json([
//             'status' => 'faild',
//             'message' =>"something went wrong"
//         ]);
//     }

//     }
// public function logout(){
//         return redirect('/userLogin')->cookie('token','',-1);
//     }
// public function userProfile(Request $request){
//    $email = $request->header('email');
//    $user = User::where('email','=',$email)->first();
//    return response()->json([
//     'status' => 'success',
//     'message' => 'request success',
//     'data' => $user
//    ]);
// }
// public function UpdateProfile(Request $request){
//     try{
//         $email = $request->header('email');
//         $firstName = $request->input('firstName');
//         $lastName = $request->input('lastName');
//         $mobile = $request->input('mobile');
//         $password = $request->input('password');

//         User::where('email','=',$email)
//         ->update([
//             'firstName' => $firstName,
//             'lastName' => $lastName,
//             'mobile' => $mobile,
//             'password' => $password
//         ]);

//         return response()->json([
//             'status' => 'success',
//             'message' => 'Profile update successfully',
//         ]);
//     }
//     catch(Exception $e){
//         return response()->json([
//             'status' => 'faild',
//             'message' => "something went wrong"
//         ]);
//     }
// }

}
