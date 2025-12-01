<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\User;
use App\Mail\SendMail;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class EmailController extends Controller
{
    public function index()
    {
        session()->put('forget_password_access', true);
        return view('forgetPassword.emailSend');
    }

    public function code(Request $request)
    {   
        
        $request->validate([
            'email' => 'required|email'
        ]);

        $verificationCode = rand(100000, 999999);
        $user = User::where('email', $request->email)->first();
        if ($user) {
            $data = [
                'name' => 'Visitor',
                'title' => 'Reset Your Password',
                'message' => "We received a request to reset your password. this is your 6 digit code : set a new password. If you did not request a password reset, please ignore this email."
            ];
            Mail::to($request->email)->send(new SendMail($data));

            User::find($user->id)->update([
                "emailVerifiedCode" => $verificationCode,
                'updated_at' => now(), // এখানেই countdown শুরু হবে
            ]);
            session()->put('forget_password_access', true);
            return redirect()->route('forget.password.code.verify', $user->slug);

        } else {
            session()->put('forget_password_access', true);
            return redirect()->back()->withErrors(['email' => "Your email doesn't match"]);
        }

    }


    public function verify($slug)
    {
        $user = User::where("slug", $slug)->first();
        session()->put('forget_password_access', true);
        return view('forgetPassword.verifyCode', compact('user'));
    }

    public function verifysubmit(Request $request, $slug)
    {
        $user = User::where('slug', $slug)->first();
        $request->validate([
            'verifyCode' => 'required|max:6|min:6'
        ]);
        if ($user->emailVerifiedCode == $request->verifyCode) {
            if ($user->updated_at->diffInSeconds(now()) < 180) {
                session()->put('forget_password_access', true);
                return redirect()->route('set.new.forget.password', $user->slug);
            } else {
                session()->put('forget_password_access', true);
                return redirect()->back()->withErrors(['verifyCode' => "your time is expired!"]);
            }

        } else {
            session()->put('forget_password_access', true);
            return redirect()->back()->withErrors(['verifyCode' => "Your code doesn't match! please send a valide code."]);
        }

    }
    public function senNewPassword(Request $request, $slug)
    {
        $user = User::where("slug", $slug)->first();
        session()->put('forget_password_access', true);
        return view('forgetPassword.setnewpassword', compact("user"));
    }
    public function update(Request $request, $slug)
    {   
        $user = User::where("slug", $slug)->first();
        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

         User::find( $user->id)->update([
            'password' => Hash::make($request->password),
            'updated_at' => now(),
        ]);
        return redirect()->route('dashboard');

    }


}
