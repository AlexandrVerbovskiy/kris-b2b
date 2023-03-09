<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function postSignin(Request $request)
    {
        if (!Auth::attempt($request->only('email', 'password'), $request->has('remember'))) {
            return back()
                ->withInput(\Illuminate\Support\Facades\Request::except(''))
                ->with('error', 'Incorrect login or password');
        } else {
            return redirect()->to('/')
                ->with('success', 'Login to the account is complete');
        }
    }

    public function postSignup(Request $request)
    {
        $this->validate(request(), [
            'email' => 'required|unique:users|email',
            'password' => 'required|confirmed|min:8',
            'name' => 'required|min:2'
        ]);

        User::create([
            'email'    => $request->input('email'),
            'name'     => $request->input('name'),
            'password' => bcrypt($request->input('password'))
        ]);

        Auth::logout();
        //Auth::loginUsingId($user->id);

        return redirect()->to('/login')
            ->with('success', 'Registration completed successfully');
    }

    public function postSignout(Request $request)
    {
        Auth::logout();
        return redirect()->to('/')
            ->with('success', 'You have successfully logged out of your account');
    }
}
