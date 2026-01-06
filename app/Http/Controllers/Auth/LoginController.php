<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    public function username()
    {
        return 'matricule';
    }

    // Handle the login request
    public function authenticate(Request $request)
    {
        $request->validate([
            'matricule' => 'required|string|max:40',
            'password' => 'required|string|min:6',
        ]);
        $credentials = $request->only('matricule', 'password');

        if (Auth::attempt($credentials)) {
            // Authentication passed...
           return redirect()->intended('/files')->with('succes', 'Vous êtes connecté avec succès.');

        }

        return back()->withErrors(['matricule' => 'Matricule ou Mot the pass incorrect!']);
    }
       protected function redirectTo()
    {
        return '/files'; // <- ici tu choisis la route de destination après login
    }
    /**
     * Create a new controller instance.
     *
     
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
}