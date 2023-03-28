<?php

namespace App\Http\Controllers;

use App\Helpers\LoggerTrait;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    use LoggerTrait;

    public function postSignin(Request $request)
    {
        try {
            if (!Auth::attempt($request->only('email', 'password'), $request->has('remember'))) {
                return back()
                    ->withInput(\Illuminate\Support\Facades\Request::except(''))
                    ->with('error', 'Incorrect login or password');
            } else {
                return redirect()->to('/')
                    ->with('success', 'Login to the account is complete');
            }
        } catch (\Exception $e) {
            $this->logMessage($e->getMessage());
            return abort(500);
        } finally {
            DB::disconnect('mysql');
        }
    }

    public function postSignup(Request $request)
    {
        $this->validate(request(), [
            'email' => 'required|unique:users|email',
            'password' => 'required|confirmed|min:8'
        ]);

        try {
            User::create([
                'email' => $request->input('email'),
                'password' => $request->input('password')
            ]);

            Auth::logout();
            //Auth::loginUsingId($user->id);

            return redirect()->to('/login')
                ->with('success', 'Registration completed successfully');
        } catch (\Exception $e) {
            $this->logMessage($e->getMessage());
            return abort(500);
        } finally {
            DB::disconnect('mysql');
        }
    }

    public function postSignout(Request $request)
    {
        Auth::logout();
        return redirect()->to('/')
            ->with('success', 'You have successfully logged out of your account');
    }
}
