<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;

class ForgotPasswordController extends Controller
{
    function forgotPasswordFormPost(Request $request){
        $request->validate(['email' => 'required|email|exists:users'],
            ['email.exists' => 'We could not find your account with that email.']);

        $token = Str::random(65);
        DB::table("password_forgot")->insert([
            'email' => $request->email,
            'token' => $token,
            'created_at' => now(),
            'updated_at' => now(),
            'expires_at' => now()->addMinutes(15)
        ]);

        Mail::send('emails.forgotPassword', ['token' => $token], function($message) use ($request) {
            $message->to($request->email);
            $message->subject('Password Reset Request');
        });

        return redirect()->route("login")->with('success', 'We have emailed you a password reset link!');
    }

    function forgotPasswordForm(){
        return view('auth.forgotpasswordForm');
    }

    function showlinkForm($token){
        return view('auth.forgotPasswordLinkForm', compact('token'));
    }

    function resetPassword(Request $request){
        $request->validate([
            'email' => 'required|email|exists:users',
            'password' => 'required|min:8|confirmed',
            'token' => 'required'
        ]);

        $first = DB::table('password_forgot')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->first();

        if (!$first || now()->greaterThan($first->expires_at)) {
        return redirect()->back()->withErrors(['email' => 'This reset link is expired or invalid.']);
        }

        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        DB::table('password_forgot')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->delete();

        return redirect()->route('login')->with('success', 'Password reset successfully. You can now login with your new password.');
    }
}