<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ChangePasswordController extends Controller
{
    public function index()
    {
        return view('password.changepassword');
    }

    public function passwordUpdate(Request $request)
    {
        $request->validate([
            'password' => 'required|confirmed|min:6'
        ]);

        $user = Auth::user();

        if (!empty($user)) {
            $new_password = Hash::make($request->password);
            if (User::where('id', $user->id)->update(['password' => $new_password])) {
                
                Auth::logout();
                return redirect()->route('login.index')->with('success', 'your are successfully change password');
            } else {
                return 'Password not change';
            }

        } else {
            return 'The password confirmation does not match';
        }
    }


    public function forgetPassword()
    {
        return view('password.forgetpassword');
        
    }

    public function forgetPasswordSendLink(Request $request)
    {
        $user_info = User::where('email', $request->email)->select('id', 'email', 'name')->first();
       
       
        if ($user_info) {
            $reset_code = $this->generateResetPasswordCode();

            User::where('id', $user_info->id)->update(['pass_reset_code' => $reset_code]);

            // $url = $request->base_url . "/user-reset-password/" . $reset_code;
            $url = url('/') . "/reset-password/" . $reset_code;
            $name = $user_info->name;
            $email = $user_info->email;
            $user = [
                'name' => $name,
                'email' => $email,
                'url' => $url
            ];

            Mail::to($email)->send(new \App\Mail\ResetPasswordMail($user));

            return back()->with('success', 'Please check your email. I have sent a mail of this ( ' . $email. ' ) email');

           
        } else {
            return back()->with('info', 'Your email is wrong.' .' '. 'Please contract with Owner');

        }

    }

    public static function generateResetPasswordCode()
    {
        $reset_code = rand(100000, 999999);
        if (User::where('pass_reset_code', $reset_code)->exists()) {
            $reset_code = User::generateResetPasswordCode();
        }
        return $reset_code;
    }

    public function resetPasswordView($reset_code)
    {
        $reset_code = $reset_code;
        return view('password.resetpassword',compact('reset_code'));
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|confirmed|min:6',
            'password_confirmation' => 'required',
        ]);

        $user_info = User::where('pass_reset_code', $request->reset_code)->select('id', 'email')->first();

        if ($user_info) {
            $new_password = Hash::make(request()->get('password'));
            User::where('pass_reset_code', $request->reset_code)->update(['password' => $new_password, 'pass_reset_code' => ""]);
           
            return redirect()->route('login.index')->with('success', 'your are successfully reset password');

        } else {

            return back()->with('info', 'Your url is invalid.' .' '. 'Please try again forget password');

        }
        
    }

}
