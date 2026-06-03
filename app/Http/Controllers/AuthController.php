<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(){
        return view('auth.login');
    }

    public function passwordReset(){
        return view('auth.resetPassword');
    }

    public function logout()
    {
        return to_route('auth.login')->with('success', "Sie sind erfolgreich abgemeldet!");
    }


    public function onLogin(LoginRequest $request){
        $credentials = $request->validated();
        if(Auth::attempt($credentials)){
            $request->session()->regenerate();
            return redirect()->intended(route('welcome'));
        }
        return to_route('auth.login')->withErrors([
            'formError' => 'Die E-Mail-Adresse oder das Passwort ist falsch.',
        ]);
    }
    public function onPasswordReset(LoginRequest $request){
        $credentials = $request->validated();
        $user = User::whereEmail($credentials['email'])->first();
        return to_route('auth.login')->with('success', "Vielen Dank! Falls Ihre E-Mail-Adresse bei uns hinterlegt ist, hat der Administrator Ihre Anfrage soeben erhalten und wird diese in Kürze bearbeiten.");
    }
}
